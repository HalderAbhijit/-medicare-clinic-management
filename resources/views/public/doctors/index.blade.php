@extends('layouts.public')

@section('title', 'Our Doctors | MediCare')

@section('description', 'Meet the healthcare professionals at MediCare. Explore their qualifications, specializations
and experience.')

@section('content')

{{-- PAGE HERO --}}
<section class="doctors-hero">
    <div class="container text-center">
        <span class="section-tag">MEET OUR MEDICAL TEAM</span>
        <h1>Our Experienced Doctors</h1>
        <p>
            Get to know our healthcare professionals and find
            the right doctor for your healthcare needs.
        </p>
    </div>
</section>

{{-- DOCTORS DIRECTORY --}}
<section class="section-padding">
    <div class="container">

        <div class="doctors-page-heading mb-5">
            <div>
                <h2>Find Your Doctor</h2>
                <p>Explore our team of healthcare professionals.</p>
            </div>

            <span class="doctor-count">
                {{ $doctors->count() }}
                {{ Str::plural('Doctor', $doctors->count()) }}
            </span>
        </div>

        @if($doctors->isNotEmpty())

        <div class="row g-4">

            @foreach($doctors as $doctor)

            <div class="col-lg-4 col-md-6">

                <div class="doctor-directory-card h-100">

                    <div class="doctor-directory-image">

                        @if($doctor->photo)
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}">
                        @else
                        <i class="bi bi-person-circle"></i>
                        @endif

                    </div>

                    <div class="doctor-directory-content">

                        <span class="doctor-directory-specialization">
                            {{ $doctor->specialization }}
                        </span>

                        <h3>{{ $doctor->name }}</h3>

                        <p class="doctor-directory-qualification">
                            {{ $doctor->qualification }}
                        </p>

                        <div class="doctor-directory-experience">
                            <i class="bi bi-award"></i>
                            {{ $doctor->experience_years }} Years Experience
                        </div>

                        <div class="doctor-directory-services">
                            <strong>Services:</strong>

                            @forelse($doctor->services as $service)
                            <span>{{ $service->name }}</span>
                            @empty
                            <span>Information coming soon</span>
                            @endforelse

                        </div>

                        <a href="{{ route('doctors.show', $doctor->slug) }}" class="doctor-profile-link">
                            View Full Profile
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        @else

        <div class="text-center py-5">
            <i class="bi bi-person-exclamation display-3 text-secondary"></i>
            <h3 class="mt-3">No Doctors Available</h3>
            <p class="text-muted">
                Please check back later.
            </p>
        </div>

        @endif

    </div>
</section>

{{-- CTA --}}
<section class="services-bottom-cta">
    <div class="container text-center">
        <h2>Your Health Deserves Professional Attention</h2>
        <p>
            Explore our healthcare services and request an appointment.
        </p>

        <a href="{{ route('services.index') }}" class="btn btn-light btn-lg">
            Explore Our Services
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

@endsection