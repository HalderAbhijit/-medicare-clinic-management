@extends('layouts.public')

@section('title', 'MediCare | Your Health, Our Priority')

@section('description', 'Find trusted doctors, explore healthcare services and request appointments online with
MediCare.')

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center gy-5">

                <div class="col-lg-6">
                    <span class="hero-label">
                        <i class="bi bi-heart-pulse-fill"></i>
                        YOUR HEALTH, OUR PRIORITY
                    </span>

                    <h1 class="hero-title mt-4">
                        Better Healthcare.
                        <span>Better Life.</span>
                    </h1>

                    <p class="hero-description mt-3">
                        Experience accessible, compassionate and professional
                        healthcare. Find the right doctor and book your
                        appointment with ease.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/appointments/book') }}" class="btn btn-secondary-custom btn-lg">
                            Book an Appointment
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        <a href="{{ url('/doctors') }}" class="btn btn-outline-primary-custom btn-lg">
                            Meet Our Doctors
                        </a>
                    </div>

                    <div class="hero-trust mt-5">
                        <div>
                            <i class="bi bi-patch-check-fill"></i>
                            Professional Care
                        </div>
                        <div>
                            <i class="bi bi-calendar-check-fill"></i>
                            Easy Booking
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=1000"
                            alt="Healthcare professional in a modern clinic" class="hero-image">

                        <div class="hero-floating-card">
                            <div class="floating-icon">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                            <div>
                                <strong>Healthcare Made Simple</strong>
                                <p>Care that puts you first</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- STATISTICS --}}
    <section class="stats-section">
        <div class="container">
            <div class="row text-center g-4">

                <div class="col-6 col-lg-3">
                    <h2>{{ $doctorCount }}+</h2>
                    <p>Experienced Doctors</p>
                </div>

                <div class="col-6 col-lg-3">
                    <h2>{{ $serviceCount }}+</h2>
                    <p>Healthcare Services</p>
                </div>

                <div class="col-6 col-lg-3">
                    <h2>6 Days</h2>
                    <p>Weekly Availability</p>
                </div>

                <div class="col-6 col-lg-3">
                    <h2>Online</h2>
                    <p>Appointment Requests</p>
                </div>

            </div>
        </div>
    </section>


    {{-- SERVICES --}}
    <section class="section-padding">
        <div class="container">

            <div class="section-header text-center mb-5">
                <span class="section-eyebrow">WHAT WE OFFER</span>
                <h2 class="section-heading">Our Healthcare Services</h2>
                <p class="section-subtitle">
                    Comprehensive healthcare services designed to support
                    your health and wellbeing.
                </p>
            </div>

            <div class="row g-4">

                @forelse($services as $service)

                    <div class="col-md-6 col-lg-4">

                        <div class="service-card h-100">

                            <div class="service-icon">
                                <i class="bi bi-heart-pulse"></i>
                            </div>

                            <h4>{{ $service->name }}</h4>

                            <p>{{ $service->description }}</p>

                            <div class="service-meta">
                                <span>
                                    <i class="bi bi-clock"></i>
                                    {{ $service->duration_minutes }} minutes
                                </span>

                                <strong>
                                    {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format((float) $service->consultation_fee, 0) }}
                                </strong>
                            </div>

                            <a href="{{ url('/services/' . $service->slug) }}" class="service-link">
                                Explore Service
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">
                        No services available currently.
                    </div>

                @endforelse

            </div>

            <div class="text-center mt-5">
                <a href="{{ url('/services') }}" class="btn btn-primary-custom">
                    View All Services
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </section>


    {{-- WHY CHOOSE US --}}
    <section class="why-section section-padding">
        <div class="container">

            <div class="row align-items-center gy-5">

                <div class="col-lg-5">
                    <span class="section-eyebrow">WHY MEDICARE</span>

                    <h2 class="section-heading mt-2">
                        Healthcare That Puts You First
                    </h2>

                    <p class="text-muted">
                        We believe quality healthcare should be accessible,
                        convenient and centered around every patient's needs.
                    </p>

                    <a href="{{ url('/about') }}" class="btn btn-primary-custom mt-3">
                        Discover MediCare
                    </a>
                </div>

                <div class="col-lg-7">

                    <div class="row g-4">

                        <div class="col-sm-6">
                            <div class="benefit-card">
                                <i class="bi bi-person-check-fill"></i>
                                <h5>Qualified Doctors</h5>
                                <p>Explore professional doctor profiles and specializations.</p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="benefit-card">
                                <i class="bi bi-calendar2-check-fill"></i>
                                <h5>Easy Appointments</h5>
                                <p>Submit appointment requests through our online platform.</p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="benefit-card">
                                <i class="bi bi-heart-fill"></i>
                                <h5>Patient Focused</h5>
                                <p>Designed around convenience, communication and care.</p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="benefit-card">
                                <i class="bi bi-shield-check"></i>
                                <h5>Organized Care</h5>
                                <p>Clear service information and structured appointment management.</p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>


    {{-- DOCTORS --}}
    <section class="section-padding">
        <div class="container">

            <div class="section-header text-center mb-5">
                <span class="section-eyebrow">MEET OUR TEAM</span>
                <h2 class="section-heading">Our Doctors</h2>
                <p class="section-subtitle">
                    Explore our healthcare professionals and their areas
                    of specialization.
                </p>
            </div>

            <div class="row g-4">

                @forelse($doctors as $doctor)

                    <div class="col-md-6 col-lg-4">

                        <div class="doctor-card h-100">

                            <div class="doctor-avatar">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div class="doctor-content">

                                <span class="doctor-specialization">
                                    {{ $doctor->specialization }}
                                </span>

                                <h4>{{ $doctor->name }}</h4>

                                <p class="doctor-qualification">
                                    {{ $doctor->qualification }}
                                </p>

                                <p class="doctor-experience">
                                    <i class="bi bi-award"></i>
                                    {{ $doctor->experience_years }} years of experience
                                </p>

                                <a href="{{ url('/doctors/' . $doctor->slug) }}" class="doctor-link">
                                    View Profile
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">
                        No doctors available currently.
                    </div>

                @endforelse

            </div>

            <div class="text-center mt-5">
                <a href="{{ url('/doctors') }}" class="btn btn-primary-custom">
                    Meet All Doctors
                </a>
            </div>

        </div>
    </section>

    {{-- FREQUENTLY ASKED QUESTIONS --}}
    <section class="faq-section section-padding">
        <div class="container">

            <div class="section-header text-center mb-5">
                <span class="section-eyebrow">HAVE QUESTIONS?</span>
                <h2 class="section-heading">Frequently Asked Questions</h2>
                <p class="section-subtitle">
                    Find answers to common questions about our healthcare
                    services and appointment process.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9">

                    @if($faqs->isNotEmpty())

                        <div class="accordion faq-accordion" id="faqAccordion">

                            @foreach($faqs as $faq)

                                <div class="accordion-item faq-item">

                                    <h2 class="accordion-header" id="faqHeading{{ $faq->id }}">

                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faqCollapse{{ $faq->id }}" aria-expanded="false"
                                            aria-controls="faqCollapse{{ $faq->id }}">

                                            <span class="faq-question-number">
                                                {{ $loop->iteration }}
                                            </span>

                                            {{ $faq->question }}

                                        </button>
                                    </h2>

                                    <div id="faqCollapse{{ $faq->id }}" class="accordion-collapse collapse"
                                        aria-labelledby="faqHeading{{ $faq->id }}" data-bs-parent="#faqAccordion">

                                        <div class="accordion-body">
                                            {{ $faq->answer }}
                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="text-center text-muted py-4">
                            No frequently asked questions are available currently.
                        </div>

                    @endif

                </div>
            </div>

        </div>
    </section>


    {{-- APPOINTMENT CTA --}}
    <section class="appointment-cta">
        <div class="container text-center">

            <span class="section-eyebrow text-white-50">
                TAKE THE FIRST STEP
            </span>

            <h2>Ready to Take Care of Your Health?</h2>

            <p>
                Find a doctor and submit your appointment request today.
            </p>

            <a href="{{ url('/appointments/book') }}" class="btn btn-light btn-lg mt-3">
                Book Your Appointment
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>
    </section>

@endsection