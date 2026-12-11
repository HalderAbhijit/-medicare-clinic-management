<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Clinic Financial Report</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263238;
            font-size: 11px;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #123B5D;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .clinic-name {
            font-size: 24px;
            font-weight: bold;
            color: #123B5D;
        }

        .subtitle {
            color: #64748b;
            font-size: 11px;
        }

        .report-title {
            font-size: 19px;
            font-weight: bold;
            color: #123B5D;
            margin-bottom: 5px;
        }

        .period {
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #dce3e8;
            text-align: left;
        }

        th {
            background-color: #123B5D;
            color: white;
        }

        .amount {
            text-align: right;
            font-weight: bold;
        }

        .collected {
            color: #16804a;
        }

        .outstanding {
            color: #c0392b;
        }

        .footer {
            margin-top: 45px;
            padding-top: 12px;
            border-top: 1px solid #dce3e8;
            text-align: center;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">

        <div class="clinic-name">
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
        </div>

        <div class="subtitle">
            {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}
        </div>

        <div class="subtitle">
            {{ $clinicSettings['address'] ?? '' }}
        </div>

        <div class="subtitle">
            {{ $clinicSettings['phone'] ?? '' }}
            |
            {{ $clinicSettings['email'] ?? '' }}
        </div>

    </div>

    <div class="report-title">
        FINANCIAL REPORT
    </div>

    <div class="period">
        Reporting Period:
        {{ \Carbon\Carbon::parse($report['from'])->format('d M Y') }}
        to
        {{ \Carbon\Carbon::parse($report['to'])->format('d M Y') }}
    </div>

    <table>

        <thead>
            <tr>
                <th>Financial Metric</th>
                <th class="amount">Value</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>Invoices Issued</td>
                <td class="amount">
                    {{ number_format($report['invoice_count']) }}
                </td>
            </tr>

            <tr>
                <td>Total Invoiced</td>
                <td class="amount">
                    ₹{{ number_format($report['invoiced'], 2) }}
                </td>
            </tr>

            <tr>
                <td>Total Collected</td>
                <td class="amount collected">
                    ₹{{ number_format($report['collected'], 2) }}
                </td>
            </tr>

            <tr>
                <td>Outstanding Balance</td>
                <td class="amount outstanding">
                    ₹{{ number_format($report['outstanding'], 2) }}
                </td>
            </tr>

            <tr>
                <td>Completed Payments</td>
                <td class="amount">
                    {{ number_format($report['payment_count']) }}
                </td>
            </tr>

            <tr>
                <td>Unique Paying Patients</td>
                <td class="amount">
                    {{ number_format($report['unique_patients']) }}
                </td>
            </tr>

        </tbody>

    </table>

    <div class="footer">
        <strong>
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
        </strong>
        <br>
        This report was generated electronically.
        <br>
        Generated on: {{ now()->format('d M Y, h:i A') }}
    </div>

</body>

</html>