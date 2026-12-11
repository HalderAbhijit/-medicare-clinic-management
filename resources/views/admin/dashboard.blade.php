@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')
@section('page-subtitle', 'Welcome back! Here is your clinic activity.')

@section('content')

    <!-- Page Heading -->
    <div class="dashboard-heading">
        <div>
            <h2>Clinic Overview</h2>
            <p>Monitor your clinic's performance and daily activities.</p>
        </div>

        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary">
            <i class="bi bi-box-arrow-up-right"></i>
            View Website
        </a>
    </div>


    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <span>Total Appointments</span>
                    <h3>{{ $statistics['total_appointments'] }}</h3>
                    <small>All booking requests</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <span>Pending Appointments</span>
                    <h3>{{ $statistics['pending_appointments'] }}</h3>
                    <small>Awaiting confirmation</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <span>Active Doctors</span>
                    <h3>{{ $statistics['total_doctors'] }}</h3>
                    <small>Registered doctors</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-chat-left-text"></i>
                </div>
                <div>
                    <span>New Enquiries</span>
                    <h3>{{ $statistics['new_enquiries'] }}</h3>
                    <small>Awaiting response</small>
                </div>
            </div>
        </div>

    </div>


    <!-- Secondary Statistics -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="secondary-stat-card">
                <div>
                    <span>Confirmed Appointments</span>
                    <h4>{{ $statistics['confirmed_appointments'] }}</h4>
                </div>
                <i class="bi bi-check-circle-fill text-success"></i>
            </div>
        </div>

        <div class="col-md-6">
            <div class="secondary-stat-card">
                <div>
                    <span>Active Services</span>
                    <h4>{{ $statistics['total_services'] }}</h4>
                </div>
                <i class="bi bi-heart-pulse-fill text-info"></i>
            </div>
        </div>

    </div>


    <!-- Recent Appointments -->
    <div class="admin-panel-card mb-4">

        <div class="panel-heading">
            <div>
                <h5>Recent Appointments</h5>
                <p>Latest patient booking requests</p>
            </div>

            <span class="panel-icon">
                <i class="bi bi-calendar2-week"></i>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">

                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentAppointments as $appointment)
                        <tr>
                            <td>
                                <strong>{{ $appointment->booking_reference }}</strong>
                            </td>

                            <td>{{ $appointment->patient_name }}</td>

                            <td>
                                {{ $appointment->doctor?->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $appointment->service?->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $appointment->appointment_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </td>

                            <td>
                                <span class="status-badge {{ $appointment->status }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No appointments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>


    <!-- Recent Enquiries -->
    <div class="admin-panel-card">

        <div class="panel-heading">
            <div>
                <h5>Recent Patient Enquiries</h5>
                <p>Latest messages received from patients</p>
            </div>

            <span class="panel-icon">
                <i class="bi bi-envelope"></i>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">

                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Received</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentEnquiries as $enquiry)
                        <tr>
                            <td><strong>{{ $enquiry->name }}</strong></td>
                            <td>{{ $enquiry->email }}</td>
                            <td>{{ $enquiry->subject ?? 'General Enquiry' }}</td>
                            <td>{{ $enquiry->created_at->format('d M Y') }}</td>

                            <td>
                                <span class="status-badge {{ $enquiry->status }}">
                                    {{ ucfirst($enquiry->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                No enquiries found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

@endsection