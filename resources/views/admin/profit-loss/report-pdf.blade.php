<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>MediCare - Profit & Loss Statement</title>

    <style>
    @page {
        margin: 35px 40px;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 10px;
        color: #263746;
        line-height: 1.5;
    }

    .header {
        text-align: center;
        border-bottom: 3px solid #123B5D;
        padding-bottom: 15px;
        margin-bottom: 22px;
    }

    .clinic-name {
        font-size: 23px;
        font-weight: bold;
        color: #123B5D;
    }

    .subtitle {
        font-size: 9px;
        color: #64748b;
    }

    .report-title {
        font-size: 17px;
        font-weight: bold;
        color: #123B5D;
        margin-top: 17px;
    }

    .period {
        color: #64748b;
        margin-top: 5px;
    }

    .section-title {
        font-size: 13px;
        font-weight: bold;
        color: #123B5D;
        margin: 22px 0 9px;
    }

    .summary-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 6px;
        margin: 10px -6px 18px;
    }

    .summary-table td {
        width: 25%;
        border: 1px solid #dce5ec;
        padding: 10px;
        vertical-align: top;
    }

    .summary-label {
        font-size: 9px;
        color: #64748b;
    }

    .summary-value {
        font-size: 14px;
        font-weight: bold;
        margin-top: 6px;
    }

    .blue {
        color: #123B5D;
    }

    .green {
        color: #16834a;
    }

    .red {
        color: #dc3545;
    }

    .orange {
        color: #d18a00;
    }

    table.data-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 16px;
    }

    .data-table th {
        background: #123B5D;
        color: #ffffff;
        padding: 9px;
        text-align: left;
    }

    .data-table td {
        border: 1px solid #dce5ec;
        padding: 8px 9px;
    }

    .data-table tr:nth-child(even) td {
        background: #f4f8fa;
    }

    .text-right {
        text-align: right;
    }

    .text-center {
        text-align: center;
    }

    .total-row td {
        font-weight: bold;
        background: #eaf1f6 !important;
        color: #123B5D;
    }

    .profit-box {
        border: 2px solid #dce5ec;
        padding: 14px;
        margin-top: 18px;
    }

    .profit-label {
        font-size: 12px;
        font-weight: bold;
    }

    .profit-value {
        font-size: 20px;
        font-weight: bold;
        margin-top: 5px;
    }

    .note {
        background: #f4f8fa;
        border-left: 3px solid #16A6A1;
        padding: 10px;
        margin-top: 18px;
        color: #526575;
        font-size: 9px;
    }

    .footer {
        margin-top: 30px;
        padding-top: 10px;
        border-top: 1px solid #dce5ec;
        text-align: center;
        font-size: 8px;
        color: #8493a0;
    }

    .empty {
        text-align: center;
        padding: 15px;
        color: #64748b;
        border: 1px solid #dce5ec;
    }
    </style>
</head>

<body>

    @php
    $clinicName = $clinicSettings->get('clinic_name', 'MediCare Clinic');
    $clinicAddress = $clinicSettings->get('address', '');
    $clinicPhone = $clinicSettings->get('phone', '');
    $clinicEmail = $clinicSettings->get('email', '');
    $currencySymbol = $clinicSettings->get('currency_symbol', '₹');

    $isProfit = $report['net_profit_loss'] >= 0;
    @endphp

    {{-- Clinic Header --}}
    <div class="header">

        <div class="clinic-name">{{ $clinicName }}</div>

        @if($clinicAddress)
        <div class="subtitle">{{ $clinicAddress }}</div>
        @endif

        <div class="subtitle">
            @if($clinicPhone)
            Phone: {{ $clinicPhone }}
            @endif

            @if($clinicPhone && $clinicEmail)
            &nbsp; | &nbsp;
            @endif

            @if($clinicEmail)
            Email: {{ $clinicEmail }}
            @endif
        </div>

        <div class="report-title">PROFIT & LOSS STATEMENT</div>

        <div class="period">
            Reporting Period:
            {{ \Carbon\Carbon::parse($report['from'])->format('d M Y') }}
            to
            {{ \Carbon\Carbon::parse($report['to'])->format('d M Y') }}
        </div>

    </div>

    {{-- Financial Summary --}}
    <div class="section-title">Financial Summary</div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Revenue Collected</div>
                <div class="summary-value green">
                    {{ $currencySymbol }}{{ number_format($report['revenue'], 2) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Paid Expenses</div>
                <div class="summary-value red">
                    {{ $currencySymbol }}{{ number_format($report['expenses'], 2) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Net Profit / Loss</div>
                <div class="summary-value {{ $isProfit ? 'green' : 'red' }}">
                    {{ $report['net_profit_loss'] < 0 ? '-' : '' }}
                    {{ $currencySymbol }}{{ number_format(abs($report['net_profit_loss']), 2) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Outstanding Invoices</div>
                <div class="summary-value orange">
                    {{ $currencySymbol }}{{ number_format($report['outstanding'], 2) }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Revenue Breakdown --}}
    <div class="section-title">Revenue by Payment Method</div>

    @if($report['revenue_by_method']->isNotEmpty())

    <table class="data-table">
        <thead>
            <tr>
                <th>Payment Method</th>
                <th class="text-center">Payments</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>

        <tbody>
            @foreach($report['revenue_by_method'] as $item)
            <tr>
                <td>{{ ucfirst(str_replace('_', ' ', $item->payment_method)) }}</td>
                <td class="text-center">{{ $item->payment_count }}</td>
                <td class="text-right">
                    {{ $currencySymbol }}{{ number_format((float) $item->total_amount, 2) }}
                </td>
            </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="2">Total Revenue</td>
                <td class="text-right">
                    {{ $currencySymbol }}{{ number_format($report['revenue'], 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    @else
    <div class="empty">No revenue recorded during this period.</div>
    @endif

    {{-- Expense Breakdown --}}
    <div class="section-title">Expenses by Category</div>

    @if($report['expenses_by_category']->isNotEmpty())

    <table class="data-table">
        <thead>
            <tr>
                <th>Category</th>
                <th class="text-center">Records</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>

        <tbody>
            @foreach($report['expenses_by_category'] as $item)
            <tr>
                <td>{{ $item->category }}</td>
                <td class="text-center">{{ $item->expense_count }}</td>
                <td class="text-right">
                    {{ $currencySymbol }}{{ number_format((float) $item->total_amount, 2) }}
                </td>
            </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="2">Total Paid Expenses</td>
                <td class="text-right">
                    {{ $currencySymbol }}{{ number_format($report['expenses'], 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    @else
    <div class="empty">No paid expenses recorded during this period.</div>
    @endif

    {{-- Net Result --}}
    <div class="profit-box">

        <div class="profit-label">
            Net Operating {{ $isProfit ? 'Profit' : 'Loss' }}
        </div>

        <div class="profit-value {{ $isProfit ? 'green' : 'red' }}">
            {{ $report['net_profit_loss'] < 0 ? '-' : '' }}
            {{ $currencySymbol }}{{ number_format(abs($report['net_profit_loss']), 2) }}
        </div>

    </div>

    {{-- Financial Note --}}
    <div class="note">
        <strong>Financial Note:</strong>
        This is a cash-based operating statement.
        Revenue includes completed payments against issued invoices.
        Expenses include paid expenses only.
        Reversed payments, cancelled invoices and pending expenses are excluded.
        Outstanding invoices are shown separately and are not included in revenue.
        This report does not include other income, depreciation, taxes or
        non-operating costs.
    </div>

    {{-- Footer --}}
    <div class="footer">
        Generated on {{ now()->format('d M Y, h:i A') }}
        <br>
        {{ $clinicName }} | Profit & Loss Statement
        <br>
        This is a computer-generated report.
    </div>

</body>

</html>