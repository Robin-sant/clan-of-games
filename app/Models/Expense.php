<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $table = 'expenses';

    public $timestamps = false;

    protected $fillable = [
        'category',
        'description',
        'amount',
        'expense_date',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'created_at' => 'datetime',
    ];

    // Pagos asociados al gasto
    public function payments()
    {
        return $this->hasMany(ExpensePayment::class, 'expense_id');
    }

    // Usuario que registró el gasto
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
