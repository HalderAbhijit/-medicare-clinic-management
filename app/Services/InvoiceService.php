<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ClinicSetting;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use Illuminate\Support\Str;

class InvoiceService
{
    public function createForAppointment(
        Appointment $appointment,
        Patient $patient
    ): Invoice {

        // Load the service associated with this appointment.
        $appointment->loadMissing('service');

        $service = $appointment->service;

        if (!$service) {
            throw new \RuntimeException(
                'Cannot generate invoice: appointment service not found.'
            );
        }

        // Read current clinic billing and tax settings.
        $settings = ClinicSetting::pluck('value', 'key');

        $taxMode = $settings->get('tax_mode', 'none');
        $gstRate = $taxMode === 'gst'
            ? (float) $settings->get('gst_rate', 0)
            : 0;

        $gstType = $settings->get('gst_type', 'intra_state');

        // Snapshot the service fee at the time of invoice generation.
        $unitPrice = round((float) $service->consultation_fee, 2);
        $quantity = 1;
        $subtotal = round($unitPrice * $quantity, 2);

        $discountAmount = 0;
        $taxableAmount = round($subtotal - $discountAmount, 2);

        // Calculate GST.
        $taxAmount = 0;
        $cgstAmount = 0;
        $sgstAmount = 0;
        $igstAmount = 0;

        if ($taxMode === 'gst' && $gstRate > 0) {

            $taxAmount = round(
                $taxableAmount * $gstRate / 100,
                2
            );

            if ($gstType === 'inter_state') {

                $igstAmount = $taxAmount;

            } else {

                $cgstAmount = round($taxAmount / 2, 2);
                $sgstAmount = round(
                    $taxAmount - $cgstAmount,
                    2
                );
            }
        }

        $totalAmount = round(
            $taxableAmount + $taxAmount,
            2
        );

        // Generate a temporary unique number first.
        $invoice = Invoice::create([
            'invoice_number' => 'TMP-' . Str::upper(Str::random(20)),
            'appointment_id' => $appointment->id,
            'patient_id' => $patient->id,

            // Patient information snapshot.
            'patient_name' => $patient->name,
            'patient_phone' => $patient->phone,
            'patient_email' => $patient->email,
            'patient_address' => $patient->address,

            'invoice_date' => today(),
            'issued_at' => now(),

            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'taxable_amount' => $taxableAmount,

            'tax_mode' => $taxMode,
            'gst_rate' => $gstRate,

            'cgst_amount' => $cgstAmount,
            'sgst_amount' => $sgstAmount,
            'igst_amount' => $igstAmount,
            'tax_amount' => $taxAmount,

            'total_amount' => $totalAmount,

            'currency' => $settings->get('currency', 'INR'),
            'currency_symbol' => $settings->get('currency_symbol', '₹'),

            'status' => 'issued',
            'payment_status' => 'unpaid',
        ]);

        // Store the service details as an invoice line item.
        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'service_id' => $service->id,
            'description' => $service->name,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount_amount' => $discountAmount,
            'taxable_amount' => $taxableAmount,
            'gst_rate' => $gstRate,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ]);

        // Replace the temporary number with the permanent invoice number.
        $invoice->update([
            'invoice_number' => 'INV-' . now()->format('Y') . '-' .
                str_pad($invoice->id, 6, '0', STR_PAD_LEFT),
        ]);

        return $invoice->load('items');
    }
}