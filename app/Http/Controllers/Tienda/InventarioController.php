<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Movimiento;
use App\Models\Tienda\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $productos = Producto::with('categoria')
            ->when($request->buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                      ->orWhere('codigo_sku', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        $movimientos = Movimiento::with(['producto', 'responsable'])
            ->latest()
            ->paginate(10, ['*'], 'movimientos')
            ->withQueryString();

        return view('tienda.inventario.index', compact(
            'productos',
            'movimientos'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:tienda_productos,id',
            'tipo' => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($datos) {
                $producto = Producto::whereKey($datos['producto_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $stockAnterior = (int) $producto->stock;
                $cantidad = (int) $datos['cantidad'];

                if ($datos['tipo'] === 'entrada') {
                    $stockNuevo = $stockAnterior + $cantidad;
                } elseif ($datos['tipo'] === 'salida') {
                    if ($cantidad > $stockAnterior) {
                        throw new \RuntimeException(
                            'No hay suficiente stock disponible.'
                        );
                    }

                    $stockNuevo = $stockAnterior - $cantidad;
                } else {
                    $stockNuevo = $cantidad;
                }

                $producto->update([
                    'stock' => $stockNuevo,
                    'actualizado_por' => Auth::id(),
                ]);

                Movimiento::create([
                    'producto_id' => $producto->id,
                    'tipo' => $datos['tipo'],
                    'cantidad' => $cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'motivo' => $datos['motivo'] ?? null,
                    'registrado_por' => Auth::id(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'cantidad' => $e->getMessage(),
            ])->withInput();
        }

        return redirect()
            ->route('tienda.inventario.index')
            ->with('success', 'Movimiento de inventario registrado correctamente.');
    }
}
