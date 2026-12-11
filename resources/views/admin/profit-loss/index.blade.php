@extends('layouts.admin')

@section('title', 'Profit & Loss')
@section('page-heading', 'Profit & Loss')
@section('page-subtitle', 'Monitor clinic revenue, expenses and financial performance')

@section('content')

{{-- Page Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1">Financial Overview</h4>
        <p class="text-muted mb-0">
            Review collected revenue, paid expenses and operating results.
        </p>
    </div>

    <span class="badge bg-light text-dark border p-2">
        <i class="bi bi-calendar3 me-1"></i>
        {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
        –
        {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
    </span>
</div>

{{-- Date Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Reporting Period</h5>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.profit-loss.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}" min="{{ $dateFrom }}"
                        required>
                </div>

                <div class="d-flex flex-wrap align-items-end gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>
                        Generate Report
                    </button>

                    <a href="{{ route('admin.profit-loss.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>

                    <a href="{{ route('admin.profit-loss.pdf', [
        'date_from' => $dateFrom,
        'date_to' => $dateTo
    ]) }}" class="btn btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Download PDF
                    </a>

                    <a href="{{ route('admin.profit-loss.excel', [
        'date_from' => $dateFrom,
        'date_to' => $dateTo
    ]) }}" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>
                        Download Excel
                    </a>

                </div>



            </div>
        </form>
    </div>
</div>

{{-- Financial Summary --}}
<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Revenue Collected</div>

                <h4 class="text-success mt-2 mb-1">
                    ₹{{ number_format($totalRevenue, 2) }}
                </h4>

                <small class="text-muted">
                    {{ number_format($totalPayments) }} completed payments
                </small>

                <div class="mt-2">
                    <i class="bi bi-cash-stack text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Paid Expenses</div>

                <h4 class="text-danger mt-2 mb-1">
                    ₹{{ number_format($totalExpenses, 2) }}
                </h4>

                <small class="text-muted">
                    {{ number_format($totalExpenseRecords) }} expense records
                </small>

                <div class="mt-2">
                    <i class="bi bi-wallet2 text-danger fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Net Profit / Loss</div>

                <h4 class="{{ $netProfitLoss >= 0 ? 'text-success' : 'text-danger' }} mt-2 mb-1">
                    {{ $netProfitLoss < 0 ? '-' : '' }}₹{{ number_format(abs($netProfitLoss), 2) }}
                </h4>

                <span class="badge {{ $netProfitLoss >= 0 ? 'bg-success' : 'bg-danger' }}">
                    {{ $netProfitLoss >= 0 ? 'Net Profit' : 'Net Loss' }}
                </span>

                <div class="mt-2">
                    <i class="bi bi-graph-up-arrow fs-3 {{ $netProfitLoss >= 0 ? 'text-success' : 'text-danger' }}"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Outstanding Invoices</div>

                <h4 class="text-warning mt-2 mb-1">
                    ₹{{ number_format($outstandingAmount, 2) }}
                </h4>

                <small class="text-muted">
                    All issued invoices
                </small>

                <div class="mt-2">
                    <i class="bi bi-hourglass-split text-warning fs-3"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Monthly Profit & Loss Trends --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Monthly Profit & Loss Trends</h5>
        <small class="text-muted">
            Revenue collected versus paid expenses over the last six months.
        </small>
    </div>

    <div class="card-body">

        @php
        $maxTrendValue = max(
        1,
        (float) $monthlyTrend->max('revenue'),
        (float) $monthlyTrend->max('expenses')
        );
        @endphp

        <div class="row g-3 align-items-end">

            @foreach($monthlyTrend as $month)

            @php
            $revenueHeight = ($month['revenue'] / $maxTrendValue) * 100;
            $expenseHeight = ($month['expenses'] / $maxTrendValue) * 100;
            @endphp

            <div class="col">

                <div class="text-center small fw-semibold mb-2">
                    {{ $month['net'] < 0 ? '-' : '' }}₹{{ number_format(abs($month['net'])) }}
                </div>

                <div class="d-flex justify-content-center align-items-end gap-1"
                    style="height: 180px; background: #f4f8fa; border-radius: 6px; padding: 8px;">

                    <div class="bg-success rounded-top"
                        style="width: 35%; height: {{ $revenueHeight }}%; min-height: {{ $month['revenue'] > 0 ? '4px' : '0' }};"
                        title="Revenue: ₹{{ number_format($month['revenue'], 2) }}">
                    </div>

                    <div class="bg-danger rounded-top"
                        style="width: 35%; height: {{ $expenseHeight }}%; min-height: {{ $month['expenses'] > 0 ? '4px' : '0' }};"
                        title="Expenses: ₹{{ number_format($month['expenses'], 2) }}">
                    </div>

                </div>

                <div class="text-center small fw-semibold mt-2">
                    {{ $month['month'] }}
                </div>

                <div class="text-center mt-1">
                    <span
                        class="badge
                                                                        {{ $month['net'] > 0 ? 'bg-success' : ($month['net'] < 0 ? 'bg-danger' : 'bg-secondary') }}">
                        {{ $month['net'] > 0 ? 'Profit' : ($month['net'] < 0 ? 'Loss' : 'No Activity') }}
                    </span>
                </div>

            </div>

            @endforeach

        </div>

        <div class="d-flex justify-content-center flex-wrap gap-4 mt-4 small">
            <span>
                <span class="badge bg-success">&nbsp;</span>
                Revenue
            </span>

            <span>
                <span class="badge bg-danger">&nbsp;</span>
                Expenses
            </span>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Net Result — Last Six Months</span>

            <strong class="fs-5 {{ $monthlyTrend->sum('net') >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $monthlyTrend->sum('net') < 0 ? '-' : '' }}₹{{ number_format(abs($monthlyTrend->sum('net')), 2) }}
            </strong>
        </div>

    </div>
</div>


{{-- Revenue Breakdown --}}
<div class="row g-3 mb-4">

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Revenue by Payment Method</h5>
            </div>

            <div class="card-body p-0">

                @if($revenueByMethod->isNotEmpty())

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Payment Method</th>
                                <th class="text-center">Payments</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($revenueByMethod as $item)
                            <tr>
                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $item->payment_method)) }}
                                </td>

                                <td class="text-center">
                                    {{ $item->payment_count }}
                                </td>

                                <td class="text-end fw-semibold">
                                    ₹{{ number_format((float) $item->total_amount, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Total Revenue</th>
                                <th class="text-end">
                                    ₹{{ number_format($totalRevenue, 2) }}
                                </th>
                            </tr>
                        </tfoot>

                    </table>
                </div>

                @else

                <div class="text-center py-5">
                    <i class="bi bi-cash-stack text-muted fs-1"></i>
                    <h6 class="mt-3">No Revenue Recorded</h6>
                    <p class="text-muted mb-0">
                        Completed payments will appear here.
                    </p>
                </div>

                @endif

            </div>
        </div>
    </div>

    {{-- Expense Breakdown --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Expenses by Category</h5>
            </div>

            <div class="card-body p-0">

                @if($expensesByCategory->isNotEmpty())

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Category</th>
                                <th class="text-center">Records</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($expensesByCategory as $item)
                            <tr>
                                <td>{{ $item->category }}</td>

                                <td class="text-center">
                                    {{ $item->expense_count }}
                                </td>

                                <td class="text-end fw-semibold">
                                    ₹{{ number_format((float) $item->total_amount, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Total Expenses</th>
                                <th class="text-end">
                                    ₹{{ number_format($totalExpenses, 2) }}
                                </th>
                            </tr>
                        </tfoot>

                    </table>
                </div>

                @else

                <div class="text-center py-5">
                    <i class="bi bi-wallet2 text-muted fs-1"></i>
                    <h6 class="mt-3">No Expenses Recorded</h6>
                    <p class="text-muted mb-0">
                        Paid expenses will appear here.
                    </p>
                </div>

                @endif

            </div>
        </div>
    </div>

</div>

{{-- Profit/Loss Calculation --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Profit & Loss Statement</h5>
    </div>

    <div class="card-body">

        <div class="d-flex justify-content-between py-3 border-bottom">
            <span>Revenue Collected</span>
            <strong class="text-success">
                ₹{{ number_format($totalRevenue, 2) }}
            </strong>
        </div>

        <div class="d-flex justify-content-between py-3 border-bottom">
            <span>Less: Paid Operating Expenses</span>
            <strong class="text-danger">
                ₹{{ number_format($totalExpenses, 2) }}
            </strong>
        </div>

        <div class="d-flex justify-content-between align-items-center pt-3">
            <h5 class="mb-0">Net Operating Profit / Loss</h5>

            <h4 class="mb-0 {{ $netProfitLoss >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $netProfitLoss < 0 ? '-' : '' }}₹{{ number_format(abs($netProfitLoss), 2) }}
            </h4>
        </div>

        <p class="text-muted small mt-3 mb-0">
            This is a cash-based operating summary. It excludes pending expenses,
            reversed payments and cancelled invoices. It does not include other
            income, depreciation, taxes or non-operating costs.
        </p>

    </div>
</div>

@endsection