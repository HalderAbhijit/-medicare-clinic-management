@extends('layouts.public')

@section('title', 'Book an Appointment | MediCare')

@section('description', 'Request a healthcare appointment with MediCare.')

@section('content')

<section class="appointment-page-hero">
    <div class="container text-center">
        <span class="section-tag">ONLINE APPOINTMENT</span>
        <h1>Book Your Appointment</h1>
        <p>Choose your service, doctor and preferred consultation time.</p>
    </div>
</section>

<section class="section-padding appointment-section">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <form action="{{ route('appointments.store') }}" method="POST" class="appointment-form-card">

                    @csrf
                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="appointment-form-heading">
                        <h2>Appointment Request Form</h2>
                        <p>Fields marked with * are required.</p>
                    </div>

                    {{-- SERVICE AND DOCTOR --}}
                    <div class="appointment-form-section">
                        <h4>
                            <span>01</span>
                            Select Healthcare Service
                        </h4>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="service_id" class="form-label">
                                    Healthcare Service *
                                </label>

                                <select id="service_id" name="service_id" class="form-select" required>
                                    <option value="">Select a service</option>

                                    @foreach($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }}
                                        —
                                        {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format((float) $service->consultation_fee, 0) }}
                                    </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="doctor_id" class="form-label">
                                    Select Doctor *
                                </label>

                                <select id="doctor_id" name="doctor_id" class="form-select" required disabled>
                                    <option value="">Select a service first</option>

                                    @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}"
                                        data-services="{{ $doctor->services->pluck('id')->implode(',') }}">
                                        {{ $doctor->name }}
                                        — {{ $doctor->specialization }}
                                    </option>
                                    @endforeach

                                </select>

                                <small class="form-text">
                                    Doctors will appear according to the selected service.
                                </small>
                            </div>

                        </div>
                    </div>

                    {{-- DATE AND TIME --}}
                    <div class="appointment-form-section">
                        <h4>
                            <span>02</span>
                            Choose Appointment Date and Time
                        </h4>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="appointment_date" class="form-label">
                                    Preferred Date *
                                </label>

                                <input type="date" id="appointment_date" name="appointment_date" class="form-control"
                                    min="{{ now()->toDateString() }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="appointment_time" class="form-label">
                                    Preferred Time *
                                </label>

                                <select id="appointment_time" name="appointment_time" class="form-select" required
                                    disabled>
                                    <option value="">Select a doctor and date first</option>
                                </select>

                                <small class="form-text">
                                    Available slots will be loaded in the next development step.
                                </small>
                            </div>

                        </div>

                        <div id="availability-message" class="availability-message mt-3">
                            Select a doctor and date to check availability.
                        </div>
                    </div>

                    {{-- PATIENT INFORMATION --}}
                    <div class="appointment-form-section">
                        <h4>
                            <span>03</span>
                            Patient Information
                        </h4>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="patient_name" class="form-label">
                                    Full Name *
                                </label>

                                <input type="text" id="patient_name" name="patient_name" class="form-control"
                                    placeholder="Enter your full name" minlength="2" maxlength="150"
                                    pattern="[\p{L}][\p{L}\s.'-]*" value="{{ old('patient_name') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="patient_phone" class="form-label">
                                    Phone Number *
                                </label>

                                <input type="tel" id="patient_phone" name="patient_phone" class="form-control"
                                    placeholder="e.g. 9876543210" pattern="(\+91)?[6-9][0-9]{9}"
                                    title="Enter a valid 10-digit Indian mobile number, optionally with +91."
                                    value="{{ old('patient_phone') }}" required>
                            </div>

                            <div class="col-12">
                                <label for="patient_email" class="form-label">
                                    Email Address *
                                </label>

                                <input type="email" id="patient_email" name="patient_email" class="form-control"
                                    placeholder="Enter your email address" maxlength="255" required>
                            </div>

                            <div class="col-12">
                                <label for="patient_message" class="form-label">
                                    Additional Information
                                </label>

                                <textarea id="patient_message" name="patient_message" class="form-control" rows="4"
                                    maxlength="2000"
                                    placeholder="Share any information relevant to your appointment (optional)"></textarea>
                            </div>

                        </div>
                    </div>

                    {{-- SUBMISSION --}}
                    <div class="appointment-submit-section">

                        <div class="appointment-notice">
                            <i class="bi bi-info-circle"></i>
                            Submitting this form sends an appointment request.
                            Your appointment is not confirmed until the clinic
                            approves it.
                        </div>

                        <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                            Submit Appointment Request
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>

                    </div>
                </form>

            </div>

        </div>
    </div>

    </div>
</section>

@endsection