@extends('layouts.public')

@section('title', 'Contact Us | MediCare')

@section('description', 'Contact MediCare Clinic for appointments, healthcare enquiries and assistance.')

@section('content')

    <section class="contact-hero py-5">
        <div class="container text-center">
            <span class="section-tag">GET IN TOUCH</span>
            <h1>We Are Here to Help You</h1>
            <p>Have a question or need assistance? Our team is happy to help.</p>
        </div>
    </section>

    <section class="contact-section py-5">
        <div class="container">
            <div class="row g-4">

                <!-- Contact Information -->
                <div class="col-lg-5">
                    <div class="contact-info-card h-100">
                        <h3>Contact Information</h3>
                        <p>Reach out to us using any of the following details.</p>

                        <div class="contact-info-item">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <h6>Our Address</h6>
                                <p>{{ $clinicSettings['address'] ?? 'Address not available' }}</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <h6>Phone Number</h6>
                                <p>{{ $clinicSettings['phone'] ?? 'Phone not available' }}</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="bi bi-envelope"></i>
                            <div>
                                <h6>Email Address</h6>
                                <p>{{ $clinicSettings['email'] ?? 'Email not available' }}</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="bi bi-clock"></i>
                            <div>
                                <h6>Opening Hours</h6>
                                <p>{{ $clinicSettings['opening_hours'] ?? 'Please contact us for opening hours' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card">

                        <h3>Send Us a Message</h3>
                        <p>Fill out the form below and our team will get back to you.</p>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                Please correct the errors below and try again.
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Subject *</label>
                                    <input type="text" name="subject"
                                        class="form-control @error('subject') is-invalid @enderror"
                                        value="{{ old('subject') }}" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Your Message *</label>
                                    <textarea name="message" rows="5"
                                        class="form-control @error('message') is-invalid @enderror"
                                        required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary contact-submit-btn">
                                        Send Message
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection