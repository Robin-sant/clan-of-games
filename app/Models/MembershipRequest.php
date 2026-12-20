<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipRequest extends Model
{
    protected $table = 'membership_requests';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'plan_id',
        'request_type',
        'amount',
        'payment_method',
        'payment_reference',
        'proof_image',
        'status',
        'notes',
        'requested_at',
        'reviewed_at',
        'reviewed_by',

        // Datos históricos del método de pago
        'payment_method_id',
        'payment_method_name',
        'payment_account_holder',
        'payment_account_number',
        'payment_qr_snapshot',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'requested_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    // Cliente que realizó la solicitud
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Plan solicitado
    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id');
    }

    // Usuario que revisó la solicitud
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Método de pago utilizado
    public function paymentMethod()
    {
        return $this->belongsTo(
            PaymentMethod::class,
            'payment_method_id'
        );
    }

    // Pagos asociados a la solicitud
    public function payments()
    {
        return $this->hasMany(Payment::class, 'membership_request_id');
    }
}
