@extends('layouts.admin')

@section('title', 'Doctor Management')
@section('page-heading', 'Doctor Management')
@section('page-subtitle', 'Manage clinic doctors and their profiles')

@section('content')

    <div class="dashboard-heading">
        <div>
            <h2>Doctors</h2>
            <p>Manage your clinic's medical professionals.</p>
        </div>

        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Add New Doctor
        </a>
    </div>

    <div class="row g-4">

        @forelse($doctors as $doctor)

            <div class="col-xl-4 col-md-6">

                <div class="doctor-admin-card">

                    <div class="doctor-admin-header">

                        <div class="doctor-admin-avatar">
                            @if($doctor->photo)
                                <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}">
                            @else
                                <i class="bi bi-person-fill"></i>
                            @endif
                        </div>

                        <div class="doctor-admin-status">
                            <span class="status-badge {{ $doctor->is_active ? 'confirmed' : 'cancelled' }}">
                                {{ $doctor->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                    </div>

                    <div class="doctor-admin-info">

                        <h5>{{ $doctor->name }}</h5>

                        <p class="doctor-specialization">
                            {{ $doctor->specialization }}
                        </p>

                        <div class="doctor-admin-meta">
                            <span>
                                <i class="bi bi-mortarboard"></i>
                                {{ $doctor->qualification ?: 'Qualification not provided' }}
                            </span>

                            <span>
                                <i class="bi bi-briefcase"></i>
                                {{ $doctor->experience_years }}
                                {{ $doctor->experience_years == 1 ? 'Year' : 'Years' }} Experience
                            </span>

                            <span>
                                <i class="bi bi-calendar-check"></i>
                                {{ $doctor->appointments_count }} Appointments
                            </span>
                        </div>

                        <div class="doctor-service-list">
                            <small>Assigned Services</small>

                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @forelse($doctor->services as $service)
                                    <span class="doctor-service-tag">
                                        {{ $service->name }}
                                    </span>
                                @empty
                                    <span class="text-muted small">No services assigned</span>
                                @endforelse
                            </div>
                        </div>

                    </div>

                    <div class="doctor-admin-actions">

                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <a href="{{ route('admin.doctors.availability.edit', $doctor) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-calendar-week"></i> Schedule
                        </a>

                        <form method="POST" action="{{ route('admin.doctors.toggle-status', $doctor) }}"
                            onsubmit="return confirm('Change this doctor’s active status?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="btn btn-sm {{ $doctor->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                <i class="bi {{ $doctor->is_active ? 'bi-person-x' : 'bi-person-check' }}"></i>

                                {{ $doctor->is_active ? 'Deactivate' : 'Activate' }}

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="admin-panel-card text-center p-5">
                    <i class="bi bi-people fs-1 text-muted"></i>
                    <h5 class="mt-3">No doctors found</h5>
                    <p class="text-muted">Start by adding your first doctor.</p>
                </div>
            </div>

        @endforelse

    </div>

    <div class="pagination-wrapper mt-4">
        {{ $doctors->links() }}
    </div>

@endsection