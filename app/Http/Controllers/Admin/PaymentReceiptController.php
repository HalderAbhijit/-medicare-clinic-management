<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ClinicSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Illuminate\Http\Response;

class PaymentReceiptController extends Controller
{
    public function show(Payment $payment): View
    {
        $payment->load([
            'invoice.patient',
            'invoice.appointment.doctor',
        ]);

        if ($payment->status !== 'completed' || !$payment->receipt_number) {
            abort(404, 'A valid receipt is not available for this payment.');
        }

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        return view('admin.billing.receipt', compact(
            'payment',
            'clinicSettings'
        ));
    }

    public function downloadPdf(Payment $payment): Response
    {
        $payment->load([
            'invoice.patient',
            'invoice.appointment.doctor',
        ]);

        if ($payment->status !== 'completed' || !$payment->receipt_number) {
            abort(404, 'A valid receipt is not available for this payment.');
        }

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        $pdf = Pdf::loadView('admin.billing.receipt-pdf', compact(
            'payment',
            'clinicSettings'
        ))->setPaper('a4', 'portrait');

        return $pdf->download(
            $payment->receipt_number . '.pdf'
        );
    }
}