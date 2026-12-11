@extends('layouts.admin')

@section('title', 'Appointments')
@section('page-heading', 'Appointment Management')
@section('page-subtitle', 'Manage patient appointment requests')

@section('content')

    <div class="dashboard-heading">
        <div>
            <h2>Appointments</h2>
            <p>View, search and filter all clinic appointments.</p>
        </div>

        <div class="appointment-total">
            <i class="bi bi-calendar-check"></i>
            {{ $appointments->total() }} Total Records
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="admin-panel-card mb-4">
        <div class="filter-header">
            <h5><i class="bi bi-funnel"></i> Search & Filters</h5>
        </div>

        <form method="GET" action="{{ route('admin.appointments.index') }}" class="appointment-filter-form">

            <div class="row g-3">

                <div class="col-lg-4 col-md-6">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Patient, phone or booking ID"
                        value="{{ request('search') }}">
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'confirmed', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select">
                        <option value="">All Doctors</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" @selected((string) request('doctor_id') === (string) $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Service</label>
                    <select name="service_id" class="form-select">
                        <option value="">All Services</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" @selected(
                                (string) request('service_id') === (string) $service->
                                    id
                            )>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="appointment_date" class="form-control"
                        value="{{ request('appointment_date') }}">
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Apply Filters
                </button>

                <a href="{{ route('admin.appointments.index') }}" class="btn btn-light">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>

        </form>
    </div>


    <!-- Appointment Table -->
    <div class="admin-panel-card">

        <div class="panel-heading">
            <div>
                <h5>All Appointments</h5>
                <p>Patient booking records and appointment status</p>
            </div>

            <span class="panel-icon">
                <i class="bi bi-calendar2-week"></i>
            </span>
        </div>

        <div class="table-responsive">

            <table class="table admin-table align-middle">

                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Doctor</th>
                        <th>Service</th>
                        <th>Appointment Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($appointments as $appointment)

                        <tr>
                            <td>
                                <strong>{{ $appointment->booking_reference }}</strong>
                            </td>

                            <td>
                                <strong>{{ $appointment->patient_name }}</strong>
                            </td>

                            <td>
                                {{ $appointment->patient_phone }}
                                <br>
                                <small class="text-muted">
                                    {{ $appointment->patient_email }}
                                </small>
                            </td>

                            <td>
                                {{ $appointment->doctor?->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $appointment->service?->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $appointment->appointment_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </td>

                            <td>
                                <span class="status-badge {{ $appointment->status }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.appointments.show', $appointment) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2 text-muted"></i>
                                No appointments found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $appointments->links() }}
        </div>

    </div>

@endsection