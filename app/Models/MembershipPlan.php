<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    
    protected $table = 'membership_plans';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_days',
        'discount_percent',
        'bonus_minutes',
        'active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'duration_days' => 'integer',
        'bonus_minutes' => 'integer',
        'active' => 'boolean',
    ];

    public function memberships()
    {
        return $this->hasMany(
            CustomerMembership::class,
            'plan_id'
        );
    }
}
