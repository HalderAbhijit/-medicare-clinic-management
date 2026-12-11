<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Patient;
use Illuminate\Support\Str;
use App\Support\PhoneNumber;
use App\Services\InvoiceService;


class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Appointment::with(['doctor', 'service']);

        // Search by patient, phone or booking reference
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('patient_phone', 'like', "%{$search}%")
                    ->orWhere('booking_reference', 'like', "%{$search}%");
            });
        }

        // Filter by appointment status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by doctor
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Filter by service
        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        // Filter by appointment date
        if ($request->filled('appointment_date')) {
            $query->whereDate(
                'appointment_date',
                $request->appointment_date
            );
        }

        $appointments = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.appointments.index', compact(
            'appointments',
            'doctors',
            'services'
        ));
    }


    public function show(Appointment $appointment): View
    {
        $appointment->load(['doctor', 'service']);

        return view('admin.appointments.show', compact('appointment'));
    }




    public function confirm(Appointment $appointment): RedirectResponse
    {
        try {
            $updated = DB::transaction(function () use ($appointment) {

                $lockedAppointment = Appointment::whereKey($appointment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedAppointment->status !== 'pending') {
                    return false;
                }

                // Normalize the patient's phone number consistently.
                $phone = PhoneNumber::normalize(
                    $lockedAppointment->patient_phone
                );

                if (!PhoneNumber::isValidIndianMobile($phone)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'patient_phone' => 'The patient phone number must be a valid Indian mobile number.',
                    ]);
                }

                // Find the existing patient using the normalized phone.
                $patient = Patient::where('phone', $phone)
                    ->lockForUpdate()
                    ->first();

                if ($patient && !$patient->is_active) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'patient_phone' => 'This patient record is inactive. Please review and activate the patient record before confirming this appointment.',
                    ]);
                }

                // Register a new patient if no existing record is found.
                if (!$patient) {
                    $patient = Patient::create([
                        'patient_code' => 'TEMP-' . Str::upper(Str::random(12)),
                        'name' => $lockedAppointment->patient_name,
                        'phone' => $phone,
                        'email' => $lockedAppointment->patient_email,
                        'is_active' => true,
                    ]);

                    $patient->update([
                        'patient_code' => 'PAT-' . now()->format('Y') . '-' .
                            str_pad($patient->id, 5, '0', STR_PAD_LEFT),
                    ]);
                }

                // Link patient and confirm appointment.
                $lockedAppointment->update([
                    'patient_id' => $patient->id,
                    'status' => 'confirmed',
                    'confirmed_at' => now(),
                ]);

                // Generate invoice within the same database transaction.
                app(InvoiceService::class)->createForAppointment(
                    $lockedAppointment,
                    $patient
                );

                return true;
            }, 3);

        } catch (\Illuminate\Database\QueryException $exception) {

            // Handle a simultaneous registration of the same phone number.
            if ($exception->getCode() === '23000') {
                return back()->with(
                    'error',
                    'A patient record with this mobile number was created simultaneously. Please retry confirming this appointment.'
                );
            }

            throw $exception;
        }

        if (!$updated) {
            return back()->with('error', 'Only pending appointments can be confirmed.');
        }

        return redirect()
            ->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment confirmed, patient record linked, and invoice generated successfully.');
    }




    public function cancel(Appointment $appointment): RedirectResponse
    {
        $updated = DB::transaction(function () use ($appointment) {

            $lockedAppointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedAppointment->status, ['pending', 'confirmed'])) {
                return false;
            }

            $lockedAppointment->update([
                'status' => 'cancelled',
            ]);

            return true;
        });

        if (!$updated) {
            return back()->with('error', 'This appointment is already cancelled.');
        }

        return redirect()
            ->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment cancelled successfully.');
    }

}