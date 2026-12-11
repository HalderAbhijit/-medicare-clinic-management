<footer class="text-white pt-5 pb-3" style="background: #123B5D;">

    <div class="container">

        <div class="row g-4">

            {{-- Clinic Information --}}
            <div class="col-lg-4">

                <h3 class="fw-bold mb-3">
                    <i class="bi bi-heart-pulse-fill" style="color: #16A6A1;"></i>

                    {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
                </h3>

                <p class="text-white-50">
                    {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}
                </p>

                <p class="text-white-50">
                    Providing accessible healthcare and professional
                    medical consultation.
                </p>

            </div>

            {{-- Quick Links --}}
            <div class="col-lg-2 col-md-4">

                <h6 class="fw-bold mb-3">Quick Links</h6>

                <ul class="list-unstyled text-white-50">

                    <li class="mb-2">
                        <a href="{{ url('/') }}" class="text-white-50">Home</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ url('/about') }}" class="text-white-50">About</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('services.index') }}" class="text-white-50">Services</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('doctors.index') }}" class="text-white-50">Doctors</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('appointments.create') }}" class="text-white-50">
                            Book Appointment
                        </a>
                    </li>

                </ul>

            </div>

            {{-- Services --}}
            <div class="col-lg-3 col-md-4">

                <h6 class="fw-bold mb-3">Our Services</h6>

                <ul class="list-unstyled text-white-50">
                    <li class="mb-2">General Consultation</li>
                    <li class="mb-2">Physiotherapy</li>
                    <li class="mb-2">Dental Care</li>
                    <li class="mb-2">Skin Consultation</li>
                </ul>

            </div>

            {{-- Contact Information --}}
            <div class="col-lg-3 col-md-4">

                <h6 class="fw-bold mb-3">Contact Us</h6>

                <p class="text-white-50">
                    <i class="bi bi-geo-alt me-2"></i>
                    {{ $clinicSettings['address'] ?? '' }}
                </p>

                <p class="text-white-50">
                    <i class="bi bi-telephone me-2"></i>
                    <a href="tel:{{ $clinicSettings['phone'] ?? '' }}" class="text-white-50">
                        {{ $clinicSettings['phone'] ?? '' }}
                    </a>
                </p>

                <p class="text-white-50">
                    <i class="bi bi-envelope me-2"></i>
                    <a href="mailto:{{ $clinicSettings['email'] ?? '' }}" class="text-white-50">
                        {{ $clinicSettings['email'] ?? '' }}
                    </a>
                </p>

                <p class="text-white-50">
                    <i class="bi bi-clock me-2"></i>
                    {{ $clinicSettings['opening_hours'] ?? '' }}
                </p>

            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="text-center text-white-50 small">

            © {{ date('Y') }}
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}.

            All Rights Reserved.

        </div>

    </div>

</footer>