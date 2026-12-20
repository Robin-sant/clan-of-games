<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPayment extends Model
{
    protected $table = 'membership_payments';

    public $timestamps = false;

    protected $fillable = [
        'membership_id',
        'amount',
        'payment_method',
        'payment_date',
        'registered_by',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    // Membresía a la que pertenece el pago
    public function membership()
    {
        return $this->belongsTo(
            CustomerMembership::class,
            'membership_id'
        );
    }

    // Usuario que registró el pago
    public function registeredBy()
    {
        return $this->belongsTo(
            User::class,
            'registered_by'
        );
    }
}
