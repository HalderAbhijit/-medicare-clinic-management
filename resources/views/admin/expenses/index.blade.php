@extends('layouts.admin')

@section('title', 'Expense Management')
@section('page-heading', 'Expense Management')
@section('page-subtitle', 'Track and manage clinic expenses')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="mb-1">Expense Overview</h4>
        <p class="text-muted mb-0">Monitor clinic spending and payments.</p>
    </div>

    <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i> Add New Expense
    </a>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Records</div>
                <h4 class="mt-2 mb-0">{{ number_format($totalExpenses) }}</h4>
                <i class="bi bi-receipt text-primary fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Paid Expenses</div>
                <h4 class="mt-2 mb-0">
                    ₹{{ number_format($totalAmount, 2) }}
                </h4>
                <i class="bi bi-check-circle text-success fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Pending Amount</div>
                <h4 class="mt-2 mb-0">
                    ₹{{ number_format($pendingAmount, 2) }}
                </h4>
                <i class="bi bi-hourglass-split text-warning fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Today's Expenses</div>
                <h4 class="mt-2 mb-0">
                    ₹{{ number_format($todayExpenses, 2) }}
                </h4>
                <i class="bi bi-calendar-day text-info fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">This Month</div>
                <h4 class="mt-2 mb-0">
                    ₹{{ number_format($monthlyExpenses, 2) }}
                </h4>
                <i class="bi bi-calendar-month text-primary fs-3"></i>
            </div>
        </div>
    </div>

</div>

{{-- Category-wise Expense Analysis --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Category-wise Expense Analysis</h5>
        <p class="text-muted small mb-0">
            Distribution of paid expenses across clinic categories.
        </p>
    </div>

    <div class="card-body">

        @php
        $categoryTotal = (float) $categoryExpenses->sum('total_amount');
        @endphp

        @forelse($categoryExpenses as $categoryExpense)

        @php
        $amount = (float) $categoryExpense->total_amount;

        $percentage = $categoryTotal > 0
        ? ($amount / $categoryTotal) * 100
        : 0;
        @endphp

        <div class="mb-4">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span class="fw-semibold">
                        {{ $categoryExpense->category }}
                    </span>

                    <small class="text-muted ms-2">
                        {{ $categoryExpense->expense_count }}
                        {{ $categoryExpense->expense_count == 1 ? 'expense' : 'expenses' }}
                    </small>
                </div>

                <div class="text-end">
                    <span class="fw-semibold">
                        ₹{{ number_format($amount, 2) }}
                    </span>

                    <small class="text-muted ms-2">
                        {{ number_format($percentage, 1) }}%
                    </small>
                </div>
            </div>

            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%;"
                    aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                </div>
            </div>

        </div>

        @empty

        <div class="text-center py-4">
            <i class="bi bi-bar-chart-line text-muted fs-1"></i>

            <h6 class="mt-3">No Expense Analysis Available</h6>

            <p class="text-muted mb-0">
                Paid expenses will appear here once recorded.
            </p>
        </div>

        @endforelse

        @if($categoryExpenses->isNotEmpty())
        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Total Paid Expenses</span>

            <h5 class="mb-0 text-primary">
                ₹{{ number_format($categoryTotal, 2) }}
            </h5>
        </div>
        @endif

    </div>
</div>

{{-- Monthly Expense Trends --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Monthly Expense Trends</h5>
        <p class="text-muted small mb-0">
            Paid expenses over the last six months.
        </p>
    </div>

    <div class="card-body">

        @if($totalSixMonthExpenses > 0)

        <div class="row g-3 align-items-end">

            @foreach($monthlyExpenseTrend as $monthData)

            @php
            $barHeight = $maxMonthlyExpense > 0
            ? ($monthData['amount'] / $maxMonthlyExpense) * 100
            : 0;
            @endphp

            <div class="col">

                <div class="text-center mb-2">
                    <div class="fw-semibold small">
                        ₹{{ number_format($monthData['amount'], 0) }}
                    </div>
                </div>

                <div class="d-flex align-items-end justify-content-center bg-light rounded" style="height: 190px;">

                    <div class="bg-primary rounded-top w-75"
                        style="height: {{ $barHeight }}%; min-height: {{ $monthData['amount'] > 0 ? '4px' : '0' }};"
                        title="{{ $monthData['month'] }}: ₹{{ number_format($monthData['amount'], 2) }}">
                    </div>

                </div>

                <div class="text-center mt-2 small fw-semibold">
                    {{ $monthData['month'] }}
                </div>

            </div>

            @endforeach

        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Total Expenses — Last Six Months</span>
            <h5 class="text-primary mb-0">
                ₹{{ number_format($totalSixMonthExpenses, 2) }}
            </h5>
        </div>

        @else

        <div class="text-center py-4">
            <i class="bi bi-bar-chart-line text-muted fs-1"></i>
            <h6 class="mt-3">No Monthly Expense Data Available</h6>
            <p class="text-muted mb-0">
                Monthly spending trends will appear here once paid expenses are recorded.
            </p>
        </div>

        @endif

    </div>
</div>

{{-- Custom Financial Expense Report --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-1">
            <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>
            Financial Expense Report
        </h5>
        <p class="text-muted small mb-0">
            Generate expense reports for a selected date range.
        </p>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('admin.expenses.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Report From</label>
                    <input type="date" name="report_from" class="form-control" value="{{ request('report_from') }}"
                        required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Report To</label>
                    <input type="date" name="report_to" class="form-control" value="{{ request('report_to') }}"
                        min="{{ request('report_from') }}" required>
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text me-1"></i>
                        Generate Report
                    </button>

                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        @if($expenseReport)

        <hr class="my-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h6 class="mb-1">Expense Report Results</h6>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($expenseReport['from'])->format('d M Y') }}
                    –
                    {{ \Carbon\Carbon::parse($expenseReport['to'])->format('d M Y') }}
                </small>
            </div>

            <a href="{{ route('admin.expenses.financial-report.pdf', [
                    'report_from' => $expenseReport['from'],
                    'report_to' => $expenseReport['to']
                ]) }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Download PDF Report
            </a>
            <a href="{{ route('admin.expenses.financial-report.excel', [
                    'report_from' => $expenseReport['from'],
                    'report_to' => $expenseReport['to']
                ]) }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Download Excel Report
            </a>

        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Total Records</small>
                    <h4 class="mt-2 mb-0">
                        {{ number_format($expenseReport['total_records']) }}
                    </h4>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Total Paid Expenses</small>
                    <h4 class="text-success mt-2 mb-0">
                        ₹{{ number_format($expenseReport['paid_amount'], 2) }}
                    </h4>
                    <small class="text-muted">
                        {{ $expenseReport['paid_count'] }} records
                    </small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Pending Expenses</small>
                    <h4 class="text-warning mt-2 mb-0">
                        ₹{{ number_format($expenseReport['pending_amount'], 2) }}
                    </h4>
                    <small class="text-muted">
                        {{ $expenseReport['pending_count'] }} records
                    </small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Total Recorded Amount</small>
                    <h4 class="text-primary mt-2 mb-0">
                        ₹{{ number_format(
                    $expenseReport['paid_amount'] +
                    $expenseReport['pending_amount'],
                    2
                ) }}
                    </h4>
                </div>
            </div>

        </div>

        <h6 class="mb-3">Paid Expenses — Category Breakdown</h6>

        @if($expenseReport['category_breakdown']->isNotEmpty())

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Category</th>
                        <th class="text-center">Records</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($expenseReport['category_breakdown'] as $item)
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
                        <th colspan="2">Total Paid Expenses</th>
                        <th class="text-end">
                            ₹{{ number_format($expenseReport['paid_amount'], 2) }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>

        @else

        <p class="text-muted text-center py-3 mb-0">
            No paid expenses found in this reporting period.
        </p>

        @endif

        @endif

    </div>
</div>


{{-- Search and Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Search & Filter Expenses</h5>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('admin.expenses.index') }}">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Expense code, title or vendor"
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(request('category')===$category)>
                            {{ $category }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Payment Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="paid" @selected(request('status')==='paid' )>
                            Paid
                        </option>
                        <option value="pending" @selected(request('status')==='pending' )>
                            Pending
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Apply Filters
                    </button>

                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

{{-- Expense Records --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Expense Records</h5>
        <span class="badge bg-light text-dark">
            {{ $expenses->total() }} Records
        </span>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Expense Code</th>
                        <th>Date</th>
                        <th>Expense Details</th>
                        <th>Category</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($expenses as $expense)

                    <tr>
                        <td>
                            <strong>{{ $expense->expense_code }}</strong>
                        </td>

                        <td>
                            {{ $expense->expense_date->format('d M Y') }}
                        </td>

                        <td>
                            <div class="fw-semibold">{{ $expense->title }}</div>
                            <small class="text-muted">
                                {{ ucfirst(str_replace('_', ' ', $expense->payment_method)) }}
                            </small>
                        </td>

                        <td>{{ $expense->category }}</td>

                        <td>{{ $expense->vendor_name ?: '—' }}</td>

                        <td class="fw-semibold">
                            ₹{{ number_format((float) $expense->amount, 2) }}
                        </td>

                        <td>
                            @if($expense->status === 'paid')
                            <span class="badge bg-success">Paid</span>
                            @else
                            <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex justify-content-end gap-1">

                                <a href="{{ route('admin.expenses.show', $expense) }}"
                                    class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('admin.expenses.edit', $expense) }}"
                                    class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-receipt text-muted fs-1"></i>
                            <h6 class="mt-3">No Expenses Found</h6>
                            <p class="text-muted mb-3">
                                Start by recording your first clinic expense.
                            </p>

                            <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary btn-sm">
                                Add New Expense
                            </a>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($expenses->hasPages())
    <div class="card-footer bg-white">
        {{ $expenses->links() }}
    </div>
    @endif

</div>

@endsection