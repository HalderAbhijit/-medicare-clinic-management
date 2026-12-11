<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\DoctorAvailability;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * Display the appointment booking form.
     */
    public function create(): View
    {
        $services = Service::where('is_active', true)
            ->with('doctors')
            ->orderBy('name')
            ->get();

        $doctors = Doctor::where('is_active', true)
            ->with(['services', 'availabilities'])
            ->orderBy('name')
            ->get();

        return view('public.appointments.create', compact(
            'services',
            'doctors'
        ));
    }


    /**
     * Return available appointment slots for a doctor on a selected date.
     */
    public function availableSlots(Request $request): JsonResponse
    {

        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'appointment_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
        ]);


        $doctor = Doctor::where('id', $validated['doctor_id'])
            ->where('is_active', true)
            ->first();

        if (!$doctor) {
            return response()->json([
                'message' => 'Selected doctor is unavailable.',
                'slots' => [],
            ], 404);
        }

        $date = Carbon::parse($validated['appointment_date']);

        // Carbon: Sunday = 0, Monday = 1 ... Saturday = 6.
        $dayOfWeek = $date->dayOfWeek;

        $schedule = DoctorAvailability::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (!$schedule) {
            return response()->json([
                'message' => 'This doctor is not available on the selected day.',
                'slots' => [],
            ]);
        }

        // Get existing pending and confirmed appointments.
        $bookedTimes = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('appointment_time')
            ->map(function ($time) {
                return Carbon::parse($time)->format('H:i:s');
            })
            ->all();

        $start = Carbon::parse($date->toDateString() . ' ' . $schedule->start_time);
        $end = Carbon::parse($date->toDateString() . ' ' . $schedule->end_time);

        $slotDuration = (int) $schedule->slot_duration;
        $slots = [];

        if ($slotDuration <= 0) {
            return response()->json([
                'message' => 'Invalid appointment slot configuration.',
                'slots' => [],
            ], 422);
        }

        // Generate slots without extending beyond the working hours.
        while ($start->copy()->addMinutes($slotDuration)->lte($end)) {

            $slotTime = $start->format('H:i:s');

            // Don't offer past time slots for today's date.
            $isPast = $date->isToday() && $start->lte(now());

            if (!in_array($slotTime, $bookedTimes, true) && !$isPast) {
                $slots[] = [
                    'value' => $start->format('H:i'),
                    'label' => $start->format('g:i A'),
                ];
            }

            $start->addMinutes($slotDuration);
        }

        return response()->json([
            'message' => count($slots) > 0
                ? 'Available appointment slots loaded.'
                : 'No appointment slots are currently available.',
            'slots' => $slots,
        ]);
    }



    /**
     * Validate and save an appointment request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'patient_name' => ['required', 'string', 'max:150'],
            'patient_phone' => ['required', 'string', 'max:20'],
            'patient_email' => ['required', 'email', 'max:255'],
            'patient_message' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment = DB::transaction(function () use ($validated) {

            $doctor = Doctor::where('id', $validated['doctor_id'])
                ->where('is_active', true)
                ->first();

            $service = Service::where('id', $validated['service_id'])
                ->where('is_active', true)
                ->first();

            if (!$doctor || !$service) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'The selected doctor or service is unavailable.',
                ]);
            }

            // Verify that this doctor provides the selected service.
            if (!$doctor->services()->whereKey($service->id)->exists()) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'This doctor does not provide the selected service.',
                ]);
            }

            $date = \Carbon\Carbon::parse($validated['appointment_date']);
            $time = \Carbon\Carbon::createFromFormat(
                'H:i',
                $validated['appointment_time']
            );

            // Lock the doctor's schedule while checking and saving.
            $schedule = \App\Models\DoctorAvailability::where(
                'doctor_id',
                $doctor->id
            )
                ->where('day_of_week', $date->dayOfWeek)
                ->where('is_available', true)
                ->lockForUpdate()
                ->first();

            if (!$schedule) {
                throw ValidationException::withMessages([
                    'appointment_date' => 'The doctor is not available on this date.',
                ]);
            }

            $start = \Carbon\Carbon::parse($schedule->start_time);
            $end = \Carbon\Carbon::parse($schedule->end_time);

            $slotDuration = (int) $schedule->slot_duration;

            if ($slotDuration <= 0) {
                throw ValidationException::withMessages([
                    'appointment_time' => 'Invalid appointment schedule.',
                ]);
            }

            $minutesFromStart = $start->diffInMinutes($time, false);

            $slotIsValid =
                $minutesFromStart >= 0 &&
                $minutesFromStart % $slotDuration === 0 &&
                $minutesFromStart + $slotDuration <= $start->diffInMinutes($end);

            if (!$slotIsValid) {
                throw ValidationException::withMessages([
                    'appointment_time' => "The selected time is outside the doctor's available slots.",
                ]);
            }

            // Prevent booking a past time today.
            $appointmentDateTime = \Carbon\Carbon::parse(
                $validated['appointment_date'] . ' ' . $validated['appointment_time']
            );

            if ($appointmentDateTime->lte(now())) {
                throw ValidationException::withMessages([
                    'appointment_time' => 'Please select a future appointment time.',
                ]);
            }

            // Recheck existing bookings inside the transaction.
            $alreadyBooked = Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', $validated['appointment_date'])
                ->whereTime('appointment_time', $validated['appointment_time'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            if ($alreadyBooked) {
                throw ValidationException::withMessages([
                    'appointment_time' => 'This time slot has just been booked. Please select another time.',
                ]);
            }

            return Appointment::create([
                'booking_reference' => 'MED-' . Str::upper(Str::random(10)),
                'doctor_id' => $doctor->id,
                'service_id' => $service->id,
                'patient_name' => $validated['patient_name'],
                'patient_phone' => $validated['patient_phone'],
                'patient_email' => $validated['patient_email'],
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'status' => 'pending',
                'patient_message' => $validated['patient_message'] ?? null,
            ]);
        }, 3);

        $appointment->load(['doctor', 'service']);

        return view('public.appointments.success', compact('appointment'));
    }

}