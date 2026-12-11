<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Appointment;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class DoctorAvailabilityController extends Controller
{
    // Display a doctor's weekly schedule
    public function edit(Doctor $doctor): View
    {
        $availabilities = $doctor->availabilities()
            ->get()
            ->keyBy('day_of_week');

        $days = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];

        return view('admin.doctors.availability', compact(
            'doctor',
            'availabilities',
            'days'
        ));
    }

    // Save the weekly schedule

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate([
            'availability' => ['nullable', 'array'],
            'availability.*.enabled' => ['nullable', 'boolean'],
            'availability.*.start_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'availability.*.end_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'availability.*.slot_duration' => [
                'nullable',
                'integer',
                'in:15,30,60',
            ],
        ]);

        $schedules = $validated['availability'] ?? [];

        // Check every enabled day's schedule.
        foreach ($schedules as $day => $schedule) {
            if (!empty($schedule['enabled'])) {
                if (
                    empty($schedule['start_time']) ||
                    empty($schedule['end_time']) ||
                    empty($schedule['slot_duration'])
                ) {
                    throw ValidationException::withMessages([
                        'availability' => 'Please complete the working hours and slot duration for every enabled day.',
                    ]);
                }

                if ($schedule['end_time'] <= $schedule['start_time']) {
                    throw ValidationException::withMessages([
                        'availability' => 'The ending time must be later than the starting time.',
                    ]);
                }
            }
        }

        DB::transaction(function () use ($doctor, $schedules) {

            // Lock the doctor while processing this schedule update.
            Doctor::whereKey($doctor->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Retrieve future appointments that must be protected.
            $appointments = Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', '>=', today())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->lockForUpdate()
                ->get();

            foreach ($appointments as $appointment) {

                $date = Carbon::parse($appointment->appointment_date);

                $day = $date->dayOfWeek;

                $schedule = $schedules[$day] ?? null;

                if (empty($schedule['enabled'])) {
                    throw ValidationException::withMessages([
                        'availability' =>
                            'Cannot change this schedule. Booking ' .
                            $appointment->booking_reference .
                            ' already exists on ' .
                            $date->format('d M Y') . '.',
                    ]);
                }

                $start = Carbon::parse($schedule['start_time']);
                $end = Carbon::parse($schedule['end_time']);

                $appointmentTime = Carbon::parse(
                    $appointment->appointment_time
                );

                if (
                    $appointmentTime->lt($start) ||
                    $appointmentTime->gte($end)
                ) {
                    throw ValidationException::withMessages([
                        'availability' =>
                            'The new working hours conflict with booking ' .
                            $appointment->booking_reference . '.',
                    ]);
                }

                $minutesFromStart = $start->diffInMinutes($appointmentTime);

                if ($minutesFromStart % (int) $schedule['slot_duration'] !== 0) {
                    throw ValidationException::withMessages([
                        'availability' =>
                            'The new slot duration conflicts with booking ' .
                            $appointment->booking_reference . '.',
                    ]);
                }
            }

            // All existing bookings remain valid. Replace the schedule.
            $doctor->availabilities()->delete();

            foreach ($schedules as $day => $schedule) {

                if (empty($schedule['enabled'])) {
                    continue;
                }

                DoctorAvailability::create([
                    'doctor_id' => $doctor->id,
                    'day_of_week' => (int) $day,
                    'start_time' => $schedule['start_time'],
                    'end_time' => $schedule['end_time'],
                    'slot_duration' => (int) $schedule['slot_duration'],
                    'is_available' => true,
                ]);
            }
        });

        return redirect()
            ->route('admin.doctors.availability.edit', $doctor)
            ->with('success', 'Doctor availability updated successfully.');
    }

}