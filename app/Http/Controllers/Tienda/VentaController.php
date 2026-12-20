<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Movimiento;
use App\Models\Tienda\Producto;
use App\Models\Tienda\Venta;
use App\Models\Tienda\VentaDetalle;
use App\Models\Tienda\VentaPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('usuario')
            ->latest()
            ->paginate(15);

        return view('tienda.ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('activo', true)
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('tienda.ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|integer|distinct|exists:tienda_productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',

            'pagos' => 'required|array|min:1',
            'pagos.*.metodo_pago' => 'required|in:efectivo,yape,plin,tarjeta,otros',
            'pagos.*.importe' => 'required|numeric|gt:0|max:999999.99',
        ]);

        $venta = DB::transaction(function () use ($datos) {

            // Ordenar productos para bloquearlos en un orden consistente.
            $productosSolicitados = collect($datos['productos'])
                ->sortBy('producto_id');

            $productos = Producto::whereIn(
                'id',
                $productosSolicitados->pluck('producto_id')
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $detalles = [];

            foreach ($productosSolicitados as $item) {
                $producto = $productos->get($item['producto_id']);
                $cantidad = (int) $item['cantidad'];

                if (!$producto || !$producto->activo) {
                    throw ValidationException::withMessages([
                        'productos' => 'Uno de los productos no está disponible.',
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'productos' => "Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock}.",
                    ]);
                }

                $precio = (float) $producto->precio_venta;
                $importe = round($precio * $cantidad, 2);

                $subtotal += $importe;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'subtotal' => $importe,
                ];
            }

            $total = round($subtotal, 2);

            // Validar la suma de los métodos de pago.
            $pagos = collect($datos['pagos']);

            $totalPagado = round(
                $pagos->sum(fn ($pago) => (float) $pago['importe']),
                2
            );

            if (abs($totalPagado - $total) > 0.009) {
                throw ValidationException::withMessages([
                    'pagos' => 'La suma de los pagos debe ser exactamente igual al total de la venta. Total: S/ '
                        . number_format($total, 2)
                        . ' | Pagado: S/ '
                        . number_format($totalPagado, 2),
                ]);
            }

            // Compatibilidad con el campo antiguo metodo_pago.
            $metodos = $pagos->pluck('metodo_pago')->unique()->values();

            $metodoPrincipal = $metodos->count() === 1
                ? $metodos->first()
                : 'mixto';

            // Crear venta principal.
            $venta = Venta::create([
                'codigo' => 'TV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'usuario_id' => Auth::id(),
                'subtotal' => $subtotal,
                'total' => $total,
                'metodo_pago' => $metodoPrincipal,
                'monto_recibido' => $total,
                'vuelto' => 0,
                'estado' => 'completada',
            ]);

            // Guardar cada parte del pago.
            foreach ($pagos as $pago) {
                VentaPago::create([
                    'venta_id' => $venta->id,
                    'registrado_por' => Auth::id(),
                    'metodo_pago' => $pago['metodo_pago'],
                    'importe' => round((float) $pago['importe'], 2),
                    'created_at' => now(),
                ]);
            }

            // Registrar detalles y descontar inventario una sola vez.
            foreach ($detalles as $detalle) {
                $producto = $detalle['producto'];

                $stockAnterior = (int) $producto->stock;
                $stockNuevo = $stockAnterior - $detalle['cantidad'];

                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'nombre_producto' => $producto->nombre,
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio'],
                    'costo_unitario' => $producto->precio_compra,
                    'subtotal' => $detalle['subtotal'],
                ]);

                $producto->update([
                    'stock' => $stockNuevo,
                    'actualizado_por' => Auth::id(),
                ]);

                Movimiento::create([
                    'producto_id' => $producto->id,
                    'tipo' => 'salida',
                    'cantidad' => $detalle['cantidad'],
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'motivo' => 'Venta ' . $venta->codigo,
                    'registrado_por' => Auth::id(),
                ]);
            }

            return $venta;
        });

        return redirect()
            ->route('tienda.ventas.show', $venta)
            ->with('success', 'Venta registrada correctamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load([
            'detalles',
            'usuario',
            'pagos.registradoPor',
        ]);

        return view('tienda.ventas.show', compact('venta'));
    }

    public function anular(Request $request, Venta $venta)
    {
        abort_unless(
            Auth::user()->role === 'admin',
            403,
            'Solo el administrador puede anular ventas.'
        );

        $datos = $request->validate([
            'motivo_anulacion' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($venta, $datos) {

            $venta = Venta::whereKey($venta->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($venta->estado !== 'completada') {
                throw ValidationException::withMessages([
                    'venta' => 'Esta venta ya fue anulada o no se puede modificar.',
                ]);
            }

            $detalles = $venta->detalles()
                ->orderBy('producto_id')
                ->get();

            $productos = Producto::whereIn(
                'id',
                $detalles->pluck('producto_id')
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($detalles as $detalle) {
                $producto = $productos->get($detalle->producto_id);

                if (!$producto) {
                    throw ValidationException::withMessages([
                        'venta' => 'No se encontró uno de los productos de la venta.',
                    ]);
                }

                $stockAnterior = (int) $producto->stock;
                $stockNuevo = $stockAnterior + (int) $detalle->cantidad;

                $producto->update([
                    'stock' => $stockNuevo,
                    'actualizado_por' => Auth::id(),
                ]);

                Movimiento::create([
                    'producto_id' => $producto->id,
                    'tipo' => 'entrada',
                    'cantidad' => $detalle->cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'motivo' => 'Anulación de venta ' . $venta->codigo,
                    'registrado_por' => Auth::id(),
                ]);
            }

            $venta->update([
                'estado' => 'anulada',
                'anulada_por' => Auth::id(),
                'anulada_en' => now(),
                'motivo_anulacion' => $datos['motivo_anulacion'],
            ]);
        });

        return redirect()
            ->route('tienda.ventas.show', $venta)
            ->with('success', 'Venta anulada correctamente. El inventario fue restaurado.');
    }
}
