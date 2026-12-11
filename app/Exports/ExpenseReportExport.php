<?php

namespace App\Exports;

use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExpenseReportExport implements FromCollection, WithColumnWidths, WithEvents
{
    protected string $reportFrom;
    protected string $reportTo;

    public function __construct(string $reportFrom, string $reportTo)
    {
        $this->reportFrom = $reportFrom;
        $this->reportTo = $reportTo;
    }

    public function collection(): Collection
    {
        $query = Expense::query()
            ->whereBetween('expense_date', [
                $this->reportFrom,
                $this->reportTo,
            ]);

        $totalRecords = (clone $query)->count();

        $paidCount = (clone $query)
            ->where('status', 'paid')
            ->count();

        $pendingCount = (clone $query)
            ->where('status', 'pending')
            ->count();

        $paidAmount = (float) (clone $query)
            ->where('status', 'paid')
            ->sum('amount');

        $pendingAmount = (float) (clone $query)
            ->where('status', 'pending')
            ->sum('amount');

        $categoryBreakdown = (clone $query)
            ->where('status', 'paid')
            ->selectRaw('category, COUNT(*) as expense_count, SUM(amount) as total_amount')
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        $rows = collect([
            ['MEDICARE CLINIC', null, null],
            ['FINANCIAL EXPENSE REPORT', null, null],
            [
                'Reporting Period',
                Carbon::parse($this->reportFrom)->format('d M Y')
                . ' to ' .
                Carbon::parse($this->reportTo)->format('d M Y'),
                null,
            ],
            [null, null, null],
            ['FINANCIAL SUMMARY', null, null],
            ['Metric', 'Value', null],
            ['Total Records', $totalRecords, null],
            ['Paid Records', $paidCount, null],
            ['Paid Expenses', $paidAmount, null],
            ['Pending Records', $pendingCount, null],
            ['Pending Expenses', $pendingAmount, null],
            ['Total Recorded Amount', $paidAmount + $pendingAmount, null],
            [null, null, null],
            ['PAID EXPENSES - CATEGORY BREAKDOWN', null, null],
            ['Category', 'Expense Records', 'Amount'],
        ]);

        foreach ($categoryBreakdown as $item) {
            $rows->push([
                $item->category,
                (int) $item->expense_count,
                (float) $item->total_amount,
            ]);
        }

        $rows->push([
            'Total Paid Expenses',
            $paidCount,
            $paidAmount,
        ]);

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 34,
            'B' => 25,
            'C' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                // Main title.
                $sheet->mergeCells('A1:C1');
                $sheet->mergeCells('A2:C2');
                $sheet->mergeCells('B3:C3');

                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->getRowDimension(2)->setRowHeight(23);

                $sheet->getStyle('A1:C1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '123B5D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A2:C2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 13,
                        'color' => ['rgb' => '123B5D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A3:C3')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'color' => ['rgb' => '64748B'],
                    ],
                ]);

                // Section headings.
                foreach (['A5:C5', 'A14:C14'] as $range) {
                    $sheet->mergeCells($range);

                    $sheet->getStyle($range)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '123B5D'],
                        ],
                    ]);
                }

                // Table headings.
                foreach (['A6:B6', 'A15:C15'] as $range) {
                    $sheet->getStyle($range)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '16A6A1'],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);
                }

                $sheet->getRowDimension(6)->setRowHeight(22);
                $sheet->getRowDimension(15)->setRowHeight(22);

                // Borders and alternating row colours.
                $sheet->getStyle("A6:B12")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'DCE5EC'],
                        ],
                    ],
                ]);

                $sheet->getStyle("A15:C{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'DCE5EC'],
                        ],
                    ],
                ]);

                for ($row = 7; $row <= 12; $row++) {
                    if ($row % 2 === 1) {
                        $sheet->getStyle("A{$row}:B{$row}")
                            ->getFill()
                            ->setFillType(Fill::FILL_SOLID);

                        $sheet->getStyle("A{$row}:B{$row}")
                            ->getFill()
                            ->getStartColor()
                            ->setRGB('F4F8FA');
                    }
                }

                for ($row = 16; $row < $lastRow; $row++) {
                    if ($row % 2 === 0) {
                        $sheet->getStyle("A{$row}:C{$row}")
                            ->getFill()
                            ->setFillType(Fill::FILL_SOLID);

                        $sheet->getStyle("A{$row}:C{$row}")
                            ->getFill()
                            ->getStartColor()
                            ->setRGB('F4F8FA');
                    }
                }

                // Currency formatting.
                $sheet->getStyle('B9:B9')
                    ->getNumberFormat()
                    ->setFormatCode('"₹"#,##0.00');

                $sheet->getStyle('B11:B12')
                    ->getNumberFormat()
                    ->setFormatCode('"₹"#,##0.00');

                if ($lastRow >= 16) {
                    $sheet->getStyle("C16:C{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"₹"#,##0.00');
                }

                // Highlight final total.
                $sheet->getStyle("A{$lastRow}:C{$lastRow}")
                    ->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'EAF1F6'],
                        ],
                    ]);

                // Alignment.
                $sheet->getStyle("B7:B{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("C15:C{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Footer.
                $footerRow = $lastRow + 2;

                $sheet->mergeCells("A{$footerRow}:C{$footerRow}");

                $sheet->setCellValue(
                    "A{$footerRow}",
                    'Generated on ' . now()->format('d M Y, h:i A')
                );

                $sheet->getStyle("A{$footerRow}:C{$footerRow}")
                    ->applyFromArray([
                        'font' => [
                            'italic' => true,
                            'size' => 9,
                            'color' => ['rgb' => '8493A0'],
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                        ],
                    ]);

                // Print settings.
                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT
                    );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setFitToPage(true);

                $sheet->freezePane('A6');
            },
        ];
    }
}