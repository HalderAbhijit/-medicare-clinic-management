@extends('layouts.public')

@section('title', 'About Us | MediCare')

@section('description', 'Learn about MediCare Clinic, our healthcare philosophy, mission, vision and commitment to patient-centred care.')

@section('content')

    {{-- ABOUT HERO --}}
    <section class="about-hero">
        <div class="container text-center">
            <span class="section-tag">ABOUT US</span>
            <h1>Caring for You, Every Step of the Way</h1>
            <p>
                {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}.
                We believe that quality healthcare begins with compassion,
                trust and a commitment to every patient.
            </p>
        </div>
    </section>

    {{-- INTRODUCTION --}}
    <section class="about-intro py-5">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="about-image-placeholder">
                        <i class="bi bi-heart-pulse"></i>
                        <span>{{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}</span>
                        <small>Healthcare with compassion</small>
                    </div>
                </div>

                <div class="col-lg-6">
                    <span class="section-tag">WHO WE ARE</span>
                    <h2>Healthcare That Puts People First</h2>

                    <p>
                        Welcome to {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }},
                        where your health and well-being are at the heart of everything we do.
                    </p>

                    <p>
                        We aim to provide accessible, dependable and patient-centred
                        healthcare through professional consultation, personalised
                        attention and a welcoming environment.
                    </p>

                    <p>
                        Our approach focuses on understanding each patient's needs,
                        encouraging informed decisions and supporting better health
                        at every stage of life.
                    </p>

                    <a href="{{ route('appointments.create') }}" class="btn btn-primary about-cta-btn">
                        Book an Appointment
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- MISSION AND VISION --}}
    <section class="about-purpose py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">OUR PURPOSE</span>
                <h2>What Guides Us</h2>
                <p>Our commitment shapes every patient interaction.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="purpose-card h-100">
                        <div class="purpose-icon">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>
                            To deliver compassionate, accessible and reliable
                            healthcare while treating every patient with dignity,
                            respect and individual attention.
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="purpose-card h-100">
                        <div class="purpose-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>
                            To build lasting relationships with our patients
                            and contribute to a healthier community through
                            responsible and patient-focused healthcare.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CORE VALUES --}}
    <section class="about-values py-5">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-tag">OUR CORE VALUES</span>
                <h2>The Principles Behind Our Care</h2>
                <p>The values that guide our work every day.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <i class="bi bi-heart"></i>
                        <h4>Compassion</h4>
                        <p>We listen, understand and care for every patient.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <i class="bi bi-shield-check"></i>
                        <h4>Trust</h4>
                        <p>We value transparency, respect and patient confidence.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <i class="bi bi-award"></i>
                        <h4>Excellence</h4>
                        <p>We strive for quality in every aspect of our service.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="value-card">
                        <i class="bi bi-people"></i>
                        <h4>Respect</h4>
                        <p>We treat every individual with dignity and kindness.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- WHY CHOOSE US --}}
    <section class="about-why py-5">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    <span class="section-tag">WHY MEDICARE</span>
                    <h2>Your Health Deserves Thoughtful Care</h2>
                    <p>
                        We focus on making your healthcare experience
                        comfortable, convenient and centred around your needs.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="why-item">
                        <i class="bi bi-person-check"></i>
                        <div>
                            <h5>Patient-Centred Approach</h5>
                            <p>Care and attention focused on individual needs.</p>
                        </div>
                    </div>

                    <div class="why-item">
                        <i class="bi bi-calendar-check"></i>
                        <div>
                            <h5>Convenient Appointments</h5>
                            <p>Simple online appointment request system.</p>
                        </div>
                    </div>

                    <div class="why-item">
                        <i class="bi bi-heart-pulse"></i>
                        <div>
                            <h5>Multiple Healthcare Services</h5>
                            <p>A range of healthcare services in one place.</p>
                        </div>
                    </div>

                    <div class="why-item">
                        <i class="bi bi-clock"></i>
                        <div>
                            <h5>Convenient Clinic Hours</h5>
                            <p>{{ $clinicSettings['opening_hours'] ?? 'Contact us for opening hours' }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FINAL CTA --}}
    <section class="about-final-cta py-5">
        <div class="container text-center">
            <h2>Your Health Journey Matters to Us</h2>
            <p>Take the next step towards better healthcare.</p>

            <a href="{{ route('appointments.create') }}" class="btn btn-light">
                Book Your Appointment
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

@endsection