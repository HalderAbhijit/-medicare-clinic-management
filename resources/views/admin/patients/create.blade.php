@extends('layouts.admin')

@section('title', 'Register Patient')
@section('page-heading', 'Register Patient')
@section('page-subtitle', 'Create a new patient record')

@section('content')

    <div class="container-fluid px-0">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">New Patient Registration</h5>
                <p class="text-muted small mb-0">
                    Enter the patient's basic information below.
                </p>
            </div>

            <a href="{{ route('admin.patients.index') }}" class="btn btn-light border rounded-3">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Patients
            </a>

        </div>


        {{-- Registration Form --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-3 bg-primary-subtle text-primary
                            d-flex align-items-center justify-content-center" style="width:48px;height:48px;">

                        <i class="bi bi-person-plus fs-4"></i>

                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Patient Information</h5>
                        <small class="text-muted">
                            Fields marked with * are required.
                        </small>
                    </div>

                </div>

            </div>


            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <strong>Please correct the following errors:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <form method="POST" action="{{ route('admin.patients.store') }}">

                    @csrf

                    <div class="row g-4">

                        {{-- Name --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Patient Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter patient's full name" value="{{ old('name') }}" maxlength="150" required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        {{-- Phone --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Mobile Number <span class="text-danger">*</span>
                            </label>

                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                placeholder="Enter 10-digit mobile number" value="{{ old('phone') }}" maxlength="13"
                                required>

                            <small class="text-muted">
                                Indian mobile number with optional +91.
                            </small>

                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        {{-- Email --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                placeholder="patient@example.com" value="{{ old('email') }}">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        {{-- Date of Birth --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Date of Birth
                            </label>

                            <input type="date" name="date_of_birth"
                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                value="{{ old('date_of_birth') }}" max="{{ now()->toDateString() }}">

                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        {{-- Gender --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Gender
                            </label>

                            <select name="gender" class="form-select @error('gender') is-invalid @enderror">

                                <option value="">Select gender</option>

                                <option value="male" @selected(old('gender') === 'male')>
                                    Male
                                </option>

                                <option value="female" @selected(old('gender') === 'female')>
                                    Female
                                </option>

                                <option value="other" @selected(old('gender') === 'other')>
                                    Other
                                </option>

                            </select>

                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        {{-- Address --}}
                        <div class="col-12">

                            <label class="form-label fw-semibold">
                                Address
                            </label>

                            <textarea name="address" rows="3" maxlength="2000"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="Enter patient's residential address">{{ old('address') }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>


                    {{-- Information Note --}}
                    <div class="alert alert-info border-0 rounded-3 mt-4 mb-4">

                        <div class="d-flex gap-2">

                            <i class="bi bi-info-circle fs-5"></i>

                            <div>
                                <strong>Patient ID Generation</strong>

                                <p class="small mb-0 mt-1">
                                    A unique patient identification code will
                                    automatically be generated after registration.
                                </p>
                            </div>

                        </div>

                    </div>


                    {{-- Form Actions --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.patients.index') }}" class="btn btn-light border rounded-3 px-4">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary rounded-3 px-4">

                            <i class="bi bi-person-check me-2"></i>
                            Register Patient

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection