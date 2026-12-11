@extends('layouts.admin')

@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page-heading', 'Invoice Details')
@section('page-subtitle', 'View invoice information and financial breakdown')

@section('content')

{{-- Page Actions --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Billing
        </a>
    </div>

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>
            Print Invoice
        </button>
        <a href="{{ route('admin.billing.pdf', $invoice) }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Download PDF
        </a>
    </div>

</div>


{{-- Invoice Document --}}
<div class="admin-card p-4 p-md-5" id="invoice-document">

    {{-- Clinic Header --}}
    <div class="row align-items-start mb-5">

        <div class="col-md-7">

            <div class="d-flex align-items-center gap-3 mb-3">

                <div class="admin-brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>

                <div>
                    <h3 class="mb-0 fw-bold">
                        {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
                    </h3>

                    <span class="text-muted">
                        {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}
                    </span>
                </div>

            </div>

            <p class="text-muted mb-1">
                {{ $clinicSettings['address'] ?? '' }}
            </p>

            <p class="text-muted mb-1">
                Phone: {{ $clinicSettings['phone'] ?? '' }}
            </p>

            <p class="text-muted mb-0">
                Email: {{ $clinicSettings['email'] ?? '' }}
            </p>

        </div>

        <div class="col-md-5 text-md-end mt-4 mt-md-0">

            <h2 class="fw-bold text-primary">INVOICE</h2>

            <h5 class="fw-semibold">
                {{ $invoice->invoice_number }}
            </h5>

            <p class="text-muted mb-1">
                Invoice Date:
                {{ $invoice->invoice_date->format('d M Y') }}
            </p>

            <p class="text-muted mb-0">
                Appointment Reference:
                {{ $invoice->appointment->booking_reference ?? 'N/A' }}
            </p>

        </div>

    </div>


    <hr>


    {{-- Patient and Appointment Information --}}
    <div class="row g-4 my-4">

        <div class="col-md-6">

            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Bill To
            </h6>

            <h5 class="fw-bold mb-2">
                {{ $invoice->patient_name }}
            </h5>

            <p class="mb-1">
                Phone: {{ $invoice->patient_phone }}
            </p>

            <p class="mb-1">
                Email: {{ $invoice->patient_email ?? 'N/A' }}
            </p>

            <p class="mb-0">
                Address: {{ $invoice->patient_address ?? 'N/A' }}
            </p>

            <p class="text-muted small mt-2">
                Patient Code:
                {{ $invoice->patient->patient_code ?? 'N/A' }}
            </p>

        </div>


        <div class="col-md-6">

            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Appointment Details
            </h6>

            <p class="mb-1">
                <strong>Doctor:</strong>
                {{ $invoice->appointment?->doctor?->name ?? 'N/A' }}
            </p>

            <p class="mb-1">
                <strong>Appointment Date:</strong>

                @if($invoice->appointment?->appointment_date)
                {{ $invoice->appointment->appointment_date->format('d M Y') }}
                @else
                N/A
                @endif
            </p>

            <p class="mb-1">
                <strong>Appointment Time:</strong>

                {{ $invoice->appointment?->appointment_time
        ? \Carbon\Carbon::parse($invoice->appointment->appointment_time)->format('h:i A')
        : 'N/A' }}
            </p>

            <p class="mb-0">
                <strong>Booking Reference:</strong>
                {{ $invoice->appointment?->booking_reference ?? 'N/A' }}
            </p>

        </div>

    </div>


    <hr>


    {{-- Invoice Items --}}
    <h6 class="text-uppercase text-muted fw-bold mb-3">
        Invoice Items
    </h6>

    <div class="table-responsive">

        <table class="table table-bordered align-middle">

            <thead class="table-light">
                <tr>
                    <th>Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Discount</th>
                    <th class="text-end">Taxable Amount</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>

            <tbody>

                @foreach($invoice->items as $item)

                <tr>

                    <td>
                        <strong>{{ $item->description }}</strong>

                        @if((float) $item->gst_rate > 0)
                        <small class="d-block text-muted">
                            GST: {{ number_format((float) $item->gst_rate, 2) }}%
                        </small>
                        @endif
                    </td>

                    <td class="text-center">
                        {{ number_format((float) $item->quantity, 2) }}
                    </td>

                    <td class="text-end">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->unit_price, 2) }}
                    </td>

                    <td class="text-end">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->discount_amount, 2) }}
                    </td>

                    <td class="text-end">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->taxable_amount, 2) }}
                    </td>

                    <td class="text-end fw-semibold">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->total_amount, 2) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>


    {{-- Financial Summary --}}
    <div class="row justify-content-end mt-4">

        <div class="col-md-6 col-lg-5">

            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->subtotal, 2) }}
                </strong>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Discount</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->discount_amount, 2) }}
                </strong>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Taxable Amount</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->taxable_amount, 2) }}
                </strong>
            </div>

            @if($invoice->tax_mode === 'gst')

            <hr>

            <p class="fw-semibold mb-2">
                GST ({{ number_format((float) $invoice->gst_rate, 2) }}%)
            </p>

            @if((float) $invoice->cgst_amount > 0)
            <div class="d-flex justify-content-between mb-2">
                <span>CGST</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->cgst_amount, 2) }}
                </strong>
            </div>
            @endif

            @if((float) $invoice->sgst_amount > 0)
            <div class="d-flex justify-content-between mb-2">
                <span>SGST</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->sgst_amount, 2) }}
                </strong>
            </div>
            @endif

            @if((float) $invoice->igst_amount > 0)
            <div class="d-flex justify-content-between mb-2">
                <span>IGST</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->igst_amount, 2) }}
                </strong>
            </div>
            @endif

            <div class="d-flex justify-content-between mb-2">
                <span>Total GST</span>
                <strong>
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->tax_amount, 2) }}
                </strong>
            </div>

            @endif

            <hr>

            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Grand Total</h5>

                <h4 class="fw-bold text-primary mb-0">
                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->total_amount, 2) }}
                </h4>
            </div>

        </div>

    </div>


    <hr class="my-4">


    {{-- Payment Information --}}
    <div class="row g-4">

        <div class="col-md-6">

            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Payment Information
            </h6>

            <p class="mb-2">
                <strong>Invoice Status:</strong>

                @if($invoice->status === 'issued')
                <span class="badge bg-success">Issued</span>
                @else
                <span class="badge bg-secondary">{{ ucfirst($invoice->status) }}</span>
                @endif
            </p>

            <p class="mb-2">
                <strong>Payment Status:</strong>

                @if($invoice->payment_status === 'paid')
                <span class="badge bg-success">Paid</span>
                @elseif($invoice->payment_status === 'partially_paid')
                <span class="badge bg-warning text-dark">Partially Paid</span>
                @else
                <span class="badge bg-danger">Unpaid</span>
                @endif
            </p>

            <p class="mb-0">
                <strong>Recorded Payments:</strong>
                {{ $invoice->payments->where('status', 'completed')->count() }}
            </p>

            {{-- Invoice Cancellation Audit --}}
            @if($invoice->status === 'cancelled')

            <div class="alert alert-danger mt-3 mb-0">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    Invoice Cancellation Record
                </h6>

                <p class="mb-2">
                    <strong>Status:</strong>
                    <span class="badge bg-danger">Cancelled</span>
                </p>

                <p class="mb-2">
                    <strong>Reason:</strong><br>
                    {{ $invoice->cancellation_reason ?? 'Not provided' }}
                </p>

                <p class="mb-2">
                    <strong>Cancelled On:</strong><br>
                    {{ $invoice->cancelled_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </p>

                <p class="mb-0">
                    <strong>Cancelled By:</strong><br>
                    {{ $invoice->cancelledBy?->name ?? 'Administrator account unavailable' }}
                </p>

            </div>

            @endif


        </div>

        <div class="col-md-6">


            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Payment History
            </h6>

            @forelse($invoice->payments as $payment)

            <div class="border rounded p-3 mb-3">

                {{-- Payment Header --}}
                <div class="d-flex justify-content-between align-items-center">

                    <strong>
                        {{ $invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
                    </strong>

                    @if($payment->status === 'completed')
                    <span class="badge bg-success">Completed</span>
                    @else
                    <span class="badge bg-secondary">Reversed</span>
                    @endif

                </div>

                {{-- Payment Details --}}
                <small class="text-muted d-block mt-2">
                    {{ $payment->payment_reference }}
                    · {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                </small>

                <small class="text-muted d-block">
                    {{ $payment->payment_date->format('d M Y') }}
                </small>

                @if($payment->transaction_id)
                <small class="text-muted d-block">
                    Transaction ID: {{ $payment->transaction_id }}
                </small>
                @endif

                {{-- Payment Receipt Actions --}}
                @if($payment->status === 'completed' && $payment->receipt_number)

                <div class="d-flex flex-wrap gap-2 mt-3">

                    <a href="{{ route('admin.payments.receipt', ['payment' => $payment->id]) }}"
                        class="btn btn-sm btn-outline-primary" target="_blank">
                        <i class="bi bi-eye me-1"></i>
                        View Receipt
                    </a>

                    <a href="{{ route('admin.payments.receipt.pdf', ['payment' => $payment->id]) }}"
                        class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Download Receipt
                    </a>

                </div>

                @endif


                {{-- Reversal Information --}}
                @if($payment->status === 'reversed')

                <div class="alert alert-warning mt-3 mb-0">

                    <strong>Reversal Information</strong>

                    <p class="mb-1 mt-2">
                        <strong>Reason:</strong>
                        {{ $payment->reversal_reason ?? 'Not provided' }}
                    </p>

                    <small class="text-muted">
                        Reversed on:
                        {{ $payment->reversed_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </small>

                    @if($payment->reversedBy)
                    <small class="d-block text-muted">
                        Reversed by: {{ $payment->reversedBy->name }}
                    </small>
                    @endif

                </div>

                @endif

                {{-- Reverse Payment Form --}}
                @if($payment->status === 'completed' && $invoice->status === 'issued')

                <hr>

                <form method="POST" action="{{ route('admin.billing.payments.reverse', [$invoice, $payment]) }}"
                    onsubmit="return confirm('Are you sure you want to reverse this payment?');">

                    @csrf

                    <div class="mb-2">

                        <label for="reversal_reason_{{ $payment->id }}" class="form-label fw-semibold">
                            Reversal Reason *
                        </label>

                        <textarea name="reversal_reason" id="reversal_reason_{{ $payment->id }}" class="form-control"
                            rows="2" minlength="5" maxlength="2000"
                            placeholder="Explain why this payment is being reversed..."
                            required>{{ old('reversal_reason') }}</textarea>

                    </div>

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reverse Payment
                    </button>

                </form>

                @endif

            </div>

            @empty

            <p class="text-muted">
                No payments have been recorded yet.
            </p>

            @endforelse


        </div>

    </div>

    {{-- Invoice Cancellation --}}
    @if($invoice->status === 'issued')

    @php
    $hasCompletedPayments = $invoice->payments
    ->where('status', 'completed')
    ->isNotEmpty();
    @endphp

    <hr class="my-4">

    <div class="row">
        <div class="col-lg-8">

            <h6 class="text-uppercase text-danger fw-bold mb-3">
                Invoice Cancellation
            </h6>

            @if($hasCompletedPayments)

            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Cancellation is currently unavailable.</strong>
                <p class="mb-0 mt-2">
                    This invoice has completed payments.
                    Reverse all completed payments before cancelling this invoice.
                </p>
            </div>

            @else

            <div class="alert alert-warning">
                <strong>Important:</strong>
                Cancelling an invoice is a permanent financial record action.
                Please verify the invoice before proceeding.
            </div>

            <form method="POST" action="{{ route('admin.billing.cancel', $invoice) }}"
                onsubmit="return confirm('Are you sure you want to cancel this invoice? This action cannot be undone.');">

                @csrf

                <div class="mb-3">
                    <label for="cancellation_reason" class="form-label fw-semibold">
                        Cancellation Reason *
                    </label>

                    <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" rows="3"
                        minlength="5" maxlength="2000" placeholder="Explain why this invoice is being cancelled..."
                        required>{{ old('cancellation_reason') }}</textarea>

                    @error('cancellation_reason')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-x-circle me-1"></i>
                    Cancel Invoice
                </button>

            </form>

            @endif

        </div>
    </div>

    @endif


    {{-- Record Payment --}}
    @if($invoice->status === 'issued' && $invoice->payment_status !== 'paid')

    @php
    $paidAmount = (float) $invoice->payments
    ->where('status', 'completed')
    ->sum('amount');

    $remainingAmount = max(
    0,
    round((float) $invoice->total_amount - $paidAmount, 2)
    );
    @endphp

    <hr class="my-4">

    <div class="row">
        <div class="col-lg-8">

            <h6 class="text-uppercase text-muted fw-bold mb-3">
                Record New Payment
            </h6>

            <div class="alert alert-info">
                <div class="d-flex justify-content-between">
                    <span>Total Invoice Amount</span>
                    <strong>
                        {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->total_amount, 2) }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Already Paid</span>
                    <strong>
                        {{ $invoice->currency_symbol }}{{ number_format($paidAmount, 2) }}
                    </strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Remaining Balance</strong>
                    <strong>
                        {{ $invoice->currency_symbol }}{{ number_format($remainingAmount, 2) }}
                    </strong>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.billing.payments.store', $invoice) }}">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="payment_date" class="form-label">
                            Payment Date *
                        </label>

                        <input type="date" name="payment_date" id="payment_date" class="form-control"
                            value="{{ old('payment_date', now()->toDateString()) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="amount" class="form-label">
                            Payment Amount *
                        </label>

                        <input type="number" name="amount" id="amount" class="form-control" min="0.01"
                            max="{{ number_format($remainingAmount, 2, '.', '') }}" step="0.01"
                            value="{{ old('amount') }}" placeholder="Enter payment amount" required>

                        <small class="text-muted">
                            Maximum:
                            {{ $invoice->currency_symbol }}{{ number_format($remainingAmount, 2) }}
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label for="payment_method" class="form-label">
                            Payment Method *
                        </label>

                        <select name="payment_method" id="payment_method" class="form-select" required>

                            <option value="">Select payment method</option>
                            <option value="cash" @selected(old('payment_method')==='cash' )>Cash</option>
                            <option value="upi" @selected(old('payment_method')==='upi' )>UPI</option>
                            <option value="card" @selected(old('payment_method')==='card' )>Card</option>
                            <option value="bank_transfer" @selected(old('payment_method')==='bank_transfer' )>Bank
                                Transfer
                            </option>
                            <option value="other" @selected(old('payment_method')==='other' )>Other</option>

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="transaction_id" class="form-label">
                            Transaction ID
                        </label>

                        <input type="text" name="transaction_id" id="transaction_id" class="form-control"
                            maxlength="100" value="{{ old('transaction_id') }}" placeholder="Optional">
                    </div>

                    <div class="col-12">
                        <label for="payment_notes" class="form-label">
                            Payment Notes
                        </label>

                        <textarea name="notes" id="payment_notes" class="form-control" rows="3" maxlength="2000"
                            placeholder="Optional payment information">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-wallet2 me-1"></i>
                            Record Payment
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    @endif



    @if($invoice->notes)

    <hr>

    <h6 class="fw-bold">Notes</h6>

    <p class="text-muted mb-0">
        {{ $invoice->notes }}
    </p>

    @endif


    {{-- Footer --}}
    <div class="text-center mt-5 pt-4 border-top">

        <h6 class="fw-bold">
            Thank you for choosing
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}.
        </h6>

        <p class="text-muted small mb-0">
            {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}
        </p>

        <small class="text-muted">
            This invoice was generated electronically.
        </small>

    </div>

</div>

@endsection