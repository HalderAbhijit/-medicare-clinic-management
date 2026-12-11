<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\ClinicSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ExpenseReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseController extends Controller
{
    /**
     * Available expense categories.
     */
    private const CATEGORIES = [
        'Rent',
        'Salaries',
        'Utilities',
        'Medical Supplies',
        'Equipment',
        'Maintenance',
        'Marketing',
        'Internet & Telephone',
        'Transportation',
        'Miscellaneous',
    ];

    /**
     * Available payment methods.
     */
    private const PAYMENT_METHODS = [
        'cash',
        'upi',
        'card',
        'bank_transfer',
        'cheque',
        'other',
    ];

    /**
     * Available expense statuses.
     */
    private const STATUSES = [
        'paid',
        'pending',
    ];


    public function index(Request $request)
    {
        $query = Expense::query();

        // Search expenses.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('expense_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('vendor_name', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        // Category filter.
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Payment status filter.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date filters.
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        // Summary statistics.
        $totalExpenses = Expense::count();

        $totalAmount = Expense::where('status', 'paid')
            ->sum('amount');

        $pendingAmount = Expense::where('status', 'pending')
            ->sum('amount');

        $todayExpenses = Expense::whereDate(
            'expense_date',
            today()
        )->where('status', 'paid')->sum('amount');

        $monthlyExpenses = Expense::whereMonth(
            'expense_date',
            now()->month
        )->whereYear(
                'expense_date',
                now()->year
            )->where('status', 'paid')->sum('amount');

        // Category-wise expense analysis (paid expenses only).
        $categoryExpenses = Expense::query()
            ->where('status', 'paid')
            ->select(
                'category',
                DB::raw('SUM(amount) as total_amount'),
                DB::raw('COUNT(*) as expense_count')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // Monthly expense trend for the last six months.
        $monthlyExpenseTrend = collect(range(5, 0))
            ->map(function ($monthsAgo) {
                $month = now()->startOfMonth()->subMonths($monthsAgo);

                $amount = Expense::where('status', 'paid')
                    ->whereYear('expense_date', $month->year)
                    ->whereMonth('expense_date', $month->month)
                    ->sum('amount');

                return [
                    'month' => $month->format('M Y'),
                    'amount' => (float) $amount,
                ];
            });

        $maxMonthlyExpense = max(
            1,
            (float) $monthlyExpenseTrend->max('amount')
        );

        $totalSixMonthExpenses = (float) $monthlyExpenseTrend->sum('amount');


        // Custom date-range financial expense report.
        $reportFilters = $request->validate([
            'report_from' => ['nullable', 'required_with:report_to', 'date'],
            'report_to' => [
                'nullable',
                'required_with:report_from',
                'date',
                'after_or_equal:report_from',
            ],
        ]);

        $expenseReport = null;

        if (
            !empty($reportFilters['report_from']) &&
            !empty($reportFilters['report_to'])
        ) {

            $reportQuery = Expense::query()
                ->whereBetween('expense_date', [
                    $reportFilters['report_from'],
                    $reportFilters['report_to'],
                ]);

            $expenseReport = [
                'from' => $reportFilters['report_from'],
                'to' => $reportFilters['report_to'],

                'total_records' => (clone $reportQuery)->count(),

                'paid_count' => (clone $reportQuery)
                    ->where('status', 'paid')
                    ->count(),

                'pending_count' => (clone $reportQuery)
                    ->where('status', 'pending')
                    ->count(),

                'paid_amount' => (float) (clone $reportQuery)
                    ->where('status', 'paid')
                    ->sum('amount'),

                'pending_amount' => (float) (clone $reportQuery)
                    ->where('status', 'pending')
                    ->sum('amount'),

                'category_breakdown' => (clone $reportQuery)
                    ->where('status', 'paid')
                    ->select(
                        'category',
                        DB::raw('COUNT(*) as expense_count'),
                        DB::raw('SUM(amount) as total_amount')
                    )
                    ->groupBy('category')
                    ->orderByDesc('total_amount')
                    ->get(),
            ];
        }


        // Paginated expense records.
        $expenses = $query
            ->with('creator')
            ->latest('expense_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = self::CATEGORIES;

        return view('admin.expenses.index', compact(
            'expenses',
            'categories',
            'totalExpenses',
            'totalAmount',
            'pendingAmount',
            'todayExpenses',
            'monthlyExpenses',
            'categoryExpenses',
            'monthlyExpenseTrend',
            'maxMonthlyExpense',
            'totalSixMonthExpenses',
            'reportFilters',
            'expenseReport',
        ));
    }


    public function create()
    {
        $categories = self::CATEGORIES;
        $paymentMethods = self::PAYMENT_METHODS;

        return view('admin.expenses.create', compact(
            'categories',
            'paymentMethods'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                Rule::in(self::CATEGORIES),
            ],
            'title' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'payment_method' => [
                'required',
                Rule::in(self::PAYMENT_METHODS),
            ],
            'vendor_name' => ['nullable', 'string', 'max:150'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'receipt' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        return DB::transaction(function () use ($request, $validated) {

            $receiptPath = null;

            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')
                    ->store('expenses/receipts', 'public');
            }

            $expense = Expense::create([
                'expense_code' => 'TEMP-' . uniqid(),
                'category' => $validated['category'],
                'title' => $validated['title'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
                'payment_method' => $validated['payment_method'],
                'vendor_name' => $validated['vendor_name'] ?? null,
                'reference_number' => $validated['reference_number'] ?? null,
                'description' => $validated['description'] ?? null,
                'receipt_path' => $receiptPath,
                'status' => $validated['status'],
                'created_by' => Auth::id(),
            ]);

            $expenseCode = 'EXP-' . now()->format('Y') . '-' .
                str_pad($expense->id, 6, '0', STR_PAD_LEFT);

            $expense->update([
                'expense_code' => $expenseCode,
            ]);

            return redirect()
                ->route('admin.expenses.show', $expense)
                ->with('success', 'Expense recorded successfully.');
        });
    }

    public function show(Expense $expense)
    {
        $expense->load('creator');

        return view('admin.expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $categories = self::CATEGORIES;
        $paymentMethods = self::PAYMENT_METHODS;
        $statuses = self::STATUSES;

        return view('admin.expenses.edit', compact(
            'expense',
            'categories',
            'paymentMethods',
            'statuses'
        ));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                Rule::in(self::CATEGORIES),
            ],
            'title' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'payment_method' => [
                'required',
                Rule::in(self::PAYMENT_METHODS),
            ],
            'vendor_name' => ['nullable', 'string', 'max:150'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'receipt' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        $newReceiptPath = null;

        if ($request->hasFile('receipt')) {
            $newReceiptPath = $request->file('receipt')
                ->store('expenses/receipts', 'public');
        }

        $oldReceiptPath = $expense->receipt_path;

        $expense->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'payment_method' => $validated['payment_method'],
            'vendor_name' => $validated['vendor_name'] ?? null,
            'reference_number' => $validated['reference_number'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'receipt_path' => $newReceiptPath ?? $oldReceiptPath,
        ]);


        if ($newReceiptPath && $oldReceiptPath) {
            Storage::disk('public')->delete($oldReceiptPath);
        }

        return redirect()
            ->route('admin.expenses.show', $expense)
            ->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense deleted successfully.');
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

        $reportQuery = Expense::query()
            ->whereBetween('expense_date', [$reportFrom, $reportTo]);

        $report = [
            'from' => $reportFrom,
            'to' => $reportTo,

            'total_records' => (clone $reportQuery)->count(),

            'paid_count' => (clone $reportQuery)
                ->where('status', 'paid')
                ->count(),

            'pending_count' => (clone $reportQuery)
                ->where('status', 'pending')
                ->count(),

            'paid_amount' => (float) (clone $reportQuery)
                ->where('status', 'paid')
                ->sum('amount'),

            'pending_amount' => (float) (clone $reportQuery)
                ->where('status', 'pending')
                ->sum('amount'),

            'category_breakdown' => (clone $reportQuery)
                ->where('status', 'paid')
                ->select(
                    'category',
                    DB::raw('COUNT(*) as expense_count'),
                    DB::raw('SUM(amount) as total_amount')
                )
                ->groupBy('category')
                ->orderByDesc('total_amount')
                ->get(),
        ];

        $clinicSettings = ClinicSetting::pluck('value', 'key');

        $pdf = Pdf::loadView(
            'admin.expenses.report-pdf',
            compact('report', 'clinicSettings')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'expense-report-' . $reportFrom . '-to-' . $reportTo . '.pdf'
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

        $filename = 'expense-report-' .
            $reportFrom . '-to-' . $reportTo . '.xlsx';

        return Excel::download(
            new ExpenseReportExport($reportFrom, $reportTo),
            $filename
        );
    }

}