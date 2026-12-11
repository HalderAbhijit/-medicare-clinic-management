@extends('layouts.admin')

@section('title', 'User Details')
@section('page-heading', 'User Details')
@section('page-subtitle', 'View registered account information')

@section('content')

    <div class="container-fluid px-0">

        <div class="row g-4">

            <!-- Profile Card -->
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body text-center p-4">

                        <div class="rounded-circle bg-primary-subtle text-primary
                                    d-flex align-items-center justify-content-center
                                    fw-bold mx-auto mb-3" style="width:90px;height:90px;font-size:36px;">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>

                        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>

                        <p class="text-muted mb-3">{{ $user->email }}</p>

                        @if($user->is_admin)
                            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                <i class="bi bi-shield-check me-1"></i>
                                Administrator
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                                <i class="bi bi-person me-1"></i>
                                Normal User
                            </span>
                        @endif

                        <div class="mt-3">
                            @if($user->is_active)
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Active Account
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Inactive Account
                                </span>
                            @endif
                        </div>

                        <hr class="my-4">

                        <div class="d-grid gap-2">

                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit User
                            </a>

                            <a href="{{ route('admin.users.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left me-1"></i>
                                Back to User Directory
                            </a>

                        </div>

                    </div>
                </div>

            </div>


            <!-- Account Information -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-vcard text-primary me-2"></i>
                            Account Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="row g-4">

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    User ID
                                </small>
                                <strong>#{{ $user->id }}</strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    Full Name
                                </small>
                                <strong>{{ $user->name }}</strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    Email Address
                                </small>
                                <strong>{{ $user->email }}</strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    Account Role
                                </small>
                                <strong>
                                    {{ $user->is_admin ? 'Administrator' : 'Normal User' }}
                                </strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    Account Status
                                </small>
                                <strong>
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    Registered On
                                </small>
                                <strong>
                                    {{ $user->created_at?->format('d M Y, h:i A') }}
                                </strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">
                                    Last Updated
                                </small>
                                <strong>
                                    {{ $user->updated_at?->format('d M Y, h:i A') }}
                                </strong>
                            </div>

                        </div>

                    </div>
                </div>


                <!-- Account Security -->
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-shield-lock text-primary me-2"></i>
                            Account Security
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="d-flex align-items-start gap-3">

                            <i class="bi bi-lock-fill fs-3 text-success"></i>

                            <div>
                                <strong>Password Protected</strong>

                                <p class="text-muted small mb-0">
                                    Passwords are securely hashed and are never
                                    displayed in the administration panel.
                                </p>
                            </div>

                        </div>

                        <hr>

                        <div class="d-flex align-items-start gap-3">

                            <i class="bi bi-person-check-fill fs-3 text-primary"></i>

                            <div>
                                <strong>Role-Based Access Control</strong>

                                <p class="text-muted small mb-0">
                                    This account's administrative permissions
                                    depend on its assigned role and active status.
                                </p>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection