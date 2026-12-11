@extends('layouts.admin')

@section('title', 'Edit Expense')
@section('page-heading', 'Edit Expense')
@section('page-subtitle', 'Update clinic expense information')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="mb-1">Edit Expense</h4>
        <p class="text-muted mb-0">
            Reference: {{ $expense->expense_code }}
        </p>
    </div>

    <a href="{{ route('admin.expenses.show', $expense) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i> Back to Details
    </a>
</div>

<form action="{{ route('admin.expenses.update', $expense) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- Expense Information --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Expense Information</h5>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">
                                Expense Category <span class="text-danger">*</span>
                            </label>

                            <select name="category" class="form-select @error('category') is-invalid @enderror"
                                required>

                                <option value="">Select Category</option>

                                @foreach($categories as $category)
                                <option value="{{ $category }}" @selected(old('category', $expense->category) ===
                                    $category)>
                                    {{ $category }}
                                </option>
                                @endforeach

                            </select>

                            @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Expense Title <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $expense->title) }}" maxlength="200" required>

                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Amount (₹) <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">₹</span>

                                <input type="number" name="amount"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount', $expense->amount) }}" min="0.01" max="9999999999.99"
                                    step="0.01" required>

                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Expense Date <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="expense_date"
                                class="form-control @error('expense_date') is-invalid @enderror"
                                value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                                max="{{ now()->format('Y-m-d') }}" required>

                            @error('expense_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Payment Method <span class="text-danger">*</span>
                            </label>

                            <select name="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror" required>

                                @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" @selected(old('payment_method', $expense->payment_method)
                                    === $method)>
                                    {{ ucwords(str_replace('_', ' ', $method)) }}
                                </option>
                                @endforeach

                            </select>

                            @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Payment Status <span class="text-danger">*</span>
                            </label>

                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>

                                @foreach($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $expense->status) === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                                @endforeach

                            </select>

                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>
            </div>

            {{-- Vendor Details --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Vendor & Transaction Details</h5>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Vendor / Supplier Name</label>

                            <input type="text" name="vendor_name"
                                class="form-control @error('vendor_name') is-invalid @enderror"
                                value="{{ old('vendor_name', $expense->vendor_name) }}" maxlength="150">

                            @error('vendor_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Bill / Transaction Reference</label>

                            <input type="text" name="reference_number"
                                class="form-control @error('reference_number') is-invalid @enderror"
                                value="{{ old('reference_number', $expense->reference_number) }}" maxlength="100">

                            @error('reference_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description / Notes</label>

                            <textarea name="description" rows="4" maxlength="5000"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description', $expense->description) }}</textarea>

                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>
            </div>

            {{-- Receipt --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Receipt / Supporting Document</h5>
                </div>

                <div class="card-body">

                    @if($expense->receipt_path)
                    <div class="alert alert-light border mb-3">
                        <i class="bi bi-paperclip me-2"></i>
                        An existing receipt is attached.

                        <a href="{{ asset('storage/' . $expense->receipt_path) }}" target="_blank" rel="noopener"
                            class="ms-2">
                            View Current Receipt
                        </a>
                    </div>
                    @endif

                    <label class="form-label">Replace Receipt (Optional)</label>

                    <input type="file" name="receipt" class="form-control @error('receipt') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.pdf">

                    @error('receipt')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Accepted formats: JPG, JPEG, PNG and PDF.
                        Maximum file size: 5 MB.
                        Leave empty to retain the existing receipt.
                    </small>

                </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex justify-content-end gap-2 mb-4">

                <a href="{{ route('admin.expenses.show', $expense) }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>
                    Update Expense
                </button>

            </div>

        </div>

        {{-- Information Sidebar --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <i class="bi bi-info-circle text-primary fs-3"></i>

                    <h6 class="mt-2">Editing Expense</h6>

                    <p class="text-muted small mb-0">
                        Update the expense information carefully.
                        Your expense reference number will remain unchanged.
                        If you do not upload a replacement receipt,
                        the existing receipt will be retained.
                    </p>

                </div>
            </div>

        </div>

    </div>

</form>

@endsection