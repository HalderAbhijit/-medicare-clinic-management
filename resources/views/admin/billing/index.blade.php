@extends('layouts.admin')

@section('title', 'Billing & Invoices')
@section('page-heading', 'Billing & Invoices')
@section('page-subtitle', 'Manage clinic invoices, payments and outstanding balances')

@section('content')

    {{-- Financial Summary --}}
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="admin-stat-content">
                    <span>Total Invoices</span>
                    <h3>{{ number_format($totalInvoices) }}</h3>
                    <small>Issued invoices</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div class="admin-stat-content">
                    <span>Total Invoiced</span>
                    <h3>₹{{ number_format($totalInvoiced, 2) }}</h3>
                    <small>Value of issued invoices</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="admin-stat-content">
                    <span>Collected</span>
                    <h3>₹{{ number_format($totalCollected, 2) }}</h3>
                    <small>Completed payments</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="admin-stat-content">
                    <span>Outstanding</span>
                    <h3>₹{{ number_format($totalOutstanding, 2) }}</h3>
                    <small>Uncollected balance</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Payment Status Summary --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">Paid Invoices</span>
                        <h3 class="text-success mt-2">{{ $paidInvoices }}</h3>
                    </div>
                    <i class="bi bi-check-circle-fill text-success fs-2"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">Partially Paid</span>
                        <h3 class="text-warning mt-2">{{ $partiallyPaidInvoices }}</h3>
                    </div>
                    <i class="bi bi-clock-history text-warning fs-2"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">Unpaid Invoices</span>
                        <h3 class="text-danger mt-2">{{ $unpaidInvoices }}</h3>
                    </div>
                    <i class="bi bi-exclamation-circle-fill text-danger fs-2"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Cancelled Invoice Summary --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">Cancelled Invoices</span>
                        <h3 class="text-secondary mt-2">
                            {{ number_format($totalCancelledInvoices) }}
                        </h3>
                        <small class="text-muted">Total cancelled invoices</small>
                    </div>
                    <i class="bi bi-receipt-cutoff text-secondary fs-2"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">Cancelled Amount</span>
                        <h3 class="text-danger mt-2">
                            ₹{{ number_format((float) $totalCancelledAmount, 2) }}
                        </h3>
                        <small class="text-muted">Value of cancelled invoices</small>
                    </div>
                    <i class="bi bi-x-circle-fill text-danger fs-2"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Date-Based Collection Reports --}}
    <div class="admin-card p-4 mb-4">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Collection Reports</h5>
            <p class="text-muted mb-0">
                Track completed payment collections across different periods.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">Today's Collection</span>
                            <h3 class="text-primary mt-2 mb-1">
                                ₹{{ number_format((float) $todayCollection, 2) }}
                            </h3>
                            <small class="text-muted">Payments received today</small>
                        </div>
                        <i class="bi bi-calendar-check text-primary fs-2"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">This Month</span>
                            <h3 class="text-success mt-2 mb-1">
                                ₹{{ number_format((float) $monthlyCollection, 2) }}
                            </h3>
                            <small class="text-muted">Monthly collections</small>
                        </div>
                        <i class="bi bi-calendar-month text-success fs-2"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">This Year</span>
                            <h3 class="text-info mt-2 mb-1">
                                ₹{{ number_format((float) $yearlyCollection, 2) }}
                            </h3>
                            <small class="text-muted">Annual collections</small>
                        </div>
                        <i class="bi bi-calendar3 text-info fs-2"></i>
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- Six-Month Collection Trend --}}
    <div class="admin-card p-4 mb-4">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Collection Trend</h5>
            <p class="text-muted mb-0">
                Monthly payment collections over the last six months.
            </p>
        </div>

        @php
            $maxTrend = max(1, collect($collectionTrend)->max('total'));
            $hasCollectionData = collect($collectionTrend)->sum('total') > 0;
        @endphp

        @if($hasCollectionData)

            <div class="d-flex align-items-end justify-content-around gap-3"
                style="height: 260px; border-bottom: 1px solid #dee2e6;">

                @foreach($collectionTrend as $trend)

                    @php
                        $barHeight = ((float) $trend['total'] / $maxTrend) * 190;
                    @endphp

                    <div class="d-flex flex-column align-items-center justify-content-end flex-fill h-100">

                        <small class="text-muted mb-2 text-center">
                            ₹{{ number_format($trend['total'], 0) }}
                        </small>

                        <div class="w-100 rounded-top" style="
                                                                                                                                max-width: 65px;
                                                                                                                                height: {{ $barHeight }}px;
                                                                                                                                min-height: {{ $trend['total'] > 0 ? '4px' : '0' }};
                                                                                                                                background: linear-gradient(180deg, #16A6A1, #123B5D);
                                                                                                                             ">
                        </div>

                        <small class="text-muted mt-2 text-center">
                            {{ $trend['month'] }}
                        </small>

                    </div>

                @endforeach

            </div>

        @else

            <div class="text-center py-5 border rounded">

                <i class="bi bi-bar-chart-line text-muted fs-1"></i>

                <h6 class="mt-3">No Collection Data Available</h6>

                <p class="text-muted mb-0">
                    Completed payments will appear in this chart once collections are recorded.
                </p>

            </div>

        @endif


    </div>

    {{-- Custom Financial Report --}}
    <div class="admin-card p-4 mb-4">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Custom Financial Report</h5>
            <p class="text-muted mb-0">
                Generate a financial report for any selected date range.
            </p>
        </div>

        {{-- Date Range Form --}}
        <form method="GET" action="{{ route('admin.billing.index') }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label for="report_from" class="form-label">
                        Start Date
                    </label>

                    <input type="date" name="report_from" id="report_from" class="form-control"
                        value="{{ $reportFilters['report_from'] ?? '' }}" required>
                </div>

                <div class="col-md-4">
                    <label for="report_to" class="form-label">
                        End Date
                    </label>

                    <input type="date" name="report_to" id="report_to" class="form-control"
                        value="{{ $reportFilters['report_to'] ?? '' }}" required>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i>
                        Generate Report
                    </button>

                    <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>

            </div>

        </form>

        {{-- Report Results --}}
        @if($customReport)

            <hr class="my-4">

            <div class="mb-3">
                <h6 class="fw-bold">Financial Report Results</h6>
                <small class="text-muted">
                    Period:
                    {{ \Carbon\Carbon::parse($customReport['from'])->format('d M Y') }}
                    –
                    {{ \Carbon\Carbon::parse($customReport['to'])->format('d M Y') }}
                </small>
            </div>

            <div class="row g-3">

                <div class="col-lg-4 col-md-6">
                    <div class="border rounded p-3 h-100">
                        <span class="text-muted">Invoices Issued</span>
                        <h3 class="mt-2 mb-0">
                            {{ number_format($customReport['invoice_count']) }}
                        </h3>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="border rounded p-3 h-100">
                        <span class="text-muted">Total Invoiced</span>
                        <h3 class="text-primary mt-2 mb-0">
                            ₹{{ number_format($customReport['invoiced'], 2) }}
                        </h3>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="border rounded p-3 h-100">
                        <span class="text-muted">Total Collected</span>
                        <h3 class="text-success mt-2 mb-0">
                            ₹{{ number_format($customReport['collected'], 2) }}
                        </h3>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="border rounded p-3 h-100">
                        <span class="text-muted">Outstanding Balance</span>
                        <h3 class="text-danger mt-2 mb-0">
                            ₹{{ number_format($customReport['outstanding'], 2) }}
                        </h3>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="border rounded p-3 h-100">
                        <span class="text-muted">Completed Payments</span>
                        <h3 class="mt-2 mb-0">
                            {{ number_format($customReport['payment_count']) }}
                        </h3>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="border rounded p-3 h-100">
                        <span class="text-muted">Unique Paying Patients</span>
                        <h3 class="mt-2 mb-0">
                            {{ number_format($customReport['unique_patients']) }}
                        </h3>
                    </div>
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end">

                <a href="{{ route('admin.billing.financial-report.pdf', [
                'report_from' => $customReport['from'],
                'report_to' => $customReport['to'],
            ]) }}" class="btn btn-outline-danger" target="_blank">

                    <i class="bi bi-file-earmark-pdf me-2"></i>
                    Download PDF Report

                </a>

                <a href="{{ route('admin.billing.financial-report.excel', [
                'report_from' => $customReport['from'],
                'report_to' => $customReport['to'],
            ]) }}" class="btn btn-outline-success" target="_blank">
                    <i class="bi bi-file-earmark-excel me-2"></i>
                    Download Excel Report
                </a>

            </div>


        @endif

    </div>


    {{-- Invoice Search and Filters --}}
    <div class="admin-card mb-4">

        <div class="admin-card-header">
            <h5>Search & Filter Invoices</h5>
            <p>Find invoices using patient details, invoice number or date.</p>
        </div>

        <div class="p-4">

            <form method="GET" action="{{ route('admin.billing.index') }}">

                <div class="row g-3">

                    <div class="col-lg-4 col-md-6">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" name="search" id="search" class="form-control"
                            value="{{ $filters['search'] ?? '' }}" placeholder="Invoice number, patient name or phone">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="payment_status" class="form-label">Payment Status</label>
                        <select name="payment_status" id="payment_status" class="form-select">
                            <option value="">All Payment Statuses</option>
                            <option value="unpaid" @selected(($filters['payment_status'] ?? '') === 'unpaid')>
                                Unpaid
                            </option>
                            <option value="partially_paid" @selected(
                                ($filters['payment_status'] ?? '') === 'partially_paid'
                            )>
                                Partially Paid
                            </option>
                            <option value="paid" @selected(($filters['payment_status'] ?? '') === 'paid')>
                                Paid
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="invoice_status" class="form-label">Invoice Status</label>
                        <select name="invoice_status" id="invoice_status" class="form-select">
                            <option value="">Issued (Default)</option>
                            <option value="issued" @selected(($filters['invoice_status'] ?? '') === 'issued')>
                                Issued
                            </option>
                            <option value="cancelled" @selected(($filters['invoice_status'] ?? '') === 'cancelled')>
                                Cancelled
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" name="date_from" id="date_from" class="form-control"
                            value="{{ $filters['date_from'] ?? '' }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" name="date_to" id="date_to" class="form-control"
                            value="{{ $filters['date_to'] ?? '' }}">
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 mt-3">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Clear Filters
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Invoice Listing --}}
    <div class="admin-card">

        <div class="admin-card-header d-flex justify-content-between align-items-center">

            <div>
                <h5>Invoices</h5>
                <p>Manage clinic invoices and payment records</p>
            </div>

            <span class="badge bg-light text-dark">
                {{ $recentInvoices->total() }} records
            </span>

        </div>

        <div class="table-responsive">

            <table class="table admin-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Patient</th>
                        <th>Invoice Date</th>
                        <th>Total Amount</th>
                        <th>Invoice Status</th>
                        <th>Payment Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentInvoices as $invoice)

                        <tr>

                            <td>
                                <strong>{{ $invoice->invoice_number }}</strong>
                            </td>

                            <td>
                                <strong>{{ $invoice->patient_name }}</strong>
                                <small class="d-block text-muted">
                                    {{ $invoice->patient_phone }}
                                </small>
                            </td>

                            <td>
                                {{ $invoice->invoice_date->format('d M Y') }}
                            </td>

                            <td>
                                <strong>
                                    {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->total_amount, 2) }}
                                </strong>
                            </td>

                            <td>
                                @if($invoice->status === 'issued')
                                    <span class="badge bg-success">Issued</span>
                                @else
                                    <span class="badge bg-secondary">Cancelled</span>
                                @endif
                            </td>

                            <td>
                                @if($invoice->payment_status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($invoice->payment_status === 'partially_paid')
                                    <span class="badge bg-warning text-dark">Partially Paid</span>
                                @else
                                    <span class="badge bg-danger">Unpaid</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.billing.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-receipt text-muted fs-1"></i>

                                <h6 class="mt-3">No invoices found</h6>

                                <p class="text-muted mb-0">
                                    Try changing your search criteria or clearing the filters.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($recentInvoices->hasPages())
            <div class="p-3">
                {{ $recentInvoices->links() }}
            </div>
        @endif

    </div>

@endsection