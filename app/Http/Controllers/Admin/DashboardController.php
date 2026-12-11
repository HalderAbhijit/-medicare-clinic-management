<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Enquiry;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'total_doctors' => Doctor::where('is_active', true)->count(),
            'total_services' => Service::where('is_active', true)->count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
        ];

        $recentAppointments = Appointment::with(['doctor', 'service'])
            ->latest()
            ->take(5)
            ->get();

        $recentEnquiries = Enquiry::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'statistics',
            'recentAppointments',
            'recentEnquiries'
        ));
    }
}