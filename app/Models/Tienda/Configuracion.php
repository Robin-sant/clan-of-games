<?php

namespace App\Models\Tienda;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'tienda_configuraciones';

    protected $fillable = [
        'nombre_tienda',
        'descripcion',
        'telefono',
        'direccion',
        'moneda',
        'simbolo_moneda',
        'alertas_stock',
        'stock_minimo_general',
    ];

    protected function casts(): array
    {
        return [
            'alertas_stock' => 'boolean',
        ];
    }
}
