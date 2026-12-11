<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ProfitLossReportExport implements FromCollection, WithColumnWidths, WithEvents
{
    protected array $report;
    protected $clinicSettings;

    public function __construct(array $report, $clinicSettings)
    {
        $this->report = $report;
        $this->clinicSettings = $clinicSettings;
    }

    public function collection(): Collection
    {
        $currency = $this->clinicSettings->get('currency_symbol', '₹');

        $rows = collect([
            [$this->clinicSettings->get('clinic_name', 'MediCare Clinic')],
            ['PROFIT & LOSS STATEMENT'],
            [
                'Reporting Period',
                date('d/m/Y', strtotime($this->report['from'])),
                'To',
                date('d/m/Y', strtotime($this->report['to']))
            ],
            [],
            ['FINANCIAL SUMMARY'],
            ['Particulars', 'Amount'],
            ['Revenue Collected', $this->report['revenue']],
            ['Paid Expenses', $this->report['expenses']],
            ['Net Profit / Loss', $this->report['net_profit_loss']],
            ['Outstanding Invoices', $this->report['outstanding']],
            [],
            ['REVENUE BY PAYMENT METHOD'],
            ['Payment Method', 'Number of Payments', 'Amount'],
        ]);

        foreach ($this->report['revenue_by_method'] as $item) {
            $rows->push([
                ucfirst(str_replace('_', ' ', $item->payment_method)),
                $item->payment_count,
                $item->total_amount,
            ]);
        }

        $rows->push(
            ['Total Revenue', '', $this->report['revenue']],
            [],
            ['EXPENSES BY CATEGORY'],
            ['Category', 'Number of Records', 'Amount']
        );

        foreach ($this->report['expenses_by_category'] as $item) {
            $rows->push([
                $item->category,
                $item->expense_count,
                $item->total_amount,
            ]);
        }

        $rows->push(
            ['Total Paid Expenses', '', $this->report['expenses']],
            [],
            ['FINANCIAL NOTE'],
            ['This is a cash-based operating statement. Revenue includes completed payments against issued invoices.'],
            ['Reversed payments, cancelled invoices and pending expenses are excluded.'],
            ['Outstanding invoices are shown separately and are not included in revenue.'],
            ['Other income, depreciation, taxes and non-operating costs are excluded.'],
            [],
            ['Generated on', now()->format('d M Y, h:i A')]
        );

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 36,
            'B' => 24,
            'C' => 22,
            'D' => 20,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                // Main heading
                $sheet->mergeCells('A1:D1');
                $sheet->mergeCells('A2:D2');

                $sheet->getStyle('A1:D1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => '123B5D']],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                $sheet->getStyle('A2:D2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '123B5D'],
                    ],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                // Compact reporting period
                $sheet->getStyle('A3:D3')->applyFromArray([
                    'font' => [
                        'size' => 9,
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'left',
                    ],
                ]);

                $sheet->getRowDimension(3)->setRowHeight(18);

                // Section headings
                foreach ([5, 12, 13] as $row) {
                    if ($row === 13) {
                        continue;
                    }

                    $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                        'fill' => [
                            'fillType' => 'solid',
                            'startColor' => ['rgb' => '123B5D'],
                        ],
                    ]);
                }

                // Table headers
                foreach ([6, 13] as $row) {
                    $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                        'fill' => [
                            'fillType' => 'solid',
                            'startColor' => ['rgb' => '123B5D'],
                        ],
                    ]);
                }

                // Financial summary values
                $sheet->getStyle('B7:B10')->getNumberFormat()
                    ->setFormatCode('"₹"#,##0.00');

                // Currency values in detailed tables
                foreach (range(1, $lastRow) as $row) {
                    $sheet->getStyle("C{$row}")->getNumberFormat()
                        ->setFormatCode('"₹"#,##0.00');
                }

                // Highlight totals and net result
                $sheet->getStyle('A9:B9')->getFont()->setBold(true);
                $sheet->getStyle('A9:B9')->getFont()->getColor()
                    ->setRGB($this->report['net_profit_loss'] < 0 ? 'DC3545' : '198754');

                $sheet->getStyle("A{$lastRow}:D{$lastRow}")->getFont()->setItalic(true);

                // General formatting
                $sheet->getStyle("A1:D{$lastRow}")->getAlignment()
                    ->setVertical('center');

                $sheet->getStyle("A1:D{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => 'DDE3E8'],
                        ],
                    ],
                ]);

                $sheet->freezePane('A6');
                $sheet->setShowGridlines(false);
            },
        ];
    }
}