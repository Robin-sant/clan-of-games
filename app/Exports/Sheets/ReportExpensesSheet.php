<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExpensesSheet implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    private array $report;

    public function __construct(array $report)
    {
        $this->report = $report;
    }

    public function title(): string
    {
        return 'Gastos';
    }

    public function array(): array
    {
        $r = $this->report;
        $rows = [
            ['GASTOS DEL NEGOCIO'],
            ['Concepto', 'Importe (S/)'],
            ['Efectivo', (float) ($r['cashExpenses'] ?? 0)],
            ['Yape', (float) ($r['yapeExpenses'] ?? 0)],
            ['Plin', (float) ($r['plinExpenses'] ?? 0)],
            ['TOTAL DE GASTOS', (float) ($r['totalExpenses'] ?? 0)],
            [],
            ['GASTOS POR CATEGORÍA'],
            ['Categoría', 'Importe (S/)'],
        ];

        foreach (($r['expensesByCategory'] ?? collect()) as $expense) {
            $rows[] = [$expense->category ?? 'Sin categoría', (float) ($expense->total ?? 0)];
        }

        $rows[] = [];
        $rows[] = ['GASTOS POR MÉTODO DE PAGO'];
        $rows[] = ['Método', 'Importe (S/)'];

        foreach (($r['expensesByMethod'] ?? collect()) as $expense) {
            $method = match ($expense->payment_method ?? '') {
                'cash' => 'Efectivo',
                'yape' => 'Yape',
                'plin' => 'Plin',
                default => ucfirst((string) ($expense->payment_method ?? '')),
            };
            $rows[] = [$method, (float) ($expense->total ?? 0)];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        foreach ([1, 8, 0] as $row) {
            if ($row > 0) {
                $sheet->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
            }
        }
        $sheet->getStyle('B3:B1000')->getNumberFormat()->setFormatCode('"S/ " #,##0.00');
        return [];
    }
}
