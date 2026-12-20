<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionPayment extends Model
{
    protected $table = 'session_payments';

    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'payment_method',
        'amount',
        'created_at',
        'registered_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id');
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
