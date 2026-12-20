<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configuracion = Configuracion::first();

        return view('tienda.configuracion.index', compact('configuracion'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $datos = $request->validate([
            'nombre_tienda' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:30',
            'direccion' => 'nullable|string|max:255',
            'moneda' => 'required|string|max:10',
            'simbolo_moneda' => 'required|string|max:5',
            'stock_minimo_general' => 'required|integer|min:0',
            'alertas_stock' => 'nullable|boolean',
        ]);

        $datos['alertas_stock'] = $request->boolean('alertas_stock');

        $configuracion = Configuracion::first();

        if ($configuracion) {
            $configuracion->update($datos);
        } else {
            Configuracion::create($datos);
        }

        return redirect()
            ->route('tienda.configuracion.index')
            ->with('success', 'Configuración actualizada correctamente.');
    }
}
