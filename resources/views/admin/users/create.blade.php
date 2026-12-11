@extends('layouts.admin')

@section('title', 'Create User')
@section('page-heading', 'Create New User')
@section('page-subtitle', 'Register a new website account')

@section('content')

    <div class="container-fluid px-0">

        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-10">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-primary-subtle text-primary
                                            d-flex align-items-center justify-content-center"
                                style="width:48px;height:48px;">
                                <i class="bi bi-person-plus fs-4"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">User Information</h5>
                                <p class="text-muted small mb-0">
                                    Enter the details to create a new account.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('admin.users.store') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="Enter full name" required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>

                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="example@email.com" required>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Password <span class="text-danger">*</span>
                                    </label>

                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimum 8 characters" required autocomplete="new-password">

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Confirm Password <span class="text-danger">*</span>
                                    </label>

                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Re-enter password" required autocomplete="new-password">
                                </div>

                            </div>

                            <!-- Role -->
                            <div class="mt-4 mb-4">
                                <label class="form-label fw-semibold">
                                    Account Role <span class="text-danger">*</span>
                                </label>

                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="">Select account role</option>

                                    <option value="user" @selected(old('role') === 'user')>
                                        Normal User
                                    </option>

                                    <option value="admin" @selected(old('role') === 'admin')>
                                        Administrator
                                    </option>
                                </select>

                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted d-block mt-2">
                                    Administrators can access the MediCare admin panel.
                                    Normal users cannot access administrative features.
                                </small>
                            </div>

                            <!-- Account Status -->
                            <div class="p-3 rounded-3 bg-light mb-4">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <strong>Account Status: Active</strong>
                                </div>

                                <small class="text-muted">
                                    New accounts are activated automatically.
                                </small>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex flex-wrap gap-2 justify-content-end">

                                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-person-plus me-1"></i>
                                    Create User
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection