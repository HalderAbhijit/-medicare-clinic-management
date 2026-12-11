@extends('layouts.admin')

@section('title', 'Edit FAQ')
@section('page-title', 'Edit FAQ')

@section('content')

    <div class="admin-page-header">
        <div>
            <h2>Edit FAQ</h2>
            <p>Update the question, answer and display order.</p>
        </div>

        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to FAQs
        </a>
    </div>

    <div class="admin-form-card">

        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Question *</label>

                <input type="text" name="question" class="form-control @error('question') is-invalid @enderror"
                    value="{{ old('question', $faq->question) }}" maxlength="500" required>

                @error('question')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Answer *</label>

                <textarea name="answer" rows="7" class="form-control @error('answer') is-invalid @enderror"
                    maxlength="10000" required>{{ old('answer', $faq->answer) }}</textarea>

                @error('answer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Display Order *</label>

                <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                    value="{{ old('sort_order', $faq->sort_order) }}" min="0" max="9999" required>

                <small class="text-muted">
                    Smaller numbers appear first on the public website.
                </small>

                @error('sort_order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-light border">
                Current publication status:

                @if($faq->is_active)
                    <span class="faq-status active">Published</span>
                @else
                    <span class="faq-status inactive">Unpublished</span>
                @endif

                <p class="small text-muted mb-0 mt-2">
                    Use the Publish/Unpublish control on the FAQ listing page
                    to change visibility.
                </p>
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-light">Cancel</a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update FAQ
                </button>
            </div>

        </form>

    </div>

@endsection