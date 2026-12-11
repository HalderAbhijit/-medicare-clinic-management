<?php

namespace App\Exports;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FinancialReportExport implements
    FromCollection,
    WithHeadings,
    WithCustomStartCell,
    WithColumnWidths,
    WithEvents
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
        $reportFrom = $this->reportFrom;
        $reportTo = $this->reportTo;

        $periodInvoices = Invoice::where('status', 'issued')
            ->whereBetween('invoice_date', [$reportFrom, $reportTo]);

        $reportInvoiceCount = (clone $periodInvoices)->count();

        $reportInvoiced = (clone $periodInvoices)->sum('total_amount');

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

        $periodPayments = Payment::whereHas('invoice', function ($query) {
            $query->where('invoices.status', 'issued');
        })
            ->where('payments.status', 'completed')
            ->whereBetween('payments.payment_date', [$reportFrom, $reportTo]);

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

        return collect([
            ['Total Invoices Issued', $reportInvoiceCount],
            ['Total Invoiced', (float) $reportInvoiced],
            ['Total Collected', (float) $reportCollected],
            ['Outstanding Balance', (float) $reportOutstanding],
            ['Completed Payments', $reportPaymentCount],
            ['Unique Paying Patients', $reportUniquePatients],
        ]);
    }

    public function headings(): array
    {
        return [
            'Financial Metric',
            'Value',
        ];
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 34,
            'B' => 25,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Report title
                $sheet->mergeCells('A1:B1');
                $sheet->setCellValue('A1', 'MEDICARE CLINIC');

                // Reporting period
                $sheet->mergeCells('A2:B2');
                $sheet->setCellValue(
                    'A2',
                    'FINANCIAL REPORT | ' .
                    date('d M Y', strtotime($this->reportFrom)) .
                    ' to ' .
                    date('d M Y', strtotime($this->reportTo))
                );

                // Title styling
                $sheet->getStyle('A1:B1')->applyFromArray([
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

                $sheet->getRowDimension(1)->setRowHeight(35);

                // Reporting period styling
                $sheet->getStyle('A2:B2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'color' => ['rgb' => '123B5D'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(2)->setRowHeight(25);

                // Table header
                $sheet->getStyle('A4:B4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '123B5D'],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(4)->setRowHeight(28);

                // Table borders and alignment
                $sheet->getStyle('A4:B10')->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D9E2E8'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Alternate row backgrounds
                foreach ([5, 7, 9] as $row) {
                    $sheet->getStyle("A{$row}:B{$row}")
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID);

                    $sheet->getStyle("A{$row}:B{$row}")
                        ->getFill()
                        ->getStartColor()
                        ->setRGB('F1F6F9');
                }

                // Bold financial metric labels
                $sheet->getStyle('A5:A10')->getFont()->setBold(true);

                // Currency formatting
                $sheet->getStyle('B6:B8')
                    ->getNumberFormat()
                    ->setFormatCode('"₹"#,##0.00');

                // Right-align values
                $sheet->getStyle('B5:B10')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Footer
                $sheet->mergeCells('A12:B12');
                $sheet->setCellValue(
                    'A12',
                    'Generated on ' . now()->format('d M Y, h:i A')
                );

                $sheet->getStyle('A12:B12')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 9,
                        'color' => ['rgb' => '777777'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                // Print layout
                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT
                    );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(1);
                $sheet->getPageSetup()->setFitToPage(true);
            },
        ];
    }
}