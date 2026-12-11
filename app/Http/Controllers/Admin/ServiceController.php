<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    // Display all services
    public function index(): View
    {
        $services = Service::withCount('doctors')
            ->withCount('appointments')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    // Show create form
    public function create(): View
    {
        return view('admin.services.create');
    }

    // Store new service
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:services,name'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'consultation_fee' => ['required', 'numeric', 'min:0', 'max:999999'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $request->file('image')
            ? $request->file('image')->store('services', 'public')
            : null;

        $service = Service::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'consultation_fee' => $validated['consultation_fee'],
            'icon' => $validated['icon'] ?? 'bi-heart-pulse',
            'image' => $imagePath,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    // Show edit form
    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    // Update service
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('services', 'name')->ignore($service->id),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'consultation_fee' => ['required', 'numeric', 'min:0', 'max:999999'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $service->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('services', 'public');
        }

        $service->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'consultation_fee' => $validated['consultation_fee'],
            'icon' => $validated['icon'] ?? 'bi-heart-pulse',
            'image' => $newImage ?? $oldImage,
        ]);

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    // Activate or deactivate service
    public function toggleStatus(Service $service): RedirectResponse
    {
        $service->update([
            'is_active' => !$service->is_active,
        ]);

        return back()->with(
            'success',
            $service->is_active
            ? 'Service activated successfully.'
            : 'Service deactivated successfully.'
        );
    }
}