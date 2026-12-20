<?php

namespace App\Models;

use App\Models\Tienda\Producto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionConsumption extends Model
{
    protected $table = 'session_consumptions';

    protected $fillable = [
        'session_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'estado',
        'registrado_por',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class, 'session_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
