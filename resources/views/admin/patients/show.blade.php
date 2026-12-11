@extends('layouts.admin')

@section('title', 'Patient Profile')
@section('page-heading', 'Patient Profile')
@section('page-subtitle', 'View patient information and appointment history')

@section('content')

<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h5 class="fw-bold mb-1">{{ $patient->name }}</h5>
            <p class="text-muted small mb-0">
                Patient ID: {{ $patient->patient_code }}
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('admin.patients.index') }}" class="btn btn-light border rounded-3">
                <i class="bi bi-arrow-left me-2"></i>
                Back
            </a>

            <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-primary rounded-3">
                <i class="bi bi-pencil me-2"></i>
                Edit Patient
            </a>

        </div>

    </div>


    {{-- Appointment Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted">Total Appointments</small>
                    <h3 class="fw-bold text-primary mb-0 mt-2">
                        {{ $appointmentStats->total ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted">Pending</small>
                    <h3 class="fw-bold text-warning mb-0 mt-2">
                        {{ $appointmentStats->pending ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted">Confirmed</small>
                    <h3 class="fw-bold text-success mb-0 mt-2">
                        {{ $appointmentStats->confirmed ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted">Cancelled</small>
                    <h3 class="fw-bold text-danger mb-0 mt-2">
                        {{ $appointmentStats->cancelled ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted">Completed</small>
                    <h3 class="fw-bold text-info mb-0 mt-2">
                        {{ $appointmentStats->completed ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        {{-- Patient Information --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-primary-subtle text-primary
                                                                            d-flex align-items-center justify-content-center fw-bold fs-3"
                            style="width:60px;height:60px;">

                            {{ strtoupper(substr($patient->name, 0, 1)) }}

                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                {{ $patient->name }}
                            </h5>

                            <small class="text-muted">
                                {{ $patient->patient_code }}
                            </small>
                        </div>

                    </div>

                </div>


                <div class="card-body px-4 pb-4">

                    <div class="mb-3">
                        <small class="text-muted d-block">Account Status</small>

                        @if($patient->is_active)
                        <span class="badge bg-success-subtle text-success mt-1">
                            Active
                        </span>
                        @else
                        <span class="badge bg-danger-subtle text-danger mt-1">
                            Inactive
                        </span>
                        @endif
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Mobile Number</small>
                        <strong>{{ $patient->phone }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Email Address</small>
                        <strong>{{ $patient->email ?? 'Not provided' }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Date of Birth</small>
                        <strong>
                            {{ $patient->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                        </strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Gender</small>
                        <strong>
                            {{ $patient->gender ? ucfirst($patient->gender) : 'Not provided' }}
                        </strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Address</small>
                        <strong>
                            {{ $patient->address ?? 'Not provided' }}
                        </strong>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Registration Date</small>
                        <strong>{{ $patient->created_at->format('d M Y, h:i A') }}</strong>
                    </div>


                </div>

            </div>

        </div>


        {{-- Appointment History --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-bold mb-1">Appointment History</h5>

                    <p class="text-muted small mb-0">
                        All appointments associated with this patient.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-3">

                        <a href="{{ route('admin.patients.show', ['patient' => $patient->id, 'filter' => 'all']) }}"
                            class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            All
                        </a>

                        <a href="{{ route('admin.patients.show', ['patient' => $patient->id, 'filter' => 'upcoming']) }}"
                            class="btn btn-sm {{ $filter === 'upcoming' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            <i class="bi bi-calendar-event me-1"></i> Upcoming
                        </a>

                        <a href="{{ route('admin.patients.show', ['patient' => $patient->id, 'filter' => 'past']) }}"
                            class="btn btn-sm {{ $filter === 'past' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            <i class="bi bi-calendar-check me-1"></i> Past
                        </a>

                    </div>

                </div>


                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Booking ID</th>
                                <th>Doctor / Service</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($appointments as $appointment)

                            <tr>

                                <td class="ps-4">
                                    <a href="{{ route('admin.appointments.show', $appointment) }}"
                                        class="fw-semibold text-decoration-none">

                                        {{ $appointment->booking_reference }}

                                    </a>
                                </td>

                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.appointments.show', $appointment) }}"
                                        class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye me-1"></i>
                                        View
                                    </a>
                                </td>

                                <td>
                                    {{ $appointment->doctor?->name ?? 'N/A' }}
                                    <small class="text-muted d-block">
                                        {{ $appointment->service?->name ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $appointment->appointment_date->format('d M Y') }}
                                    <small class="text-muted d-block">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                    </small>
                                </td>

                                <td>

                                    @php
                                    $statusClasses = [
                                    'pending' => 'warning',
                                    'confirmed' => 'success',
                                    'cancelled' => 'danger',
                                    'completed' => 'primary',
                                    ];
                                    @endphp

                                    <span
                                        class="badge bg-{{ $statusClasses[$appointment->status] ?? 'secondary' }}-subtle text-{{ $statusClasses[$appointment->status] ?? 'secondary' }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <i class="bi bi-calendar-x fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        No appointments found for this patient.
                                    </p>

                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>
                    @if($appointments->hasPages())
                    <div class="p-3 border-top">
                        {{ $appointments->links() }}
                    </div>
                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection