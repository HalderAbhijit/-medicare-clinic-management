@extends('layouts.admin')

@section('title', 'Patient Directory')
@section('page-heading', 'Patient Directory')
@section('page-subtitle', 'Manage registered patients and their records')

@section('content')

    <div class="container-fluid px-0">

        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Total Patients</p>
                                <h3 class="fw-bold mb-0">{{ $totalPatients }}</h3>
                            </div>
                            <div class="fs-2 text-primary">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Active Patients</p>
                                <h3 class="fw-bold text-success mb-0">{{ $activePatients }}</h3>
                            </div>
                            <div class="fs-2 text-success">
                                <i class="bi bi-person-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Inactive Patients</p>
                                <h3 class="fw-bold text-danger mb-0">{{ $inactivePatients }}</h3>
                            </div>
                            <div class="fs-2 text-danger">
                                <i class="bi bi-person-x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        {{-- Patient Directory --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>
                        <h5 class="fw-bold mb-1">Registered Patients</h5>
                        <p class="text-muted small mb-0">
                            Search and manage patient information.
                        </p>
                    </div>

                    <a href="{{ route('admin.patients.create') }}" class="btn btn-primary rounded-3 px-3">
                        <i class="bi bi-person-plus me-2"></i>
                        Register Patient
                    </a>

                </div>

            </div>


            {{-- Search and Filters --}}
            <div class="px-4 pb-3">

                <form method="GET" action="{{ route('admin.patients.index') }}">

                    <div class="row g-2">

                        <div class="col-lg-7">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-search"></i>
                                </span>

                                <input type="text" name="search" class="form-control border-start-0 bg-light"
                                    placeholder="Search by name, patient ID, phone or email..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <select name="status" class="form-select bg-light">
                                <option value="">All Patients</option>
                                <option value="active" @selected(request('status') === 'active')>
                                    Active
                                </option>
                                <option value="inactive" @selected(request('status') === 'inactive')>
                                    Inactive
                                </option>
                            </select>
                        </div>

                        <div class="col-lg-2 d-flex gap-2">
                            <button type="submit" class="btn btn-dark flex-grow-1">
                                Search
                            </button>

                            <a href="{{ route('admin.patients.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>

                    </div>

                </form>

            </div>


            {{-- Patient Table --}}
            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Patient</th>
                            <th>Contact Information</th>
                            <th>Appointments</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($patients as $patient)

                            <tr>

                                <td class="ps-4">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="rounded-circle bg-primary-subtle text-primary
                                                                d-flex align-items-center justify-content-center fw-bold"
                                            style="width:42px;height:42px;flex-shrink:0;">

                                            {{ strtoupper(substr($patient->name, 0, 1)) }}

                                        </div>

                                        <div>
                                            <div class="fw-semibold">
                                                {{ $patient->name }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $patient->patient_code }}
                                            </small>
                                        </div>

                                    </div>

                                </td>


                                <td>
                                    <div>{{ $patient->phone }}</div>

                                    <small class="text-muted">
                                        {{ $patient->email ?? 'No email provided' }}
                                    </small>
                                </td>


                                <td>
                                    <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2">
                                        {{ $patient->appointments_count }}
                                        {{ Str::plural('Appointment', $patient->appointments_count) }}
                                    </span>
                                </td>


                                <td>
                                    @if($patient->is_active)
                                        <span class="badge bg-success-subtle text-success rounded-pill">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger rounded-pill">
                                            Inactive
                                        </span>
                                    @endif
                                </td>


                                <td class="text-end pe-4">

                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="{{ route('admin.patients.show', $patient) }}"
                                            class="btn btn-sm btn-light border" title="View Profile">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.patients.edit', $patient) }}"
                                            class="btn btn-sm btn-light border" title="Edit Patient">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.patients.toggle-status', $patient) }}"
                                            onsubmit="return confirm('Are you sure you want to change this patient status?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-sm btn-light border"
                                                title="{{ $patient->is_active ? 'Deactivate' : 'Activate' }}">

                                                <i class="bi {{ $patient->is_active ? 'bi-person-x' : 'bi-person-check' }}"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <i class="bi bi-people text-muted fs-1"></i>

                                    <h6 class="mt-3 fw-semibold">
                                        No patients found
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Try another search or register a new patient.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            @if($patients->hasPages())
                <div class="card-footer bg-white border-0 p-4">
                    {{ $patients->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection