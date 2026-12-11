@extends('layouts.admin')

@section('title', 'Edit Doctor')
@section('page-heading', 'Edit Doctor Profile')
@section('page-subtitle', 'Update doctor information and services')

@section('content')

<div class="dashboard-heading">
    <div>
        <h2>Edit Doctor Profile</h2>
        <p>Update {{ $doctor->name }}'s professional information.</p>
    </div>

    <a href="{{ route('admin.doctors.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Back to Doctors
    </a>
</div>

<form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-lg-8">

            <!-- Personal Information -->
            <div class="admin-panel-card mb-4">

                <div class="panel-heading">
                    <div>
                        <h5>Personal Information</h5>
                        <p>Doctor's basic contact details</p>
                    </div>
                </div>

                <div class="doctor-form-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Doctor Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $doctor->name) }}"
                                required>
                            @error('name')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $doctor->email) }}">
                            @error('email')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $doctor->phone) }}">
                            @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>


            <!-- Professional Information -->
            <div class="admin-panel-card mb-4">

                <div class="panel-heading">
                    <div>
                        <h5>Professional Information</h5>
                        <p>Qualifications and medical experience</p>
                    </div>
                </div>

                <div class="doctor-form-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Specialization *</label>
                            <input type="text" name="specialization" class="form-control"
                                value="{{ old('specialization', $doctor->specialization) }}" required>
                            @error('specialization')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Qualification</label>
                            <input type="text" name="qualification" class="form-control"
                                value="{{ old('qualification', $doctor->qualification) }}">
                            @error('qualification')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Experience (Years) *</label>
                            <input type="number" name="experience_years" class="form-control" min="0" max="70"
                                value="{{ old('experience_years', $doctor->experience_years) }}" required>
                            @error('experience_years')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Professional Biography</label>
                            <textarea name="bio" class="form-control" rows="5"
                                placeholder="Write a professional introduction...">{{ old('bio', $doctor->bio) }}</textarea>
                            @error('bio')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>


            <!-- Service Assignment -->
            <div class="admin-panel-card mb-4">

                <div class="panel-heading">
                    <div>
                        <h5>Assigned Services</h5>
                        <p>Update the services provided by this doctor</p>
                    </div>
                </div>

                <div class="doctor-form-body">

                    <div class="row g-3">

                        @php
                        $selectedServices = old(
                        'services',
                        $doctor->services->pluck('id')->toArray()
                        );
                        @endphp

                        @foreach($services as $service)

                        <div class="col-md-6">

                            <label class="service-checkbox-card">

                                <input type="checkbox" name="services[]" value="{{ $service->id }}"
                                    @checked(in_array($service->id, $selectedServices))>

                                <span>
                                    <strong>{{ $service->name }}</strong>
                                    <small>
                                        {{ $clinicSettings['currency_symbol'] ?? '₹' }}{{ number_format($service->consultation_fee, 2) }}
                                    </small>
                                </span>

                            </label>

                        </div>

                        @endforeach

                    </div>

                    @error('services')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                    @error('services.*')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>
            </div>


            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle"></i> Update Doctor
            </button>

            <a href="{{ route('admin.doctors.index') }}" class="btn btn-light px-4">
                Cancel
            </a>

        </div>


        <!-- Profile Photograph -->
        <div class="col-lg-4">

            <div class="admin-panel-card">

                <div class="panel-heading">
                    <div>
                        <h5>Profile Photograph</h5>
                        <p>Current doctor photograph</p>
                    </div>
                </div>

                <div class="doctor-form-body text-center">

                    <div class="doctor-photo-preview" id="doctorPhotoPreview">

                        @if($doctor->photo)
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}">
                        @else
                        <i class="bi bi-person-fill"></i>
                        @endif

                    </div>

                    <label class="form-label d-block mt-3">
                        Replace Photograph
                    </label>

                    <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp"
                        id="doctorPhoto">

                    <small class="text-muted d-block mt-2">
                        Leave empty to keep the current photograph.
                        JPG, PNG or WEBP. Maximum 2 MB.
                    </small>

                    @error('photo')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

            </div>

        </div>

    </div>

</form>

@endsection