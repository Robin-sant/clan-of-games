<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportSummarySheet implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    private array $report;

    public function __construct(array $report)
    {
        $this->report = $report;
    }

    public function title(): string
    {
        return 'Resumen';
    }

    public function array(): array
    {
        $r = $this->report;

        $rows = [
            ['CLAN OF GAMERS - REPORTE GENERAL'],
            ['Período', $this->periodLabel($r['period'] ?? 'day')],
            ['Desde', $r['startDateValue'] ?? ''],
            ['Hasta', $r['endDateValue'] ?? ''],
            ['Generado por', $r['user']->name ?? 'Usuario'],
            [],
            ['RESUMEN FINANCIERO'],
            ['Concepto', 'Importe (S/)'],
            ['Ingresos totales', (float) ($r['totalIncome'] ?? 0)],
            ['Efectivo', (float) ($r['cashIncome'] ?? 0)],
            ['Yape', (float) ($r['yapeIncome'] ?? 0)],
            ['Plin', (float) ($r['plinIncome'] ?? 0)],
        ];

        if (!empty($r['isAdmin'])) {
            $rows[] = ['Gastos del negocio', (float) ($r['totalExpenses'] ?? 0)];
            $rows[] = ['Balance neto', (float) ($r['netTotal'] ?? 0)];
        }

        $rows = array_merge($rows, [
            [],
            ['COMPARACIÓN DE INGRESOS'],
            ['Concepto', 'Importe'],
            ['Período actual', (float) ($r['totalIncome'] ?? 0)],
            ['Período anterior', (float) ($r['previousTotalIncome'] ?? 0)],
            ['Variación', (float) ($r['incomeDifference'] ?? 0)],
            ['Variación porcentual', $r['incomePercentage'] === null ? 'Sin referencia' : (float) $r['incomePercentage'] . '%'],
            [],
            ['ESTADÍSTICAS GENERALES'],
            ['Sesiones finalizadas', (int) ($r['totalSessions'] ?? 0)],
            ['Horas utilizadas', (float) ($r['totalUsedHours'] ?? 0)],
            ['Sesiones prolongadas', (int) ($r['prolongedSessionsCount'] ?? 0)],
        ]);

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:B1')->getFont()->setBold(true)->setSize(16);
        foreach ([7, 16, 23] as $row) {
            if ($sheet->getCell('A' . $row)->getValue() !== null) {
                $sheet->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
            }
        }
        $sheet->getStyle('A1:B30')->getAlignment()->setVertical('center');
        $sheet->getStyle('B9:B14')->getNumberFormat()->setFormatCode('"S/ " #,##0.00');
        return [];
    }

    private function periodLabel(string $period): string
    {
        return match ($period) {
            'week' => 'Semanal',
            'month' => 'Mensual',
            'custom' => 'Personalizado',
            default => 'Diario',
        };
    }
}
