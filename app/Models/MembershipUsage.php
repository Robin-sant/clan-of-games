<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipUsage extends Model
{
    protected $table = 'membership_usage';

    public $timestamps = false;

    protected $fillable = [
        'membership_id',
        'session_id',
        'benefit_type',
        'value',
        'used_at',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'used_at' => 'datetime',
    ];

    // Membresía a la que pertenece el uso
    public function membership()
    {
        return $this->belongsTo(
            CustomerMembership::class,
            'membership_id'
        );
    }

    // Sesión en la que se utilizó el beneficio
    public function session()
    {
        return $this->belongsTo(
            Session::class,
            'session_id'
        );
    }
}
