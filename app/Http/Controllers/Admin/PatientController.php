<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Support\PhoneNumber;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Patient::withCount('appointments');

        // Search by patient code, name, phone or email.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('patient_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by account status.
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $patients = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalPatients = Patient::count();
        $activePatients = Patient::where('is_active', true)->count();
        $inactivePatients = Patient::where('is_active', false)->count();

        return view('admin.patients.index', compact(
            'patients',
            'totalPatients',
            'activePatients',
            'inactivePatients'
        ));
    }

    public function create(): View
    {
        return view('admin.patients.create');
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:2000'],
        ]);

        $phone = PhoneNumber::normalize($validated['phone']);

        if (!PhoneNumber::isValidIndianMobile($phone)) {
            return back()->withInput()->withErrors([
                'phone' => 'Please enter a valid Indian mobile number.',
            ]);
        }

        if (Patient::where('phone', $phone)->exists()) {
            return back()->withInput()->withErrors([
                'phone' => 'A patient with this mobile number is already registered. Please search the Patient Directory.',
            ]);
        }

        try {
            $patient = DB::transaction(function () use ($validated, $phone) {
                $patient = Patient::create([
                    'patient_code' => 'TEMP-' . Str::upper(Str::random(12)),
                    'name' => $validated['name'],
                    'phone' => $phone,
                    'email' => $validated['email'] ?? null,
                    'date_of_birth' => $validated['date_of_birth'] ?? null,
                    'gender' => $validated['gender'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'is_active' => true,
                ]);

                $patient->update([
                    'patient_code' => 'PAT-' . now()->format('Y') . '-' .
                        str_pad($patient->id, 5, '0', STR_PAD_LEFT),
                ]);

                return $patient;
            });
        } catch (\Illuminate\Database\QueryException $exception) {
            if ($exception->getCode() === '23000') {
                return back()->withInput()->withErrors([
                    'phone' => 'A patient with this mobile number is already registered.',
                ]);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Patient registered successfully.');
    }


    public function show(Request $request, Patient $patient): View
    {
        $filter = $request->query('filter', 'all');

        if (!in_array($filter, ['all', 'upcoming', 'past'], true)) {
            $filter = 'all';
        }

        $query = $patient->appointments()
            ->with(['doctor', 'service']);

        if ($filter === 'upcoming') {
            $query->whereDate('appointment_date', '>=', today())
                ->where('status', '!=', 'cancelled');
        } elseif ($filter === 'past') {
            $query->whereDate('appointment_date', '<', today());
        }

        $appointments = $query
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(10)
            ->withQueryString();

        $appointmentStats = $patient->appointments()
            ->selectRaw("
            COUNT(*) as total,
            SUM(status = 'pending') as pending,
            SUM(status = 'confirmed') as confirmed,
            SUM(status = 'cancelled') as cancelled,
            SUM(status = 'completed') as completed
        ")
            ->first();

        return view('admin.patients.show', compact(
            'patient',
            'appointments',
            'appointmentStats',
            'filter'
        ));
    }

    public function edit(Patient $patient): View
    {
        return view('admin.patients.edit', compact('patient'));
    }


    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:2000'],
        ]);

        $phone = PhoneNumber::normalize($validated['phone']);

        if (!PhoneNumber::isValidIndianMobile($phone)) {
            return back()->withInput()->withErrors([
                'phone' => 'Please enter a valid Indian mobile number.',
            ]);
        }

        if (
            Patient::where('phone', $phone)
                ->where('id', '!=', $patient->id)
                ->exists()
        ) {
            return back()->withInput()->withErrors([
                'phone' => 'Another patient is already registered with this mobile number.',
            ]);
        }

        try {
            $patient->update([
                'name' => $validated['name'],
                'phone' => $phone,
                'email' => $validated['email'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);
        } catch (\Illuminate\Database\QueryException $exception) {
            if ($exception->getCode() === '23000') {
                return back()->withInput()->withErrors([
                    'phone' => 'Another patient is already registered with this mobile number.',
                ]);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Patient information updated successfully.');
    }


    public function toggleStatus(Patient $patient): RedirectResponse
    {
        $patient->update([
            'is_active' => !$patient->is_active,
        ]);

        return back()->with(
            'success',
            $patient->is_active
            ? 'Patient activated successfully.'
            : 'Patient deactivated successfully.'
        );
    }
}