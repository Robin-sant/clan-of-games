<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashClosingAudit extends Model
{
    protected $table = 'cash_closing_audit';

    public $timestamps = false;

    protected $fillable = [
        'closing_id',
        'action',
        'performed_by',
        'reason',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Cierre de caja relacionado
    public function closing()
    {
        return $this->belongsTo(CashClosing::class, 'closing_id');
    }

    // Usuario que realizó la acción
    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
