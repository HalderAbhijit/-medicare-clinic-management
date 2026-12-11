@extends('layouts.admin')

@section('title', 'Expense Details')
@section('page-heading', 'Expense Details')
@section('page-subtitle', 'View clinic expense information')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="mb-1">Expense Details</h4>
            <p class="text-muted mb-0">
                Reference: {{ $expense->expense_code }}
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> Edit Expense
            </a>
        </div>
    </div>

    {{-- Expense Summary --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Expense Amount</div>
                    <h3 class="text-primary mt-2 mb-0">
                        ₹{{ number_format((float) $expense->amount, 2) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Payment Status</div>

                    <div class="mt-3">
                        @if($expense->status === 'paid')
                            <span class="badge bg-success fs-6">Paid</span>
                        @else
                            <span class="badge bg-warning text-dark fs-6">Pending</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Expense Category</div>
                    <h5 class="mt-3 mb-0">{{ $expense->category }}</h5>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        {{-- Main Details --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Expense Information</h5>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="text-muted small">Expense Code</div>
                            <strong>{{ $expense->expense_code }}</strong>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Expense Title</div>
                            <strong>{{ $expense->title }}</strong>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Expense Date</div>
                            <strong>{{ $expense->expense_date->format('d M Y') }}</strong>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Payment Method</div>
                            <strong>
                                {{ ucwords(str_replace('_', ' ', $expense->payment_method)) }}
                            </strong>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Vendor / Supplier</div>
                            <strong>{{ $expense->vendor_name ?: 'Not provided' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Bill / Transaction Reference</div>
                            <strong>{{ $expense->reference_number ?: 'Not provided' }}</strong>
                        </div>

                    </div>

                    <hr>

                    <div>
                        <div class="text-muted small mb-2">Description / Notes</div>

                        <p class="mb-0">
                            {{ $expense->description ?: 'No additional description provided.' }}
                        </p>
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

                        @php
                            $receiptUrl = asset('storage/' . $expense->receipt_path);
                            $extension = strtolower(pathinfo($expense->receipt_path, PATHINFO_EXTENSION));
                        @endphp

                        @if(in_array($extension, ['jpg', 'jpeg', 'png']))
                            <a href="{{ $receiptUrl }}" target="_blank" rel="noopener">
                                <img src="{{ $receiptUrl }}" alt="Expense Receipt" class="img-fluid rounded border"
                                    style="max-height: 400px;">
                            </a>
                        @elseif($extension === 'pdf')
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-file-earmark-pdf text-danger fs-1"></i>
                                <div>
                                    <strong>PDF Receipt</strong>
                                    <div class="mt-1">
                                        <a href="{{ $receiptUrl }}" target="_blank" rel="noopener"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i> View Receipt
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0">
                                Unsupported receipt preview.
                            </p>
                        @endif

                    @else

                        <div class="text-center py-4">
                            <i class="bi bi-file-earmark-x text-muted fs-1"></i>
                            <p class="text-muted mt-2 mb-0">
                                No receipt has been uploaded for this expense.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

        </div>

        {{-- Audit Information and Actions --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Record Information</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <div class="text-muted small">Recorded By</div>
                        <strong>
                            {{ $expense->creator?->name ?? 'Administrator unavailable' }}
                        </strong>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Created On</div>
                        <strong>{{ $expense->created_at->format('d M Y, h:i A') }}</strong>
                    </div>

                    <div>
                        <div class="text-muted small">Last Updated</div>
                        <strong>{{ $expense->updated_at->format('d M Y, h:i A') }}</strong>
                    </div>

                </div>
            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Expense Actions</h5>
                </div>

                <div class="card-body">

                    <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-pencil me-2"></i> Edit Expense
                    </a>

                    <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}"
                        onsubmit="return confirm('Are you sure you want to delete this expense?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-2"></i> Delete Expense
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

@endsection