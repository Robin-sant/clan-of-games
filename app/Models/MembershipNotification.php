<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipNotification extends Model
{
    protected $table = 'membership_notifications';

    public $timestamps = false;

    protected $fillable = [
        'customer_membership_id',
        'customer_id',
        'notification_type',
        'message',
        'is_read',
        'created_at',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    // Cliente relacionado con la notificación
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Membresía relacionada con la notificación
    public function customerMembership()
    {
        return $this->belongsTo(
            CustomerMembership::class,
            'customer_membership_id'
        );
    }
}
