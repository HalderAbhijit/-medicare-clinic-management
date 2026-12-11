<nav class="navbar navbar-expand-lg bg-white py-3 border-bottom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="{{ url('/') }}" style="color: #123B5D;">

            <i class="bi bi-heart-pulse-fill" style="color: #16A6A1;"></i>

            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/services') }}">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('doctors.index') }}">Doctors</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a href="{{ route('appointments.create') }}" class="btn btn-primary-custom">
                        Book Appointment
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>