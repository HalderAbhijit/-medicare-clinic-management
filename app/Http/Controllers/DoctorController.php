<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\View\View;

class DoctorController extends Controller
{
    /**
     * Display all active doctors.
     */
    public function index(): View
    {
        $doctors = Doctor::where('is_active', true)
            ->with('services')
            ->orderBy('name')
            ->get();

        return view('public.doctors.index', compact('doctors'));
    }

    /**
     * Display an individual doctor profile.
     */
    public function show(string $slug): View
    {
        $doctor = Doctor::where('slug', $slug)
            ->where('is_active', true)
            ->with(['services', 'availabilities'])
            ->firstOrFail();

        return view('public.doctors.show', compact('doctor'));
    }
}