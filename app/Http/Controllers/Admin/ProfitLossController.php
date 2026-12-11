<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ClinicSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ProfitLossReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ProfitLossController extends Controller
{
    public function index(Request $request)
    {
        // Validate reporting dates.
        $validated = $request->validate([
            'date_from' => ['nullable', 'required_with:date_to', 'date'],
            'date_to' => [
                'nullable',
                'required_with:date_from',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        // Default reporting period: current month.
        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? today()->toDateString();

        // Revenue: completed payments against issued invoices.
        $revenueQuery = Payment::query()
            ->where('payments.status', 'completed')
            ->whereHas('invoice', function ($query) {
                $query->where('status', 'issued');
            })
            ->whereBetween('payment_date', [$dateFrom, $dateTo]);

        $totalRevenue = (float) (clone $revenueQuery)->sum('amount');

        $totalPayments = (clone $revenueQuery)->count();

        // Revenue breakdown by payment method.
        $revenueByMethod = (clone $revenueQuery)
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as payment_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();

        // Expenses: paid expenses only.
        $expenseQuery = Expense::query()
            ->where('status', 'paid')
            ->whereBetween('expense_date', [$dateFrom, $dateTo]);

        $totalExpenses = (float) (clone $expenseQuery)->sum('amount');

        $totalExpenseRecords = (clone $expenseQuery)->count();

        // Expense breakdown by category.
        $expensesByCategory = (clone $expenseQuery)
            ->select(
                'category',
                DB::raw('COUNT(*) as expense_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // Net operating profit or loss.
        $netProfitLoss = $totalRevenue - $totalExpenses;

        // Outstanding balance across all issued invoices.
        $issuedInvoices = Invoice::query()
            ->where('status', 'issued')
            ->withSum([
                'payments as completed_payments_total' => function ($query) {
                    $query->where('status', 'completed');
                }
            ], 'amount')
            ->get(['id', 'total_amount']);

        $outstandingAmount = (float) $issuedInvoices->sum(
            fn($invoice) => max(
                0,
                (float) $invoice->total_amount -
                (float) ($invoice->completed_payments_total ?? 0)
            )
        );


        // Monthly Profit & Loss Trend: last six calendar months.
        $trendStart = now()->startOfMonth()->subMonths(5);
        $trendEnd = now()->endOfMonth();

        // Monthly revenue from completed payments against issued invoices.
        $monthlyRevenue = Payment::query()
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->where('payments.status', 'completed')
            ->where('invoices.status', 'issued')
            ->whereBetween('payments.payment_date', [
                $trendStart->toDateString(),
                $trendEnd->toDateString(),
            ])
            ->selectRaw("
                DATE_FORMAT(payments.payment_date, '%Y-%m') as month_key,
                SUM(payments.amount) as total
            ")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        // Monthly paid expenses.
        $monthlyExpenses = Expense::query()
            ->where('status', 'paid')
            ->whereBetween('expense_date', [
                $trendStart->toDateString(),
                $trendEnd->toDateString(),
            ])
            ->selectRaw("
                DATE_FORMAT(expense_date, '%Y-%m') as month_key,
                SUM(amount) as total
            ")
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        // Combine revenue and expenses for each month.
        $monthlyTrend = collect(range(0, 5))->map(function ($offset) use ($monthlyRevenue, $monthlyExpenses) {
            $month = now()->startOfMonth()->subMonths(5 - $offset);
            $monthKey = $month->format('Y-m');

            $revenue = (float) ($monthlyRevenue[$monthKey] ?? 0);
            $expenses = (float) ($monthlyExpenses[$monthKey] ?? 0);

            return [
                'month' => $month->format('M Y'),
                'revenue' => $revenue,
                'expenses' => $expenses,
                'net' => $revenue - $expenses,
            ];
        });


        // Pass financial information to the dashboard.
        return view('admin.profit-loss.index', compact(
            'dateFrom',
            'dateTo',
            'totalRevenue',
            'totalPayments',
            'revenueByMethod',
            'totalExpenses',
            'totalExpenseRecords',
            'expensesByCategory',
            'netProfitLoss',
            'outstandingAmount',
            'monthlyTrend'
        ));
    }


    public function downloadPdf(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => [
                'required',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $dateFrom = $validated['date_from'];
        $dateTo = $validated['date_to'];

        // Revenue from completed payments against issued invoices.
        $revenueByMethod = Payment::query()
            ->where('status', 'completed')
            ->whereHas('invoice', function ($query) {
                $query->where('status', 'issued');
            })
            ->whereBetween('payment_date', [$dateFrom, $dateTo])
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as payment_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();

        $totalRevenue = (float) Payment::query()
            ->where('status', 'completed')
            ->whereHas('invoice', function ($query) {
                $query->where('status', 'issued');
            })
            ->whereBetween('payment_date', [$dateFrom, $dateTo])
            ->sum('amount');

        // Paid expenses during the reporting period.
        $expenseQuery = Expense::query()
            ->where('status', 'paid')
            ->whereBetween('expense_date', [$dateFrom, $dateTo]);

        $totalExpenses = (float) (clone $expenseQuery)->sum('amount');

        // Expense category breakdown.
        $expensesByCategory = (clone $expenseQuery)
            ->select(
                'category',
                DB::raw('COUNT(*) as expense_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // Net operating profit or loss.
        $netProfitLoss = $totalRevenue - $totalExpenses;

        // Outstanding balance across all issued invoices.
        $issuedInvoices = Invoice::query()
            ->where('status', 'issued')
            ->withSum([
                'payments as completed_payments_total' => function ($query) {
                    $query->where('status', 'completed');
                }
            ], 'amount')
            ->get(['id', 'total_amount']);

        $outstandingAmount = (float) $issuedInvoices->sum(
            fn($invoice) => max(
                0,
                (float) $invoice->total_amount -
                (float) ($invoice->completed_payments_total ?? 0)
            )
        );

        // Prepare report data.
        $report = [
            'from' => $dateFrom,
            'to' => $dateTo,
            'revenue' => $totalRevenue,
            'expenses' => $totalExpenses,
            'net_profit_loss' => $netProfitLoss,
            'outstanding' => $outstandingAmount,
            'revenue_by_method' => $revenueByMethod,
            'expenses_by_category' => $expensesByCategory,
        ];

        // Clinic information.
        $clinicSettings = ClinicSetting::pluck('value', 'key');

        // Generate PDF.
        $pdf = Pdf::loadView(
            'admin.profit-loss.report-pdf',
            compact('report', 'clinicSettings')
        )->setPaper('a4', 'portrait');

        $filename = 'profit-loss-' . $dateFrom . '-to-' . $dateTo . '.pdf';

        return $pdf->download($filename);
    }


    public function downloadExcel(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => [
                'required',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $dateFrom = $validated['date_from'];
        $dateTo = $validated['date_to'];

        $revenueQuery = Payment::query()
            ->where('payments.status', 'completed')
            ->whereHas('invoice', function ($query) {
                $query->where('status', 'issued');
            })
            ->whereBetween('payment_date', [$dateFrom, $dateTo]);

        $totalRevenue = (float) (clone $revenueQuery)->sum('amount');

        $revenueByMethod = (clone $revenueQuery)
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as payment_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();

        $expenseQuery = Expense::query()
            ->where('status', 'paid')
            ->whereBetween('expense_date', [$dateFrom, $dateTo]);

        $totalExpenses = (float) (clone $expenseQuery)->sum('amount');

        $expensesByCategory = (clone $expenseQuery)
            ->select(
                'category',
                DB::raw('COUNT(*) as expense_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        $issuedInvoices = Invoice::query()
            ->where('status', 'issued')
            ->withSum([
                'payments as completed_payments_total' => function ($query) {
                    $query->where('status', 'completed');
                }
            ], 'amount')
            ->get(['id', 'total_amount']);

        $outstandingAmount = (float) $issuedInvoices->sum(
            fn($invoice) => max(
                0,
                (float) $invoice->total_amount -
                (float) ($invoice->completed_payments_total ?? 0)
            )
        );

        $report = [
            'from' => $dateFrom,
            'to' => $dateTo,
            'revenue' => $totalRevenue,
            'expenses' => $totalExpenses,
            'net_profit_loss' => $totalRevenue - $totalExpenses,
            'outstanding' => $outstandingAmount,
            'revenue_by_method' => $revenueByMethod,
            'expenses_by_category' => $expensesByCategory,
        ];

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        return Excel::download(
            new ProfitLossReportExport($report, $clinicSettings),
            "profit-loss-{$dateFrom}-to-{$dateTo}.xlsx"
        );
    }


}