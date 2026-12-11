@extends('layouts.admin')

@section('title', 'Enquiry Details')
@section('page-title', 'Enquiry Details')

@section('content')

    <div class="admin-page-header">
        <div>
            <h2>Enquiry Details</h2>
            <p>Review the patient's message and manage this enquiry.</p>
        </div>

        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Enquiries
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        {{-- Patient information --}}
        <div class="col-lg-7">
            <div class="admin-form-card h-100">

                <h5 class="mb-4">Patient Information</h5>

                <div class="mb-3">
                    <small class="text-muted">Patient Name</small>
                    <h6>{{ $enquiry->name }}</h6>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <small class="text-muted">Phone Number</small>
                        <p class="fw-semibold">{{ $enquiry->phone }}</p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Email Address</small>
                        <p class="fw-semibold">{{ $enquiry->email }}</p>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="tel:{{ $enquiry->phone }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-telephone"></i> Call Patient
                        </a>

                        <a href="mailto:{{ $enquiry->email }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-envelope"></i> Send Email
                        </a>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <small class="text-muted">Subject</small>
                    <h6>{{ $enquiry->subject }}</h6>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Message</small>

                    <div class="p-3 rounded mt-2" style="background:#F4F8FA;white-space:pre-wrap;">{{ $enquiry->message }}
                    </div>
                </div>

                <hr>

                <small class="text-muted">Submitted On</small>
                <p class="mb-0 fw-semibold">
                    {{ $enquiry->created_at->format('d M Y, h:i A') }}
                </p>

            </div>
        </div>

        {{-- Enquiry management --}}
        <div class="col-lg-5">
            <div class="admin-form-card">

                <h5 class="mb-4">Manage Enquiry</h5>

                <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Enquiry Status *</label>

                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>

                            <option value="new" @selected(old('status', $enquiry->status) === 'new')>
                                New
                            </option>

                            <option value="in_progress" @selected(old('status', $enquiry->status) === 'in_progress')>
                                In Progress
                            </option>

                            <option value="resolved" @selected(old('status', $enquiry->status) === 'resolved')>
                                Resolved
                            </option>

                            <option value="closed" @selected(old('status', $enquiry->status) === 'closed')>
                                Closed
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Internal Admin Notes</label>

                        <textarea name="admin_notes" rows="6"
                            class="form-control @error('admin_notes') is-invalid @enderror"
                            placeholder="Add private notes about this enquiry...">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>

                        <small class="text-muted">
                            These notes are for administrators and are not shown to patients.
                        </small>

                        @error('admin_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Save Changes
                    </button>

                </form>
                <hr class="my-4">

                <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete this enquiry? This action cannot be undone.');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash"></i> Delete Enquiry
                    </button>
                </form>

            </div>
        </div>

    </div>

@endsection