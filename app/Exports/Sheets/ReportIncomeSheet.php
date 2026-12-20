<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportIncomeSheet implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    private array $report;

    public function __construct(array $report)
    {
        $this->report = $report;
    }

    public function title(): string
    {
        return 'Ingresos';
    }

    public function array(): array
    {
        $r = $this->report;
        $rows = [
            ['INGRESOS POR MÉTODO DE PAGO'],
            ['Método', 'Importe (S/)'],
            ['Efectivo', (float) ($r['cashIncome'] ?? 0)],
            ['Yape', (float) ($r['yapeIncome'] ?? 0)],
            ['Plin', (float) ($r['plinIncome'] ?? 0)],
            ['TOTAL', (float) ($r['totalIncome'] ?? 0)],
            [],
            ['TENDENCIA DE INGRESOS'],
            ['Fecha / Hora', 'Ingresos (S/)'],
        ];

        foreach (($r['incomeTrend'] ?? collect()) as $item) {
            $rows[] = [
                $item['label'] ?? $item['date'] ?? '',
                (float) ($item['total'] ?? 0),
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:B1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A8:B8')->getFont()->setBold(true);
        $sheet->getStyle('A2:B2')->getFont()->setBold(true);
        $sheet->getStyle('A6:B6')->getFont()->setBold(true);
        $sheet->getStyle('B3:B6')->getNumberFormat()->setFormatCode('"S/ " #,##0.00');
        $sheet->getStyle('B10:B1000')->getNumberFormat()->setFormatCode('"S/ " #,##0.00');
        return [];
    }
}
