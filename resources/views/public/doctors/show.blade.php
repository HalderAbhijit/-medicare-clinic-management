@extends('layouts.public')

@section('title', $doctor->name . ' | MediCare')

@section('description', 'View the professional profile, qualifications, experience and availability of ' . $doctor->name
. '.')

@section('content')

{{-- BREADCRUMB --}}
<section class="doctor-profile-hero">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('doctors.index') }}">Doctors</a>
                </li>
                <li class="breadcrumb-item active">
                    {{ $doctor->name }}
                </li>
            </ol>
        </nav>

        <div class="row align-items-center g-5 mt-3">

            <div class="col-lg-4">
                <div class="doctor-profile-photo">

                    @if($doctor->photo)
                    <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}">
                    @else
                    <i class="bi bi-person-circle"></i>
                    @endif

                </div>
            </div>

            <div class="col-lg-8">

                <span class="section-tag">MEDICARE MEDICAL PROFESSIONAL</span>

                <h1>{{ $doctor->name }}</h1>

                <h4 class="doctor-profile-specialization">
                    {{ $doctor->specialization }}
                </h4>

                <p class="doctor-profile-qualification">
                    {{ $doctor->qualification }}
                </p>

                <div class="doctor-profile-highlights">

                    <div>
                        <i class="bi bi-award"></i>
                        <span>
                            {{ $doctor->experience_years }} Years Experience
                        </span>
                    </div>

                    <div>
                        <i class="bi bi-heart-pulse"></i>
                        <span>
                            {{ $doctor->services->count() }} Services
                        </span>
                    </div>

                </div>

                <a href="{{ url('/appointments/book') }}" class="btn btn-primary-custom mt-4">
                    Request an Appointment
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </div>
</section>

{{-- DOCTOR BIO --}}
<section class="section-padding">
    <div class="container">

        <div class="row g-5">

            <div class="col-lg-7">

                <span class="section-tag">PROFESSIONAL PROFILE</span>

                <h2 class="doctor-profile-heading">
                    About {{ $doctor->name }}
                </h2>

                <div class="doctor-biography">
                    @if($doctor->bio)
                    {{ $doctor->bio }}
                    @else
                    <p>
                        Professional profile information will be
                        updated soon.
                    </p>
                    @endif
                </div>

                <div class="doctor-profile-information">

                    <div>
                        <i class="bi bi-mortarboard"></i>
                        <div>
                            <strong>Qualification</strong>
                            <span>{{ $doctor->qualification ?: 'Not specified' }}</span>
                        </div>
                    </div>

                    <div>
                        <i class="bi bi-briefcase"></i>
                        <div>
                            <strong>Experience</strong>
                            <span>{{ $doctor->experience_years }} Years</span>
                        </div>
                    </div>

                    <div>
                        <i class="bi bi-heart-pulse"></i>
                        <div>
                            <strong>Specialization</strong>
                            <span>{{ $doctor->specialization }}</span>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="doctor-profile-booking-card">

                    <span class="section-tag">BOOK A CONSULTATION</span>

                    <h3>Schedule Your Visit</h3>

                    <p>
                        Submit an appointment request with
                        {{ $doctor->name }}.
                    </p>

                    <a href="{{ url('/appointments/book') }}" class="btn btn-primary-custom w-100">
                        Request Appointment
                    </a>

                    <p class="booking-disclaimer">
                        Requests are subject to clinic confirmation.
                    </p>

                </div>

            </div>

        </div>

    </div>
</section>

{{-- ASSOCIATED SERVICES --}}
<section class="section-padding doctor-associated-services">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-tag">HEALTHCARE SERVICES</span>
            <h2>Services Provided</h2>
            <p>Explore the services associated with this doctor.</p>
        </div>

        <div class="row g-4 justify-content-center">

            @forelse($doctor->services as $service)

            <div class="col-lg-4 col-md-6">

                <div class="doctor-service-profile-card">

                    <div class="service-page-icon">
                        <i class="bi bi-heart-pulse"></i>
                    </div>

                    <h4>{{ $service->name }}</h4>

                    <p>{{ $service->description }}</p>

                    <div class="service-page-meta">
                        <span>
                            {{ $service->duration_minutes }} minutes
                        </span>

                        <strong>
                            {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format((float) $service->consultation_fee, 0) }}
                        </strong>
                    </div>

                    <a href="{{ route('services.show', $service->slug) }}" class="doctor-profile-link">
                        Explore Service
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            @empty

            <div class="col-12 text-center">
                <p class="text-muted">
                    No associated services are currently available.
                </p>
            </div>

            @endforelse

        </div>

    </div>
</section>

{{-- WEEKLY AVAILABILITY --}}
<section class="section-padding">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-tag">WEEKLY SCHEDULE</span>
            <h2>Doctor Availability</h2>
            <p>View the doctor's regular weekly consultation schedule.</p>
        </div>

        @php
        $days = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        ];

        $availability = $doctor->availabilities->keyBy('day_of_week');
        @endphp

        <div class="availability-table-wrapper">

            <table class="table availability-table align-middle">

                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Consultation Hours</th>
                        <th>Availability</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($days as $dayNumber => $dayName)

                    @php
                    $schedule = $availability->get($dayNumber);
                    @endphp

                    <tr>
                        <td><strong>{{ $dayName }}</strong></td>

                        <td>
                            @if($schedule && $schedule->is_available)
                            {{ date('g:i A', strtotime($schedule->start_time)) }}
                            -
                            {{ date('g:i A', strtotime($schedule->end_time)) }}
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td>
                            @if($schedule && $schedule->is_available)
                            <span class="availability-status available">
                                Available
                            </span>
                            @else
                            <span class="availability-status unavailable">
                                Not Available
                            </span>
                            @endif
                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <p class="availability-note">
            <i class="bi bi-info-circle"></i>
            This is the regular weekly schedule. Actual appointment
            availability may vary and requires confirmation.
        </p>

    </div>
</section>

{{-- FINAL CTA --}}
<section class="services-bottom-cta">
    <div class="container text-center">
        <h2>Consult with {{ $doctor->name }}</h2>
        <p>Take the next step towards professional healthcare.</p>

        <a href="{{ url('/appointments/book') }}" class="btn btn-light btn-lg">
            Request an Appointment
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

@endsection