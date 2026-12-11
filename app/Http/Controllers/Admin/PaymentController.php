<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'payment_method' => [
                'required',
                'in:cash,upi,card,bank_transfer,other'
            ],
            'transaction_id' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($invoice, $validated) {

            // Lock the invoice to prevent simultaneous overpayments.
            $lockedInvoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status !== 'issued') {
                throw ValidationException::withMessages([
                    'amount' => 'Payments cannot be recorded against a cancelled invoice.',
                ]);
            }

            // Calculate the remaining balance using completed payments only.
            $paidAmount = (float) Payment::where('invoice_id', $lockedInvoice->id)
                ->where('status', 'completed')
                ->sum('amount');

            $totalAmount = (float) $lockedInvoice->total_amount;

            $remainingAmount = round($totalAmount - $paidAmount, 2);

            $paymentAmount = round((float) $validated['amount'], 2);

            if ($remainingAmount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'This invoice has already been fully paid.',
                ]);
            }

            if ($paymentAmount > $remainingAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment cannot exceed the remaining balance of ₹'
                        . number_format($remainingAmount, 2) . '.',
                ]);
            }

            // Create a temporary unique reference.
            $payment = Payment::create([
                'invoice_id' => $lockedInvoice->id,
                'payment_reference' => 'TMP-' . Str::uuid(),
                'payment_date' => $validated['payment_date'],
                'amount' => $paymentAmount,
                'payment_method' => $validated['payment_method'],
                'transaction_id' => $validated['transaction_id'] ?? null,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
                'recorded_at' => now(),
            ]);

            // Generate the permanent payment reference.
            $payment->update([
                'payment_reference' => 'PAY-' . now()->format('Y') . '-' .
                    str_pad($payment->id, 6, '0', STR_PAD_LEFT),

                'receipt_number' => 'REC-' . now()->format('Y') . '-' .
                    str_pad($payment->id, 6, '0', STR_PAD_LEFT),
            ]);

            // Recalculate payment status.
            $newPaidAmount = round($paidAmount + $paymentAmount, 2);

            $paymentStatus = $newPaidAmount >= $totalAmount
                ? 'paid'
                : 'partially_paid';

            $lockedInvoice->update([
                'payment_status' => $paymentStatus,
            ]);

        }, 3);

        return redirect()
            ->route('admin.billing.show', $invoice)
            ->with('success', 'Payment recorded successfully.');
    }


    public function reverse(Request $request, Invoice $invoice, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'reversal_reason' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        DB::transaction(function () use ($invoice, $payment, $validated) {

            $lockedInvoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPayment = Payment::whereKey($payment->id)
                ->where('invoice_id', $lockedInvoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status !== 'issued') {
                throw ValidationException::withMessages([
                    'reversal_reason' => 'Payments on cancelled invoices cannot be reversed.',
                ]);
            }

            if ($lockedPayment->status !== 'completed') {
                throw ValidationException::withMessages([
                    'reversal_reason' => 'This payment has already been reversed or is not eligible for reversal.',
                ]);
            }

            $lockedPayment->update([
                'status' => 'reversed',
                'reversed_at' => now(),
                'reversal_reason' => $validated['reversal_reason'],
                'reversed_by' => Auth::id(),
            ]);

            $totalPaid = (float) Payment::where('invoice_id', $lockedInvoice->id)
                ->where('status', 'completed')
                ->sum('amount');

            $totalAmount = (float) $lockedInvoice->total_amount;

            if ($totalPaid <= 0) {
                $paymentStatus = 'unpaid';
            } elseif ($totalPaid >= $totalAmount) {
                $paymentStatus = 'paid';
            } else {
                $paymentStatus = 'partially_paid';
            }

            $lockedInvoice->update([
                'payment_status' => $paymentStatus,
            ]);

        }, 3);

        return redirect()
            ->route('admin.billing.show', $invoice)
            ->with('success', 'Payment reversed successfully. The invoice balance has been updated.');
    }

}