<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportSessionsSheet implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    private array $report;

    public function __construct(array $report)
    {
        $this->report = $report;
    }

    public function title(): string
    {
        return 'Sesiones';
    }

    public function array(): array
    {
        $r = $this->report;
        $rows = [
            ['SESIONES PROLONGADAS (MÁS DE 8 HORAS)'],
            ['ID', 'Máquina', 'Asesor', 'Inicio', 'Finalización', 'Duración efectiva (horas)'],
        ];

        foreach (($r['prolongedSessions'] ?? collect()) as $session) {
            $rows[] = [
                (int) ($session->id ?? 0),
                $session->machine_name ?? 'Máquina eliminada',
                $session->advisor_name ?? 'No disponible',
                $session->start_time ?? '',
                $session->end_time ?? '',
                round(((float) ($session->effective_minutes ?? 0)) / 60, 2),
            ];
        }

        if (count($rows) === 2) {
            $rows[] = ['No hay sesiones prolongadas en este período.'];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:F1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:F2')->getFont()->setBold(true);
        $sheet->getStyle('F3:F1000')->getNumberFormat()->setFormatCode('0.00');
        return [];
    }
}
