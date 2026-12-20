<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    public $timestamps = true;

    protected $fillable = [
        'customer_id',
        'membership_request_id',
        'provider',
        'provider_order_id',
        'provider_payment_id',
        'amount',
        'currency',
        'status',
        'payment_method',
        'reference',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // Cliente relacionado con el pago
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Solicitud de membresía relacionada
    public function membershipRequest()
    {
        return $this->belongsTo(
            MembershipRequest::class,
            'membership_request_id'
        );
    }
}
