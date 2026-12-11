<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    // Display all doctors
    public function index(): View
    {
        $doctors = Doctor::with('services')
            ->withCount('appointments')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.doctors.index', compact('doctors'));
    }

    // Show create form
    public function create(): View
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.doctors.create', compact('services'));
    }

    // Store new doctor
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'specialization' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:70'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:255', 'unique:doctors,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', 'exists:services,id'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $doctor = Doctor::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
            'specialization' => $validated['specialization'],
            'qualification' => $validated['qualification'] ?? null,
            'experience_years' => $validated['experience_years'],
            'bio' => $validated['bio'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'photo' => $request->file('photo')?->store('doctors', 'public'),
            'is_active' => true,
        ]);

        $doctor->services()->sync($validated['services'] ?? []);

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    // Show edit form
    public function edit(Doctor $doctor): View
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        $doctor->load('services');

        return view('admin.doctors.edit', compact(
            'doctor',
            'services'
        ));
    }

    // Update doctor

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'specialization' => ['required', 'string', 'max:150'],

            'qualification' => ['nullable', 'string', 'max:255'],

            'experience_years' => [
                'required',
                'integer',
                'min:0',
                'max:70',
            ],

            'bio' => ['nullable', 'string', 'max:5000'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('doctors', 'email')->ignore($doctor->id),
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'services' => ['nullable', 'array'],
            'services.*' => ['integer', 'exists:services,id'],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Preserve the existing photograph by default.
        $oldPhoto = $doctor->photo;
        $newPhoto = null;

        // Store a replacement photograph if uploaded.
        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('doctors', 'public');
        }

        $doctor->update([
            'name' => $validated['name'],
            'specialization' => $validated['specialization'],
            'qualification' => $validated['qualification'] ?? null,
            'experience_years' => $validated['experience_years'],
            'bio' => $validated['bio'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'photo' => $newPhoto ?? $oldPhoto,
        ]);

        // Update assigned services.
        $doctor->services()->sync($validated['services'] ?? []);

        // Delete the old photograph only after the update succeeds.
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'Doctor profile updated successfully.');
    }


    // Activate / deactivate doctor
    public function toggleStatus(Doctor $doctor): RedirectResponse
    {
        $doctor->update([
            'is_active' => !$doctor->is_active,
        ]);

        return back()->with(
            'success',
            $doctor->is_active
            ? 'Doctor activated successfully.'
            : 'Doctor deactivated successfully.'
        );
    }
}