<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Service;
use App\Models\Faq;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Active doctors
        $doctors = Doctor::where('is_active', true)
            ->with('services')
            ->latest()
            ->take(3)
            ->get();

        // Active services
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->take(6)
            ->get();

        // Published FAQs
        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Homepage statistics
        $doctorCount = Doctor::where('is_active', true)->count();

        $serviceCount = Service::where('is_active', true)->count();

        return view('public.home', compact(
            'doctors',
            'services',
            'faqs',
            'doctorCount',
            'serviceCount'
        ));
    }
}