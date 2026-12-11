@extends('layouts.public')

@section('title', 'Appointment Request Submitted | MediCare')

@section('content')

<section class="appointment-success-section">
    <div class="container">

        <div class="appointment-success-card">

            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <span class="section-tag">REQUEST RECEIVED</span>

            <h1>Appointment Request Submitted!</h1>

            <p class="success-description">
                Thank you, {{ $appointment->patient_name }}.
                Your appointment request has been received successfully.
            </p>

            <div class="booking-reference-box">
                <span>YOUR BOOKING REFERENCE</span>
                <strong>{{ $appointment->booking_reference }}</strong>
            </div>

            <div class="success-appointment-details">

                <h3>Appointment Details</h3>

                <div class="success-detail-row">
                    <span>Healthcare Service</span>
                    <strong>{{ $appointment->service->name }}</strong>
                </div>

                <div class="success-detail-row">
                    <span>Doctor</span>
                    <strong>{{ $appointment->doctor->name }}</strong>
                </div>

                <div class="success-detail-row">
                    <span>Date</span>
                    <strong>
                        {{ $appointment->appointment_date->format('d M Y') }}
                    </strong>
                </div>

                <div class="success-detail-row">
                    <span>Time</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                    </strong>
                </div>

                <div class="success-detail-row">
                    <span>Patient</span>
                    <strong>{{ $appointment->patient_name }}</strong>
                </div>

                <div class="success-detail-row">
                    <span>Phone</span>
                    <strong>{{ $appointment->patient_phone }}</strong>
                </div>

                <div class="success-detail-row">
                    <span>Request Status</span>
                    <span class="pending-status">
                        Pending Confirmation
                    </span>
                </div>

            </div>

            <div class="success-notice">
                <i class="bi bi-info-circle"></i>
                Your appointment is not confirmed yet. The clinic will
                review your request and confirm it separately.
            </div>

            <a href="{{ route('home') }}" class="btn btn-primary-custom mt-4">
                Back to Homepage
                <i class="bi bi-house ms-2"></i>
            </a>

        </div>

    </div>
</section>

@endsection