<?php

namespace App\Models\Tienda;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VentaPago extends Model
{
    protected $table = 'tienda_venta_pagos';

    public $timestamps = false;

    protected $fillable = [
        'venta_id',
        'registrado_por',
        'metodo_pago',
        'importe',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'importe' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
