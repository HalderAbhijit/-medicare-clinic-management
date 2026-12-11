<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\View\View;
use App\Models\ClinicSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Exports\FinancialReportExport;
use Maatwebsite\Excel\Facades\Excel;

class BillingController extends Controller
{

    public function index(Request $request): View
    {
        // Dashboard statistics: exclude cancelled invoices.
        $invoices = Invoice::where('status', 'issued');

        $totalInvoices = (clone $invoices)->count();

        $totalInvoiced = (clone $invoices)->sum('total_amount');

        // Cancelled invoice statistics (kept separate from active financial totals).
        $totalCancelledInvoices = Invoice::where('status', 'cancelled')->count();

        $totalCancelledAmount = Invoice::where('status', 'cancelled')
            ->sum('total_amount');

        $totalCollected = Payment::whereHas('invoice', function ($query) {
            $query->where('status', 'issued');
        })
            ->where('status', 'completed')
            ->sum('amount');

        // Date-based collection reports.
// Only completed payments against issued invoices are included.

        $today = now()->toDateString();

        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $yearStart = now()->startOfYear()->toDateString();
        $yearEnd = now()->endOfYear()->toDateString();

        $todayCollection = Payment::whereHas('invoice', function ($query) {
            $query->where('status', 'issued');
        })
            ->where('status', 'completed')
            ->whereDate('payment_date', $today)
            ->sum('amount');

        $monthlyCollection = Payment::whereHas('invoice', function ($query) {
            $query->where('status', 'issued');
        })
            ->where('status', 'completed')
            ->whereBetween('payment_date', [$monthStart, $monthEnd])
            ->sum('amount');

        $yearlyCollection = Payment::whereHas('invoice', function ($query) {
            $query->where('status', 'issued');
        })
            ->where('status', 'completed')
            ->whereBetween('payment_date', [$yearStart, $yearEnd])
            ->sum('amount');


        // Six-month collection trend (current month + previous five months).

        $trendStart = now()->subMonths(5)->startOfMonth()->toDateString();
        $trendEnd = now()->endOfMonth()->toDateString();

        $trendTotals = Payment::whereHas('invoice', function ($query) {
            $query->where('status', 'issued');
        })
            ->where('status', 'completed')
            ->whereBetween('payment_date', [$trendStart, $trendEnd])
            ->selectRaw("DATE_FORMAT(payment_date, '%Y-%m') as month_key, SUM(amount) as total")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        $collectionTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($trendTotals) {
            $month = now()->subMonths($monthsAgo);
            $monthKey = $month->format('Y-m');

            return [
                'month' => $month->format('M Y'),
                'total' => (float) ($trendTotals[$monthKey] ?? 0),
            ];
        })->values();


        // Calculate outstanding balance separately for each issued invoice.
// Only completed payments are counted. Reversed payments are excluded.
        $totalOutstanding = (clone $invoices)
            ->withSum([
                'payments as completed_payments_total' => function ($query) {
                    $query->where('status', 'completed');
                }
            ], 'amount')
            ->get(['id', 'total_amount'])
            ->sum(function ($invoice) {
                $paid = (float) ($invoice->completed_payments_total ?? 0);

                return max(
                    0,
                    round((float) $invoice->total_amount - $paid, 2)
                );
            });

        $paidInvoices = (clone $invoices)
            ->where('payment_status', 'paid')
            ->count();

        $partiallyPaidInvoices = (clone $invoices)
            ->where('payment_status', 'partially_paid')
            ->count();

        $unpaidInvoices = (clone $invoices)
            ->where('payment_status', 'unpaid')
            ->count();

        // Validate invoice filters.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'payment_status' => ['nullable', 'in:unpaid,partially_paid,paid'],
            'invoice_status' => ['nullable', 'in:issued,cancelled'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);


        // Custom financial report date range.
        $reportFilters = $request->validate([
            'report_from' => ['nullable', 'date', 'required_with:report_to'],
            'report_to' => ['nullable', 'date', 'required_with:report_from', 'after_or_equal:report_from'],
        ]);

        $customReport = null;

        if (!empty($reportFilters['report_from']) && !empty($reportFilters['report_to'])) {

            $reportFrom = $reportFilters['report_from'];
            $reportTo = $reportFilters['report_to'];

            // Issued invoices within the selected period.
            $periodInvoices = Invoice::where('status', 'issued')
                ->whereBetween('invoice_date', [$reportFrom, $reportTo]);

            $reportInvoiceCount = (clone $periodInvoices)->count();

            $reportInvoiced = (clone $periodInvoices)->sum('total_amount');

            // Outstanding balance on invoices issued in this period.
            // All completed payments are considered, regardless of payment date.
            $reportOutstanding = (clone $periodInvoices)
                ->withSum([
                    'payments as completed_payments_total' => function ($query) {
                        $query->where('status', 'completed');
                    }
                ], 'amount')
                ->get(['id', 'total_amount'])
                ->sum(function ($invoice) {
                    return max(
                        0,
                        round(
                            (float) $invoice->total_amount -
                            (float) ($invoice->completed_payments_total ?? 0),
                            2
                        )
                    );
                });

            // Payments received during the selected period.
            $periodPayments = Payment::whereHas('invoice', function ($query) {
                $query->where('status', 'issued');
            })
                ->where('status', 'completed')
                ->whereBetween('payment_date', [$reportFrom, $reportTo]);

            $reportCollected = (clone $periodPayments)->sum('amount');

            $reportPaymentCount = (clone $periodPayments)->count();

            $reportUniquePatients = Payment::whereHas('invoice', function ($query) {
                $query->where('invoices.status', 'issued');
            })
                ->where('payments.status', 'completed')
                ->whereBetween('payments.payment_date', [$reportFrom, $reportTo])
                ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
                ->distinct()
                ->count('invoices.patient_id');

            $customReport = [
                'from' => $reportFrom,
                'to' => $reportTo,
                'invoice_count' => $reportInvoiceCount,
                'invoiced' => (float) $reportInvoiced,
                'collected' => (float) $reportCollected,
                'outstanding' => (float) $reportOutstanding,
                'payment_count' => $reportPaymentCount,
                'unique_patients' => $reportUniquePatients,
            ];
        }


        // Build invoice listing query.
        $invoiceQuery = Invoice::with(['patient', 'appointment'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('patient_name', 'like', "%{$search}%")
                        ->orWhere('patient_phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['payment_status'] ?? null, function ($query, $status) {
                $query->where('payment_status', $status);
            })
            ->when($filters['invoice_status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($filters['date_from'] ?? null, function ($query, $date) {
                $query->whereDate('invoice_date', '>=', $date);
            })
            ->when($filters['date_to'] ?? null, function ($query, $date) {
                $query->whereDate('invoice_date', '<=', $date);
            });

        // Default listing: issued invoices only.
        if (empty($filters['invoice_status'])) {
            $invoiceQuery->where('status', 'issued');
        }

        // Paginate results and preserve filter parameters.
        $recentInvoices = $invoiceQuery
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.billing.index', compact(
            'totalInvoices',
            'totalInvoiced',
            'totalCollected',
            'totalOutstanding',
            'paidInvoices',
            'partiallyPaidInvoices',
            'unpaidInvoices',
            'recentInvoices',
            'filters',
            'totalCancelledInvoices',
            'totalCancelledAmount',
            'todayCollection',
            'monthlyCollection',
            'yearlyCollection',
            'collectionTrend',
            'reportFilters',
            'customReport'
        ));
    }


    public function show(Invoice $invoice): View
    {
        $invoice->load([
            'patient',
            'appointment.doctor',
            'items',
            'payments.reversedBy',
            'cancelledBy',
        ]);

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        return view('admin.billing.show', compact(
            'invoice',
            'clinicSettings'
        ));
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load([
            'patient',
            'appointment.doctor',
            'items',
            'payments',
        ]);

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        $pdf = Pdf::loadView('admin.billing.pdf', compact(
            'invoice',
            'clinicSettings'
        ))->setPaper('a4', 'portrait');

        return $pdf->download(
            $invoice->invoice_number . '.pdf'
        );
    }


    public function downloadFinancialReportPdf(Request $request)
    {
        $validated = $request->validate([
            'report_from' => ['required', 'date'],
            'report_to' => [
                'required',
                'date',
                'after_or_equal:report_from',
            ],
        ]);

        $reportFrom = $validated['report_from'];
        $reportTo = $validated['report_to'];

        // Invoices issued during the selected period.
        $periodInvoices = Invoice::where('status', 'issued')
            ->whereBetween('invoice_date', [$reportFrom, $reportTo]);

        $reportInvoiceCount = (clone $periodInvoices)->count();

        $reportInvoiced = (clone $periodInvoices)
            ->sum('total_amount');

        // Outstanding balance on those invoices.
        $reportOutstanding = (clone $periodInvoices)
            ->withSum([
                'payments as completed_payments_total' => function ($query) {
                    $query->where('payments.status', 'completed');
                }
            ], 'amount')
            ->get(['id', 'total_amount'])
            ->sum(function ($invoice) {
                return max(
                    0,
                    round(
                        (float) $invoice->total_amount -
                        (float) ($invoice->completed_payments_total ?? 0),
                        2
                    )
                );
            });

        // Completed payments received during the selected period.
        $periodPayments = Payment::whereHas('invoice', function ($query) {
            $query->where('invoices.status', 'issued');
        })
            ->where('payments.status', 'completed')
            ->whereBetween('payments.payment_date', [$reportFrom, $reportTo]);

        $reportCollected = (clone $periodPayments)->sum('amount');

        $reportPaymentCount = (clone $periodPayments)->count();

        // Count unique patients who made completed payments.
        $reportUniquePatients = Payment::whereHas('invoice', function ($query) {
            $query->where('invoices.status', 'issued');
        })
            ->where('payments.status', 'completed')
            ->whereBetween('payments.payment_date', [$reportFrom, $reportTo])
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->distinct()
            ->count('invoices.patient_id');

        $report = [
            'from' => $reportFrom,
            'to' => $reportTo,
            'invoice_count' => $reportInvoiceCount,
            'invoiced' => (float) $reportInvoiced,
            'collected' => (float) $reportCollected,
            'outstanding' => (float) $reportOutstanding,
            'payment_count' => $reportPaymentCount,
            'unique_patients' => $reportUniquePatients,
        ];

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        $pdf = Pdf::loadView('admin.billing.report-pdf', compact(
            'report',
            'clinicSettings'
        ))->setPaper('a4', 'portrait');

        return $pdf->download(
            'financial-report-' . $reportFrom . '-to-' . $reportTo . '.pdf'
        );
    }

    public function downloadFinancialReportExcel(Request $request)
    {
        $validated = $request->validate([
            'report_from' => ['required', 'date'],
            'report_to' => [
                'required',
                'date',
                'after_or_equal:report_from',
            ],
        ]);

        $reportFrom = $validated['report_from'];
        $reportTo = $validated['report_to'];

        return Excel::download(
            new FinancialReportExport($reportFrom, $reportTo),
            'financial-report-' . $reportFrom . '-to-' . $reportTo . '.xlsx'
        );
    }


    public function cancel(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($invoice, $validated) {

            $lockedInvoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status !== 'issued') {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'This invoice has already been cancelled.',
                ]);
            }

            // Completed payments must be reversed before cancellation.
            $hasCompletedPayments = Payment::where('invoice_id', $lockedInvoice->id)
                ->where('status', 'completed')
                ->exists();

            if ($hasCompletedPayments) {
                throw ValidationException::withMessages([
                    'cancellation_reason' =>
                        'This invoice cannot be cancelled while completed payments exist. Reverse all completed payments first.',
                ]);
            }

            $lockedInvoice->update([
                'status' => 'cancelled',
                'cancellation_reason' => $validated['cancellation_reason'],
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id(),
            ]);

        }, 3);

        return redirect()
            ->route('admin.billing.show', $invoice)
            ->with('success', 'Invoice cancelled successfully.');
    }

}