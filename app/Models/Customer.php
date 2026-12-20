<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    public $timestamps = false;

    protected $fillable = [
        'customer_code',
        'full_name',
        'phone',
        'email',
        'birth_date',
        'notes',
        'active',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'active' => 'boolean',
    ];

    // Cuenta única del cliente
    public function accounts()
    {
        return $this->hasOne(CustomerAccount::class, 'customer_id');
    }

    // Membresías del cliente
    public function memberships()
    {
        return $this->hasMany(CustomerMembership::class, 'customer_id');
    }

    // Notificaciones del cliente
    public function notifications()
    {
        return $this->hasMany(MembershipNotification::class, 'customer_id');
    }

    // Sesiones del cliente
    public function sessions()
    {
        return $this->hasMany(Session::class, 'customer_id');
    }

    // Solicitudes de membresía
    public function membershipRequests()
    {
        return $this->hasMany(MembershipRequest::class, 'customer_id');
    }
}
