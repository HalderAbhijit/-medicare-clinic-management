<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263746;
            line-height: 1.5;
        }

        .header {
            width: 100%;
            margin-bottom: 25px;
        }

        .header td {
            vertical-align: top;
        }

        .clinic-name {
            font-size: 23px;
            font-weight: bold;
            color: #123B5D;
        }

        .invoice-title {
            font-size: 26px;
            font-weight: bold;
            color: #123B5D;
            text-align: right;
        }

        .invoice-number {
            font-size: 13px;
            font-weight: bold;
            text-align: right;
        }

        .muted {
            color: #687887;
        }

        .divider {
            border-top: 1px solid #dce3e8;
            margin: 18px 0;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #123B5D;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .details {
            width: 100%;
            margin-bottom: 20px;
        }

        .details td {
            width: 50%;
            vertical-align: top;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .items th {
            background: #123B5D;
            color: #ffffff;
            padding: 10px 7px;
            text-align: left;
        }

        .items td {
            border: 1px solid #dce3e8;
            padding: 9px 7px;
        }

        .right {
            text-align: right !important;
        }

        .center {
            text-align: center !important;
        }

        .totals {
            width: 48%;
            margin-left: auto;
            margin-top: 20px;
        }

        .totals td {
            padding: 5px;
        }

        .grand-total {
            border-top: 2px solid #123B5D;
            font-size: 15px;
            font-weight: bold;
            color: #123B5D;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            background: #fff3cd;
            color: #856404;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 55px;
            padding-top: 15px;
            border-top: 1px solid #dce3e8;
            color: #687887;
        }
    </style>
</head>

<body>

    {{-- Clinic and Invoice Header --}}
    <table class="header">
        <tr>
            <td>
                <div class="clinic-name">
                    {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}
                </div>

                <div>{{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}</div>
                <div class="muted">{{ $clinicSettings['address'] ?? '' }}</div>
                <div class="muted">Phone: {{ $clinicSettings['phone'] ?? '' }}</div>
                <div class="muted">Email: {{ $clinicSettings['email'] ?? '' }}</div>
            </td>

            <td>
                <div class="invoice-title">INVOICE</div>

                <div class="invoice-number">
                    {{ $invoice->invoice_number }}
                </div>

                <div class="muted right">
                    Date: {{ $invoice->invoice_date->format('d M Y') }}
                </div>

                <div class="muted right">
                    Booking: {{ $invoice->appointment?->booking_reference ?? 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    {{-- Patient and Appointment Information --}}
    <table class="details">
        <tr>
            <td>
                <div class="section-title">Bill To</div>

                <strong>{{ $invoice->patient_name }}</strong><br>
                Phone: {{ $invoice->patient_phone }}<br>
                Email: {{ $invoice->patient_email ?? 'N/A' }}<br>
                Address: {{ $invoice->patient_address ?? 'N/A' }}<br>
                <span class="muted">
                    Patient Code: {{ $invoice->patient?->patient_code ?? 'N/A' }}
                </span>
            </td>

            <td>
                <div class="section-title">Appointment Details</div>

                Doctor:
                {{ $invoice->appointment?->doctor?->name ?? 'N/A' }}<br>

                Date:
                {{ $invoice->appointment?->appointment_date?->format('d M Y') ?? 'N/A' }}<br>

                Time:
                {{ $invoice->appointment?->appointment_time
    ? \Carbon\Carbon::parse($invoice->appointment->appointment_time)->format('h:i A')
    : 'N/A' }}<br>

                Booking Reference:
                {{ $invoice->appointment?->booking_reference ?? 'N/A' }}
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    {{-- Invoice Items --}}
    <div class="section-title">Invoice Items</div>

    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="center">Qty</th>
                <th class="right">Unit Price</th>
                <th class="right">Discount</th>
                <th class="right">Taxable</th>
                <th class="right">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->description }}</strong>

                        @if((float) $item->gst_rate > 0)
                            <br>
                            <span class="muted">
                                GST: {{ number_format((float) $item->gst_rate, 2) }}%
                            </span>
                        @endif
                    </td>

                    <td class="center">
                        {{ number_format((float) $item->quantity, 2) }}
                    </td>

                    <td class="right">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->unit_price, 2) }}
                    </td>

                    <td class="right">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->discount_amount, 2) }}
                    </td>

                    <td class="right">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $item->taxable_amount, 2) }}
                    </td>

                    <td class="right">
                        <strong>
                            {{ $invoice->currency_symbol }}{{ number_format((float) $item->total_amount, 2) }}
                        </strong>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Financial Summary --}}
    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="right">
                {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->subtotal, 2) }}
            </td>
        </tr>

        <tr>
            <td>Discount</td>
            <td class="right">
                {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->discount_amount, 2) }}
            </td>
        </tr>

        <tr>
            <td>Taxable Amount</td>
            <td class="right">
                {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->taxable_amount, 2) }}
            </td>
        </tr>

        @if($invoice->tax_mode === 'gst')

            @if((float) $invoice->cgst_amount > 0)
                <tr>
                    <td>CGST</td>
                    <td class="right">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->cgst_amount, 2) }}
                    </td>
                </tr>
            @endif

            @if((float) $invoice->sgst_amount > 0)
                <tr>
                    <td>SGST</td>
                    <td class="right">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->sgst_amount, 2) }}
                    </td>
                </tr>
            @endif

            @if((float) $invoice->igst_amount > 0)
                <tr>
                    <td>IGST</td>
                    <td class="right">
                        {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->igst_amount, 2) }}
                    </td>
                </tr>
            @endif

        @endif

        <tr class="grand-total">
            <td>Grand Total</td>
            <td class="right">
                {{ $invoice->currency_symbol }}{{ number_format((float) $invoice->total_amount, 2) }}
            </td>
        </tr>
    </table>

    <div style="margin-top: 30px;">
        <strong>Invoice Status:</strong>
        {{ ucfirst($invoice->status) }}
        &nbsp;&nbsp;

        <strong>Payment Status:</strong>
        {{ ucfirst(str_replace('_', ' ', $invoice->payment_status)) }}
    </div>

    {{-- Payment History --}}
    @if($invoice->payments->isNotEmpty())
        <div class="divider"></div>

        <div class="section-title">Payment History</div>

        <table class="items">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th class="right">Amount</th>
                </tr>
            </thead>

            <tbody>
                @foreach($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_reference }}</td>
                        <td>{{ $payment->payment_date->format('d M Y') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td>{{ ucfirst($payment->status) }}</td>
                        <td class="right">
                            {{ $invoice->currency_symbol }}{{ number_format((float) $payment->amount, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($invoice->notes)
        <div style="margin-top: 20px;">
            <strong>Notes:</strong> {{ $invoice->notes }}
        </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <strong>
            Thank you for choosing
            {{ $clinicSettings['clinic_name'] ?? 'MediCare Clinic' }}.
        </strong>

        <p>{{ $clinicSettings['tagline'] ?? 'Your Health, Our Priority' }}</p>

        <small>This invoice was generated electronically.</small>
    </div>

</body>

</html>