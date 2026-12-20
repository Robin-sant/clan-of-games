<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportsExport implements WithMultipleSheets
{
    private array $report;

    public function __construct(array $report)
    {
        $this->report = $report;
    }

    public function sheets(): array
    {
        $sheets = [
            new Sheets\ReportSummarySheet($this->report),
            new Sheets\ReportIncomeSheet($this->report),
        ];

        if (!empty($this->report['isAdmin'])) {
            $sheets[] = new Sheets\ReportExpensesSheet($this->report);
        }

        $sheets[] = new Sheets\ReportMachinesSheet($this->report);
        $sheets[] = new Sheets\ReportSessionsSheet($this->report);

        return $sheets;
    }
}
