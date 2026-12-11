@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')
@section('page-subtitle', 'Update account information and permissions')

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
                                <i class="bi bi-person-gear fs-4"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">Edit User Information</h5>
                                <p class="text-muted small mb-0">
                                    Update the details for {{ $user->name }}.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('admin.users.update', $user) }}">

                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Full Name *
                                </label>

                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Email Address *
                                </label>

                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        New Password
                                    </label>

                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Leave blank to keep current password" autocomplete="new-password">

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Confirm New Password
                                    </label>

                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Re-enter new password" autocomplete="new-password">
                                </div>

                            </div>

                            <small class="text-muted d-block mt-2">
                                Password changes are optional. Leave both password
                                fields blank to retain the existing password.
                            </small>

                            <!-- Role -->
                            <div class="mt-4 mb-4">
                                <label class="form-label fw-semibold">
                                    Account Role *
                                </label>

                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>

                                    <option value="user" @selected(old('role', $user->is_admin ? 'admin' : 'user') === 'user')>
                                        Normal User
                                    </option>

                                    <option value="admin" @selected(old('role', $user->is_admin ? 'admin' : 'user') === 'admin')>
                                        Administrator
                                    </option>

                                </select>

                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted d-block mt-2">
                                    Administrators can access the admin panel.
                                    Normal users cannot.
                                </small>
                            </div>

                            <!-- Status -->
                            <div class="p-3 rounded-3 bg-light mb-4">
                                <div class="d-flex align-items-center gap-2">
                                    @if($user->is_active)
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <strong>Account Active</strong>
                                    @else
                                        <i class="bi bi-x-circle-fill text-danger"></i>
                                        <strong>Account Inactive</strong>
                                    @endif
                                </div>

                                <small class="text-muted">
                                    Account activation is managed separately.
                                </small>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i>
                                    Save Changes
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection