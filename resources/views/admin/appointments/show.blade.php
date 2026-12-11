@extends('layouts.admin')

@section('title', 'Appointment Details')
@section('page-heading', 'Appointment Details')
@section('page-subtitle', 'Review and manage patient booking')

@section('content')

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>
                <i class="bi bi-exclamation-triangle me-2"></i>
                Unable to process this appointment.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="dashboard-heading">
        <div>
            <h2>Appointment Details</h2>
            <p>Booking Reference: {{ $appointment->booking_reference }}</p>
        </div>

        <a href="{{ route('admin.appointments.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Back to Appointments
        </a>
    </div>

    <div class="row g-4">

        <!-- Main Details -->
        <div class="col-lg-8">

            <div class="admin-panel-card mb-4">

                <div class="panel-heading">
                    <div>
                        <h5>Booking Information</h5>
                        <p>Appointment and consultation details</p>
                    </div>

                    <span class="status-badge {{ $appointment->status }}">
                        {{ ucfirst($appointment->status) }}
                    </span>
                </div>

                <div class="appointment-detail-grid">

                    <div class="detail-item">
                        <span>Booking Reference</span>
                        <strong>{{ $appointment->booking_reference }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Appointment Status</span>
                        <strong>{{ ucfirst($appointment->status) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Appointment Date</span>
                        <strong>{{ $appointment->appointment_date->format('d F Y') }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Appointment Time</span>
                        <strong>
                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Doctor</span>
                        <strong>{{ $appointment->doctor?->name ?? 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Service</span>
                        <strong>{{ $appointment->service?->name ?? 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Booking Created</span>
                        <strong>{{ $appointment->created_at->format('d M Y, h:i A') }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Confirmed At</span>
                        <strong>
                            {{ $appointment->confirmed_at?->format('d M Y, h:i A') ?? 'Not confirmed' }}
                        </strong>
                    </div>

                </div>

            </div>


            <!-- Patient Information -->
            <div class="admin-panel-card mb-4">

                <div class="panel-heading">
                    <div>
                        <h5>Patient Information</h5>
                        <p>Contact information provided during booking</p>
                    </div>

                    <span class="panel-icon">
                        <i class="bi bi-person"></i>
                    </span>
                </div>

                <div class="appointment-detail-grid">

                    <div class="detail-item">
                        <span>Patient Name</span>
                        <strong>{{ $appointment->patient_name }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Phone Number</span>
                        <strong>{{ $appointment->patient_phone }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Email Address</span>
                        <strong>{{ $appointment->patient_email }}</strong>
                    </div>

                </div>

                <div class="detail-message">
                    <span>Patient Message</span>
                    <p>{{ $appointment->patient_message ?: 'No message provided.' }}</p>
                </div>

            </div>


            <!-- Admin Notes -->
            <div class="admin-panel-card">

                <div class="panel-heading">
                    <div>
                        <h5>Administrator Notes</h5>
                        <p>Internal notes about this booking</p>
                    </div>
                </div>

                <div class="detail-message">
                    <p>{{ $appointment->admin_notes ?: 'No administrator notes available.' }}</p>
                </div>

            </div>

        </div>


        <!-- Actions Sidebar -->
        <div class="col-lg-4">

            <div class="admin-panel-card appointment-actions-card">

                <div class="panel-heading">
                    <div>
                        <h5>Appointment Actions</h5>
                        <p>Manage booking status</p>
                    </div>
                </div>

                <div class="appointment-actions">

                    @if($appointment->status === 'pending')

                        <form method="POST" action="{{ route('admin.appointments.confirm', $appointment) }}"
                            onsubmit="return confirm('Confirm this appointment?')">

                            @csrf

                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i>
                                Confirm Appointment
                            </button>

                        </form>

                    @endif


                    @if(in_array($appointment->status, ['pending', 'confirmed']))

                        <form method="POST" action="{{ route('admin.appointments.cancel', $appointment) }}"
                            onsubmit="return confirm('Are you sure you want to cancel this appointment?')">

                            @csrf

                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-x-circle"></i>
                                Cancel Appointment
                            </button>

                        </form>

                    @endif


                    @if($appointment->status === 'cancelled')

                        <div class="cancelled-notice">
                            <i class="bi bi-info-circle"></i>
                            This appointment has been cancelled.
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

@endsection