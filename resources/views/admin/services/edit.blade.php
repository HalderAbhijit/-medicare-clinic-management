@extends('layouts.admin')

@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')
<div class="admin-page-header">
    <div>
        <h2>Edit Service</h2>
        <p>Update service information, pricing and image.</p>
    </div>

    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Services
    </a>
</div>

<div class="admin-form-card">

    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label">Service Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $service->name) }}" required>

                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    Consultation Fee ({{ $clinicSettings['currency_symbol'] ?? '₹' }}) *
                </label>
                <input type="number" name="consultation_fee"
                    class="form-control @error('consultation_fee') is-invalid @enderror"
                    value="{{ old('consultation_fee', $service->consultation_fee) }}" min="0" max="999999" step="0.01"
                    required>

                @error('consultation_fee')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Duration (Minutes) *</label>
                <input type="number" name="duration_minutes"
                    class="form-control @error('duration_minutes') is-invalid @enderror"
                    value="{{ old('duration_minutes', $service->duration_minutes) }}" min="5" max="480" required>

                @error('duration_minutes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Bootstrap Icon Class</label>
                <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror"
                    value="{{ old('icon', $service->icon ?? 'bi-heart-pulse') }}" placeholder="bi-heart-pulse">

                <small class="text-muted">
                    Example: bi-heart-pulse, bi-activity, bi-bandaid
                </small>

                @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Service Description</label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                    placeholder="Describe this healthcare service...">{{ old('description', $service->description) }}</textarea>

                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Service Image</label>

                @if($service->image)
                <div class="mb-3">
                    <p class="text-muted small mb-2">Current image</p>
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}"
                        style="width:220px;height:140px;object-fit:cover;border-radius:12px;">
                </div>
                @endif

                <input type="file" name="image" id="serviceImage"
                    class="form-control @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Upload a new image to replace the current one. JPG, PNG or WEBP, maximum 2 MB.
                </small>

                @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="mt-3">
                    <img id="serviceImagePreview" src="" alt="New image preview"
                        style="display:none;max-width:220px;max-height:160px;object-fit:cover;border-radius:12px;">
                </div>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.services.index') }}" class="btn btn-light">Cancel</a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Update Service
            </button>
        </div>

    </form>
</div>
@endsection