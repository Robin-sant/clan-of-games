<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashClosing extends Model
{
    protected $table = 'cash_closings';

    public $timestamps = true;

    protected $fillable = [
        'closing_date',
        'counted_cash',
        'notes',
        'closed_by',
        'status',
        'closed_at',
        'reopened_at',
        'reopened_by',
        'reopen_reason',
        'cash_income_snapshot',
        'yape_income_snapshot',
        'plin_income_snapshot',
        'cash_expenses_snapshot',
        'yape_expenses_snapshot',
        'plin_expenses_snapshot',
        'expected_cash_snapshot',
        'net_total_snapshot',
        'daily_target',
        'adjustment_1_name',
        'adjustment_1_amount',
        'adjustment_2_name',
        'adjustment_2_amount',
        'adjustment_3_name',
        'adjustment_3_amount',
        'adjustment_4_name',
        'adjustment_4_amount',
        'opening_fund_amount',
        'opening_fund_spent_snapshot',
        'opening_fund_remaining_snapshot',
    ];

    protected $casts = [
        'closing_date' => 'date',
        'counted_cash' => 'decimal:2',
        'closed_at' => 'datetime',
        'reopened_at' => 'datetime',
        'cash_income_snapshot' => 'decimal:2',
        'yape_income_snapshot' => 'decimal:2',
        'plin_income_snapshot' => 'decimal:2',
        'cash_expenses_snapshot' => 'decimal:2',
        'yape_expenses_snapshot' => 'decimal:2',
        'plin_expenses_snapshot' => 'decimal:2',
        'expected_cash_snapshot' => 'decimal:2',
        'net_total_snapshot' => 'decimal:2',
        'daily_target' => 'decimal:2',
        'adjustment_1_amount' => 'decimal:2',
        'adjustment_2_amount' => 'decimal:2',
        'adjustment_3_amount' => 'decimal:2',
        'adjustment_4_amount' => 'decimal:2',
        'opening_fund_amount' => 'decimal:2',
        'opening_fund_spent_snapshot' => 'decimal:2',   
        'opening_fund_remaining_snapshot' => 'decimal:2',
    ];

    // Usuario que realizó el cierre
    public function closedBy()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    // Usuario que reabrió el cierre
    public function reopenedBy()
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }

    // Historial de auditoría del cierre
    public function audits()
    {
        return $this->hasMany(CashClosingAudit::class, 'closing_id');
    }
}
