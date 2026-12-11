<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_active', true)
            ->with('doctors')
            ->orderBy('name')
            ->get();

        return view('public.services.index', compact('services'));
    }


    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->with('doctors')
            ->firstOrFail();

        return view('public.services.show', compact('service'));
    }

}