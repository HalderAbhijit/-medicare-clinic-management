@extends('layouts.admin')

@section('title', 'Payment Receipt ' . $payment->receipt_number)
@section('page-heading', 'Payment Receipt')
@section('page-subtitle', 'View and print payment receipt')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.billing.show', $payment->invoice) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Invoice
    </a>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-primary">
            <i class="bi bi-printer me-1"></i> Print Receipt
        </button>

        <a href="{{ route('admin.payments.receipt.pdf', $payment) }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
        </a>
    </div>
</div>

<div class="admin-card p-4 p-md-5" id="payment-receipt">

    <div class="text-center mb-5">

        <div class="admin-brand-icon mx-auto mb-3">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>

        <h2 class="fw-bold mb-1">
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
        </h2>

        <p class="text-muted mb-1">
            {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}
        </p>

        <p class="text-muted small mb-0">
            {{ $clinicSettings['address'] ?? '' }}
        </p>

        <p class="text-muted small mb-0">
            Phone: {{ $clinicSettings['phone'] ?? '' }}
            | Email: {{ $clinicSettings['email'] ?? '' }}
        </p>

    </div>

    <div class="text-center mb-5">
        <h3 class="fw-bold text-primary">PAYMENT RECEIPT</h3>
        <span class="badge bg-success">PAYMENT COMPLETED</span>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Receipt Information
            </h6>

            <p class="mb-2">
                <strong>Receipt Number:</strong><br>
                {{ $payment->receipt_number }}
            </p>

            <p class="mb-2">
                <strong>Payment Reference:</strong><br>
                {{ $payment->payment_reference }}
            </p>

            <p class="mb-0">
                <strong>Payment Date:</strong><br>
                {{ $payment->payment_date->format('d M Y') }}
            </p>
        </div>

        <div class="col-md-6">
            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Patient Information
            </h6>

            <p class="mb-2">
                <strong>Name:</strong><br>
                {{ $payment->invoice->patient_name }}
            </p>

            <p class="mb-2">
                <strong>Phone:</strong><br>
                {{ $payment->invoice->patient_phone }}
            </p>

            <p class="mb-0">
                <strong>Invoice Number:</strong><br>
                {{ $payment->invoice->invoice_number }}
            </p>
        </div>

    </div>

    <hr>

    <h6 class="text-uppercase text-muted fw-bold mb-3">
        Payment Details
    </h6>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th>Description</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>
                        Payment received against invoice
                        {{ $payment->invoice->invoice_number }}
                    </td>

                    <td class="text-end">
                        {{ $payment->invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
                    </td>
                </tr>
            </tbody>

            <tfoot>
                <tr>
                    <th class="text-end">Total Received</th>
                    <th class="text-end text-primary">
                        {{ $payment->invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
                    </th>
                </tr>
            </tfoot>

        </table>
    </div>

    <div class="row g-4 mt-3">

        <div class="col-md-6">
            <p class="mb-2">
                <strong>Payment Method:</strong>
                {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
            </p>

            @if($payment->transaction_id)
            <p class="mb-2">
                <strong>Transaction ID:</strong>
                {{ $payment->transaction_id }}
            </p>
            @endif

            @if($payment->notes)
            <p class="mb-2">
                <strong>Notes:</strong>
                {{ $payment->notes }}
            </p>
            @endif
        </div>

        <div class="col-md-6 text-md-end">
            <h4 class="fw-bold text-success">
                {{ $payment->invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
            </h4>
            <span class="text-muted small">Amount received</span>
        </div>

    </div>

    <div class="text-center mt-5 pt-4 border-top">

        <h6 class="fw-bold">Thank you for your payment!</h6>

        <p class="text-muted small mb-1">
            This receipt confirms the payment received against the above invoice.
        </p>

        <small class="text-muted">
            Generated electronically by
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}.
        </small>

    </div>

</div>

@endsection