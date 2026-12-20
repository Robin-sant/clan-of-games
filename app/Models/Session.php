<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $table = 'sessions';

    public $timestamps = false;

    protected $fillable = [
        'machine_id',
        'started_by',
        'ended_by',
        'customer_name',
        'start_time',
        'end_time',
        'hourly_rate_snapshot',
        'total_minutes',
        'total_amount',
        'status',
        'session_mode',
        'planned_minutes',
        'paused_at',
        'paused_seconds',
        'mandos',
        'extra_amount',
        'payment_status',
        'customer_id',
        'customer_membership_id',
        'bonus_minutes_reserved',
        'winner_discount_amount',
   
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'paused_at' => 'datetime',
        'hourly_rate_snapshot' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'extra_amount' => 'decimal:2',
        'total_minutes' => 'integer',
        'planned_minutes' => 'integer',
        'paused_seconds' => 'integer',
        'mandos' => 'integer',
        'winner_discount_amount' => 'decimal:2',
        'bonus_minutes_reserved'=> 'integer',
    ];

    // Máquina utilizada
    public function machine()
    {
        return $this->belongsTo(Machine::class, 'machine_id');
    }

    // Usuario que inició la sesión
    public function startedBy()
    {
        return $this->belongsTo(User::class, 'started_by');
    }

    // Usuario que finalizó la sesión
    public function endedBy()
    {
        return $this->belongsTo(User::class, 'ended_by');
    }

    // Cliente de la sesión
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Membresía utilizada
    public function customerMembership()
    {
        return $this->belongsTo(
            CustomerMembership::class,
            'customer_membership_id'
        );
    }

    // Pagos de la sesión
    public function payments()
    {
        return $this->hasMany(SessionPayment::class, 'session_id');
    }

    // Beneficios de membresía utilizados
    public function membershipUsages()
    {
        return $this->hasMany(MembershipUsage::class, 'session_id');
    }

    // Golosinas y productos consumidos durante la sesión
    public function consumos()
    {
        return $this->hasMany(SessionConsumption::class, 'session_id');
    }

}
