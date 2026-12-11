@extends('layouts.public')

@section('title', $service->name . ' | MediCare')

@section('description', $service->description)

@section('content')

{{-- BREADCRUMB --}}
<section class="service-detail-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('services.index') }}">Services</a>
                </li>
                <li class="breadcrumb-item active">
                    {{ $service->name }}
                </li>
            </ol>
        </nav>

        <div class="row align-items-center g-5 mt-2">

            <div class="col-lg-7">
                <span class="section-tag">MEDICARE HEALTHCARE SERVICES</span>

                <h1>{{ $service->name }}</h1>

                <p class="service-detail-intro">
                    {{ $service->description }}
                </p>

                <div class="service-detail-highlights">
                    <div>
                        <i class="bi bi-clock"></i>
                        <span>
                            {{ $service->duration_minutes }} Minutes
                        </span>
                    </div>

                    <div>
                        <i class="bi bi-currency-rupee"></i>
                        <span>
                            {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format((float) $service->consultation_fee, 0) }}
                        </span>
                    </div>

                    <div>
                        <i class="bi bi-person-check"></i>
                        <span>
                            {{ $service->doctors->count() }}
                            {{ Str::plural('Doctor', $service->doctors->count()) }}
                        </span>
                    </div>
                </div>

                <a href="{{ url('/appointments/book') }}" class="btn btn-primary-custom mt-4">
                    Book an Appointment
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="col-lg-5">
                <div class="service-detail-visual">
                    <div class="service-detail-visual-icon">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <h3>Professional Healthcare</h3>
                    <p>
                        Explore available healthcare professionals
                        and request an appointment conveniently.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- SERVICE INFORMATION --}}
<section class="section-padding">
    <div class="container">

        <div class="row g-5">

            <div class="col-lg-8">

                <span class="section-tag">ABOUT THIS SERVICE</span>

                <h2 class="service-detail-heading">
                    Understanding {{ $service->name }}
                </h2>

                <p class="service-detail-text">
                    {{ $service->description }}
                </p>

                <div class="service-information-box">
                    <div class="service-information-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <h4>Convenient Appointment Requests</h4>
                        <p>
                            Choose an available healthcare professional
                            and submit an appointment request through MediCare.
                        </p>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="service-booking-card">

                    <h3>Service Information</h3>

                    <div class="booking-info-row">
                        <span>Service</span>
                        <strong>{{ $service->name }}</strong>
                    </div>

                    <div class="booking-info-row">
                        <span>Duration</span>
                        <strong>{{ $service->duration_minutes }} minutes</strong>
                    </div>

                    <div class="booking-info-row">
                        <span>Consultation Fee</span>
                        <strong>
                            {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format((float) $service->consultation_fee, 0) }}
                        </strong>
                    </div>

                    <div class="booking-info-row">
                        <span>Doctors</span>
                        <strong>{{ $service->doctors->count() }} Available</strong>
                    </div>

                    <a href="{{ url('/appointments/book') }}" class="btn btn-primary-custom w-100 mt-3">
                        Request Appointment
                    </a>

                    <p class="booking-disclaimer">
                        Appointment requests are subject to confirmation.
                    </p>

                </div>

            </div>

        </div>

    </div>
</section>

{{-- ASSOCIATED DOCTORS --}}
<section class="section-padding associated-doctors-section">
    <div class="container">

        <div class="text-center section-heading">
            <span class="section-tag">OUR MEDICAL PROFESSIONALS</span>
            <h2>Doctors Providing This Service</h2>
            <p>Explore the healthcare professionals associated with this service.</p>
        </div>

        @if($service->doctors->isNotEmpty())

        <div class="row g-4 justify-content-center">

            @foreach($service->doctors as $doctor)

            <div class="col-lg-4 col-md-6">

                <div class="associated-doctor-card">

                    <div class="associated-doctor-avatar">
                        @if($doctor->photo)
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}">
                        @else
                        <i class="bi bi-person-fill"></i>
                        @endif
                    </div>

                    <div class="associated-doctor-content">

                        <span class="doctor-specialization">
                            {{ $doctor->specialization }}
                        </span>

                        <h3>{{ $doctor->name }}</h3>

                        <p>{{ $doctor->qualification }}</p>

                        <div class="doctor-experience">
                            <i class="bi bi-award"></i>
                            {{ $doctor->experience_years }} Years Experience
                        </div>

                        <a href="{{ url('/appointments/book') }}" class="doctor-appointment-link">
                            Book with this Doctor
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        @else

        <div class="text-center py-4">
            <p class="text-muted">
                No doctors are currently associated with this service.
            </p>
        </div>

        @endif

    </div>
</section>

{{-- FINAL CTA --}}
<section class="services-bottom-cta">
    <div class="container text-center">
        <h2>Ready to Take the Next Step?</h2>
        <p>
            Submit an appointment request with MediCare.
        </p>

        <a href="{{ url('/appointments/book') }}" class="btn btn-light btn-lg">
            Book Your Appointment
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

@endsection