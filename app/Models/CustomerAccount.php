<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class CustomerAccount extends Authenticatable
{
    protected $table = 'customer_accounts';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'username',
        'password_hash',
        'qr_token',
        'active',
        'created_at',
    ];

    protected $hidden = [
        'password_hash',
        'qr_token',
    ];

    protected $casts = [
        'active' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Laravel utiliza password_hash como contraseña.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    // Cliente propietario de la cuenta.
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Solicitudes de recuperación de contraseña.
    public function passwordResets()
    {
        return $this->hasMany(
            CustomerPasswordReset::class,
            'customer_account_id'
        );
    }
}
