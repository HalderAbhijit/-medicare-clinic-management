<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payment Receipt {{ $payment->receipt_number }}</title>

    <style>
    @page {
        size: A4 portrait;
        margin: 30px 35px;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        color: #333;
        font-size: 10px;
        line-height: 1.4;
        margin: 0;
    }

    .header {
        text-align: center;
        border-bottom: 2px solid #123B5D;
        padding-bottom: 10px;
    }

    .clinic-name {
        color: #123B5D;
        font-size: 21px;
        font-weight: bold;
    }

    .receipt-title {
        text-align: center;
        color: #123B5D;
        font-size: 19px;
        font-weight: bold;
        margin: 18px 0;
    }

    .section-title {
        color: #123B5D;
        font-weight: bold;
        margin-bottom: 8px;
        font-size: 11px;
    }

    .details {
        width: 100%;
        margin-bottom: 15px;
    }

    .details td {
        width: 50%;
        vertical-align: top;
        padding: 5px;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .payment-table th,
    .payment-table td {
        border: 1px solid #ddd;
        padding: 9px;
    }

    .payment-table th {
        background: #123B5D;
        color: white;
    }

    .text-right {
        text-align: right;
    }

    .total {
        color: #123B5D;
        font-size: 16px;
        font-weight: bold;
        margin-top: 15px;
    }

    .footer {
        margin-top: 35px;
        padding-top: 12px;
        border-top: 1px solid #ddd;
        text-align: center;
        color: #777;
    }
    </style>
</head>

<body>

    <div class="header">

        <div class="clinic-name">
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
        </div>

        <div>
            {{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}
        </div>

        <div>
            {{ $clinicSettings['address'] ?? '' }}
        </div>

        <div>
            Phone: {{ $clinicSettings['phone'] ?? '' }}
            | Email: {{ $clinicSettings['email'] ?? '' }}
        </div>

    </div>

    <div class="receipt-title">
        PAYMENT RECEIPT
    </div>

    <table class="details">
        <tr>
            <td>
                <div class="section-title">RECEIPT INFORMATION</div>

                <strong>Receipt Number:</strong><br>
                {{ $payment->receipt_number }}<br><br>

                <strong>Payment Reference:</strong><br>
                {{ $payment->payment_reference }}<br><br>

                <strong>Payment Date:</strong><br>
                {{ $payment->payment_date->format('d M Y') }}
            </td>

            <td>
                <div class="section-title">PATIENT INFORMATION</div>

                <strong>Name:</strong><br>
                {{ $payment->invoice->patient_name }}<br><br>

                <strong>Phone:</strong><br>
                {{ $payment->invoice->patient_phone }}<br><br>

                <strong>Invoice Number:</strong><br>
                {{ $payment->invoice->invoice_number }}
            </td>
        </tr>
    </table>

    <div class="section-title">PAYMENT DETAILS</div>

    <table class="payment-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    Payment received against invoice
                    {{ $payment->invoice->invoice_number }}
                </td>

                <td class="text-right">
                    {{ $payment->invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
                </td>
            </tr>

            <tr>
                <th class="text-right">Total Received</th>

                <th class="text-right">
                    {{ $payment->invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
                </th>
            </tr>
        </tbody>
    </table>

    <br><br>

    <strong>Payment Method:</strong>
    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}

    @if($payment->transaction_id)
    <br>
    <strong>Transaction ID:</strong>
    {{ $payment->transaction_id }}
    @endif

    <div class="text-right total">
        {{ $payment->invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
    </div>

    <div class="text-right">
        Amount Received
    </div>

    <div class="footer">
        <strong>Thank you for your payment!</strong>

        <p>
            This receipt confirms the payment received against the above invoice.
        </p>

        <p>
            Generated electronically by
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}.
        </p>
    </div>

</body>

</html>