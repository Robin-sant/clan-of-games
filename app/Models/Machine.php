<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    protected $table = 'machines';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'machine_type',
        'hourly_rate',
        'status',
        'notes',
    ];

    protected $casts = [
        'hourly_rate' => 'decimal:2',
    ];

     /**
     * Sesiones registradas en esta máquina.
     */
    public function sessions()
    {
        return $this->hasMany(Session::class, 'machine_id');
    }
}
