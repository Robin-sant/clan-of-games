<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPasswordReset extends Model
{
     protected $table = 'customer_password_resets';

    public $timestamps = false;

    protected $fillable = [
        'customer_account_id',
        'channel',
        'destination',
        'code_hash',
        'expires_at',
        'attempts',
        'used_at',
        'created_at',
    ];

    protected $hidden = [
        'code_hash',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'attempts' => 'integer',
        'used_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Cuenta asociada a la recuperación
    public function customerAccount()
    {
        return $this->belongsTo(
            CustomerAccount::class,
            'customer_account_id'
        );
    }
}
