<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerMembership extends Model
{
    protected $table = 'customer_memberships';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'plan_id',
        'start_date',
        'end_date',
        'status',
        'bonus_minutes_remaining',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'bonus_minutes_remaining' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id');
    }

    public function payments()
    {
        return $this->hasMany(MembershipPayment::class, 'membership_id');
    }

    public function usages()
    {
        return $this->hasMany(MembershipUsage::class, 'membership_id');
    }

    public function notifications()
    {
        return $this->hasMany(MembershipNotification::class, 'membership_id');
    }
}
