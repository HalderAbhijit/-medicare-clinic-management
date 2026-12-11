@extends('layouts.admin')

@section('title', 'Service Management')
@section('page-heading', 'Service Management')
@section('page-subtitle', 'Manage clinic services and consultation fees')

@section('content')

<div class="dashboard-heading">
    <div>
        <h2>Clinic Services</h2>
        <p>Manage the treatments and consultations offered by your clinic.</p>
    </div>

    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Service
    </a>
</div>

<div class="row g-4">

    @forelse($services as $service)

    <div class="col-xl-4 col-md-6">

        <div class="service-admin-card">

            <div class="service-admin-image">

                @if($service->image)
                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}">
                @else
                <i class="bi {{ $service->icon ?: 'bi-heart-pulse' }}"></i>
                @endif

                <span class="status-badge {{ $service->is_active ? 'confirmed' : 'cancelled' }}">
                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                </span>

            </div>

            <div class="service-admin-info">

                <h5>{{ $service->name }}</h5>

                <p>
                    {{ \Illuminate\Support\Str::limit($service->description ?: 'No description available.', 110) }}
                </p>

                <div class="service-admin-stats">

                    <div>
                        <span>Consultation Fee</span>
                        <strong>{{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format($service->consultation_fee, 2) }}</strong>
                    </div>

                    <div>
                        <span>Duration</span>
                        <strong>{{ $service->duration_minutes }} Minutes</strong>
                    </div>

                </div>

                <div class="service-admin-meta">
                    <span>
                        <i class="bi bi-people"></i>
                        {{ $service->doctors_count }} Doctors
                    </span>

                    <span>
                        <i class="bi bi-calendar-check"></i>
                        {{ $service->appointments_count }} Appointments
                    </span>
                </div>

            </div>

            <div class="service-admin-actions">

                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil"></i> Edit
                </a>

                <form method="POST" action="{{ route('admin.services.toggle-status', $service) }}"
                    onsubmit="return confirm('Change this service status?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="btn btn-sm {{ $service->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                        <i class="bi {{ $service->is_active ? 'bi-toggle-off' : 'bi-toggle-on' }}"></i>

                        {{ $service->is_active ? 'Deactivate' : 'Activate' }}

                    </button>

                </form>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">
        <div class="admin-panel-card text-center p-5">
            <i class="bi bi-heart-pulse fs-1 text-muted"></i>
            <h5 class="mt-3">No services found</h5>
            <p class="text-muted">Add your first clinic service.</p>
        </div>
    </div>

    @endforelse

</div>

<div class="pagination-wrapper mt-4">
    {{ $services->links() }}
</div>

@endsection