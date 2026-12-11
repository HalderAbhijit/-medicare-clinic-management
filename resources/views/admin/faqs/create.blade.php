@extends('layouts.admin')

@section('title', 'Add New FAQ')
@section('page-title', 'Add New FAQ')

@section('content')

    <div class="admin-page-header">
        <div>
            <h2>Add New FAQ</h2>
            <p>Create a frequently asked question for your website.</p>
        </div>

        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to FAQs
        </a>
    </div>

    <div class="admin-form-card">

        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label">Question *</label>

                <input type="text" name="question" class="form-control @error('question') is-invalid @enderror"
                    value="{{ old('question') }}" placeholder="e.g. How can I book an appointment?" maxlength="500"
                    required>

                @error('question')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Answer *</label>

                <textarea name="answer" rows="7" class="form-control @error('answer') is-invalid @enderror"
                    placeholder="Write a clear answer for patients..." maxlength="10000"
                    required>{{ old('answer') }}</textarea>

                @error('answer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Display Order *</label>

                <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                    value="{{ old('sort_order', 9) }}" min="0" max="9999" required>

                <small class="text-muted">
                    Smaller numbers appear first on the public website.
                </small>

                @error('sort_order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Newly created FAQs will be published automatically.
                You can unpublish them later.
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-light">Cancel</a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create FAQ
                </button>
            </div>

        </form>

    </div>

@endsection