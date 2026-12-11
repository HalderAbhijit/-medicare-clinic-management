<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>MediCare - Financial Expense Report</title>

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
            margin-bottom: 25px;
        }

        .clinic-name {
            font-size: 23px;
            font-weight: bold;
            color: #123B5D;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 11px;
            color: #64748b;
        }

        .report-title {
            font-size: 17px;
            font-weight: bold;
            color: #123B5D;
            margin-top: 18px;
        }

        .period {
            color: #64748b;
            margin-top: 5px;
        }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px;
            margin: 15px -7px 20px;
        }

        .summary-table td {
            width: 25%;
            border: 1px solid #dce5ec;
            padding: 12px 9px;
            vertical-align: top;
        }

        .summary-label {
            color: #64748b;
            font-size: 9px;
        }

        .summary-value {
            font-size: 15px;
            font-weight: bold;
            margin-top: 7px;
        }

        .blue {
            color: #123B5D;
        }

        .green {
            color: #16834a;
        }

        .orange {
            color: #d18a00;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #123B5D;
            margin: 22px 0 10px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .data-table th {
            background: #123B5D;
            color: #ffffff;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }

        .data-table td {
            border: 1px solid #dce5ec;
            padding: 9px 10px;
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

        .note {
            background: #f4f8fa;
            border-left: 3px solid #16A6A1;
            padding: 10px;
            margin-top: 20px;
            color: #526575;
        }

        .footer {
            margin-top: 35px;
            padding-top: 10px;
            border-top: 1px solid #dce5ec;
            text-align: center;
            font-size: 8px;
            color: #8493a0;
        }

        .empty {
            text-align: center;
            padding: 20px;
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
    @endphp

    {{-- Clinic Header --}}
    <div class="header">

        <div class="clinic-name">
            {{ $clinicName }}
        </div>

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

        <div class="report-title">
            FINANCIAL EXPENSE REPORT
        </div>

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
                <div class="summary-label">Total Records</div>
                <div class="summary-value blue">
                    {{ number_format($report['total_records']) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Paid Expenses</div>
                <div class="summary-value green">
                    {{ $currencySymbol }}{{ number_format($report['paid_amount'], 2) }}
                </div>
                <div class="summary-label">
                    {{ $report['paid_count'] }} records
                </div>
            </td>

            <td>
                <div class="summary-label">Pending Expenses</div>
                <div class="summary-value orange">
                    {{ $currencySymbol }}{{ number_format($report['pending_amount'], 2) }}
                </div>
                <div class="summary-label">
                    {{ $report['pending_count'] }} records
                </div>
            </td>

            <td>
                <div class="summary-label">Total Recorded Amount</div>
                <div class="summary-value blue">
                    {{ $currencySymbol }}{{ number_format(
    $report['paid_amount'] + $report['pending_amount'],
    2
) }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Category Breakdown --}}
    <div class="section-title">
        Paid Expenses — Category-wise Breakdown
    </div>

    @if($report['category_breakdown']->isNotEmpty())

        <table class="data-table">

            <thead>
                <tr>
                    <th>Category</th>
                    <th class="text-center">Expense Records</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>

            <tbody>

                @foreach($report['category_breakdown'] as $item)

                        <tr>
                            <td>{{ $item->category }}</td>

                            <td class="text-center">
                                {{ $item->expense_count }}
                            </td>

                            <td class="text-right">
                                {{ $currencySymbol }}{{ number_format(
                        (float) $item->total_amount,
                        2
                    ) }}
                            </td>
                        </tr>

                @endforeach

                <tr class="total-row">
                    <td colspan="2">Total Paid Expenses</td>

                    <td class="text-right">
                        {{ $currencySymbol }}{{ number_format(
            $report['paid_amount'],
            2
        ) }}
                    </td>
                </tr>

            </tbody>

        </table>

    @else

        <div class="empty">
            No paid expenses were recorded during this reporting period.
        </div>

    @endif

    <div class="note">
        <strong>Financial Note:</strong>
        Paid expenses represent actual recorded payments.
        Pending expenses are shown separately and are not included
        in the paid expenditure total.
    </div>

    {{-- Footer --}}
    <div class="footer">
        Generated on {{ now()->format('d M Y, h:i A') }}
        <br>
        {{ $clinicName }} | Financial Expense Report
        <br>
        This is a computer-generated report.
    </div>

</body>

</html>