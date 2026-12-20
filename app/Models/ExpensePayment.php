<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpensePayment extends Model
{
    protected $table = 'expense_payments';

    public $timestamps = false;

    protected $fillable = [
        'expense_id',
        'payment_method',
        'cash_source',
        'amount',
        'created_at',
        'registered_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    // Gasto al que pertenece este pago
    public function expense()
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
