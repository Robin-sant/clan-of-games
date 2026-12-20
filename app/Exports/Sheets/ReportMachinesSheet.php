<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportMachinesSheet implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    private array $report;

    public function __construct(array $report)
    {
        $this->report = $report;
    }

    public function title(): string
    {
        return 'Máquinas';
    }

    public function array(): array
    {
        $r = $this->report;
        $rows = [
            ['RENDIMIENTO DE MÁQUINAS'],
            ['Máquina', 'Tipo', 'Sesiones', 'Horas utilizadas'],
        ];

        foreach (($r['machineRanking'] ?? collect()) as $machine) {
            $rows[] = [
                $machine->name ?? '',
                $machine->machine_type ?? '',
                (int) ($machine->total_sessions ?? 0),
                (float) ($machine->used_hours ?? 0),
            ];
        }

        $rows[] = [];
        $rows[] = ['INGRESOS GENERADOS POR MÁQUINA'];
        $rows[] = ['Máquina', 'Tipo', 'Sesiones pagadas', 'Ingresos (S/)', 'Promedio por sesión (S/)', 'Horas', 'Ingreso por hora (S/)'];

        foreach (($r['machineRevenue'] ?? collect()) as $machine) {
            $rows[] = [
                $machine->name ?? '',
                $machine->machine_type ?? '',
                (int) ($machine->paid_sessions ?? 0),
                (float) ($machine->total_revenue ?? 0),
                (float) ($machine->average_per_session ?? 0),
                (float) ($machine->paid_session_hours ?? 0),
                (float) ($machine->revenue_per_hour ?? 0),
            ];
        }

        $rows[] = [];
        $rows[] = ['HORARIOS DE MAYOR DEMANDA'];
        $rows[] = ['Horario', 'Sesiones'];

        foreach (($r['peakHours'] ?? collect()) as $item) {
            $hour = (int) ($item->hour ?? 0);
            $rows[] = [
                sprintf('%02d:00 - %02d:00', $hour, ($hour + 1) % 24),
                (int) ($item->total_sessions ?? 0),
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        foreach ([1, 2, 10, 11] as $row) {
            $sheet->getStyle("A{$row}:G{$row}")->getFont()->setBold(true);
        }
        $sheet->getStyle('D3:D1000')->getNumberFormat()->setFormatCode('0.00');
        return [];
    }
}
