@extends('layouts.public')

@section('title', 'Our Healthcare Services | MediCare')

@section('description', 'Explore MediCare healthcare services, consultation fees, treatment durations and available
doctors.')

@section('content')

    {{-- PAGE HERO --}}
    <section class="services-hero">
        <div class="container text-center">
            <span class="section-tag">OUR HEALTHCARE SERVICES</span>
            <h1>Healthcare Designed Around You</h1>
            <p>
                Explore our healthcare services and find the right professional
                support for your needs.
            </p>
        </div>
    </section>

    {{-- SERVICES LIST --}}
    <section class="section-padding">
        <div class="container">

            <div class="services-page-heading mb-5">
                <div>
                    <h2>Explore Our Services</h2>
                    <p>Professional care with convenient appointment requests.</p>
                </div>
                <span class="service-count">
                    {{ $services->count() }} Services Available
                </span>
            </div>

            @if($services->isNotEmpty())

                <div class="row g-4">

                    @foreach($services as $service)

                        <div class="col-lg-4 col-md-6">

                            <div class="service-page-card h-100">

                                <div class="service-page-icon">
                                    <i class="bi bi-heart-pulse"></i>
                                </div>

                                <h3>{{ $service->name }}</h3>

                                <p class="service-description">
                                    {{ $service->description }}
                                </p>

                                <div class="service-doctors">
                                    <strong>Available Doctors</strong>

                                    @forelse($service->doctors as $doctor)
                                        <div class="doctor-service-item">
                                            <i class="bi bi-person-check"></i>
                                            {{ $doctor->name }}
                                            <span>{{ $doctor->specialization }}</span>
                                        </div>
                                    @empty
                                        <p class="text-muted small">
                                            Doctor information will be updated soon.
                                        </p>
                                    @endforelse
                                </div>

                                <div class="service-page-meta">
                                    <span>
                                        <i class="bi bi-clock"></i>
                                        {{ $service->duration_minutes }} minutes
                                    </span>

                                    <strong>
                                        {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format((float) $service->consultation_fee, 0) }}
                                    </strong>
                                </div>

                                <a href="{{ route('services.show', $service->slug) }}" class="service-explore-link">
                                    Explore Service
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="text-center py-5">
                    <i class="bi bi-hospital display-3 text-secondary"></i>
                    <h3 class="mt-3">No Services Available</h3>
                    <p class="text-muted">
                        Please check back later for available healthcare services.
                    </p>
                </div>

            @endif

        </div>
    </section>

    {{-- CTA --}}
    <section class="services-bottom-cta">
        <div class="container text-center">
            <h2>Need Help Choosing a Service?</h2>
            <p>
                Our healthcare team can help you find the appropriate service.
            </p>
            <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">
                Contact MediCare
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

@endsection