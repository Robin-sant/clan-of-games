<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\SessionConsumption;
use App\Models\Tienda\Producto;
use App\Models\Tienda\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SessionConsumptionController extends Controller
{
    /**
     * Verificar permisos sobre la sesión.
     */
    private function authorizeSession(Session $session): void
    {
        $user = Auth::user();

        $isAdmin = in_array($user->role, [
            'admin',
            'administrador',
            'administrator',
        ], true);

        abort_unless(
            $isAdmin || (int) $session->started_by === (int) $user->id,
            403,
            'No tienes permiso para administrar esta sesión.'
        );
    }

    /**
     * Agregar una golosina a una sesión activa.
     */
    public function store(Request $request, $sessionId)
    {
        $datos = $request->validate([
            'producto_id' => [
                'required',
                'integer',
                'exists:tienda_productos,id',
            ],
            'cantidad' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($datos, $sessionId) {

            $session = Session::whereKey($sessionId)
                ->lockForUpdate()
                ->firstOrFail();

            $this->authorizeSession($session);

            if ($session->status !== 'active') {
                throw ValidationException::withMessages([
                    'producto_id' => 'Solo puedes agregar golosinas a sesiones activas.',
                ]);
            }

            $producto = Producto::whereKey($datos['producto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$producto->activo) {
                throw ValidationException::withMessages([
                    'producto_id' => 'Este producto está desactivado.',
                ]);
            }

            $cantidad = (int) $datos['cantidad'];

            if ((int) $producto->stock < $cantidad) {
                throw ValidationException::withMessages([
                    'cantidad' => "Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock}.",
                ]);
            }

            $precio = round((float) $producto->precio_venta, 2);
            $subtotal = round($precio * $cantidad, 2);

            $stockAnterior = (int) $producto->stock;
            $stockNuevo = $stockAnterior - $cantidad;

            // Registrar consumo pendiente.
            SessionConsumption::create([
                'session_id' => $session->id,
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'subtotal' => $subtotal,
                'estado' => 'pendiente',
                'registrado_por' => Auth::id(),
            ]);

            // Descontar inventario inmediatamente.
            $producto->update([
                'stock' => $stockNuevo,
                'actualizado_por' => Auth::id(),
            ]);

            // Registrar movimiento de inventario.
            Movimiento::create([
                'producto_id' => $producto->id,
                'tipo' => 'salida',
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => 'Consumo sesión #' . $session->id,
                'registrado_por' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('sessions.index')
            ->with('success', 'Golosina agregada correctamente. El inventario fue actualizado.');
    }

    /**
     * Retirar un consumo pendiente y devolver el inventario.
     */
    public function destroy($sessionId, $consumptionId)
    {
        DB::transaction(function () use ($sessionId, $consumptionId) {

            $session = Session::whereKey($sessionId)
                ->lockForUpdate()
                ->firstOrFail();

            $this->authorizeSession($session);

            if ($session->status !== 'active') {
                throw ValidationException::withMessages([
                    'consumo' => 'No puedes modificar consumos de una sesión finalizada.',
                ]);
            }

            $consumo = SessionConsumption::whereKey($consumptionId)
                ->where('session_id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($consumo->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'consumo' => 'Este consumo ya fue cobrado o cancelado.',
                ]);
            }

            $producto = Producto::whereKey($consumo->producto_id)
                ->lockForUpdate()
                ->firstOrFail();

            $cantidad = (int) $consumo->cantidad;

            $stockAnterior = (int) $producto->stock;
            $stockNuevo = $stockAnterior + $cantidad;

            // Devolver unidades al inventario.
            $producto->update([
                'stock' => $stockNuevo,
                'actualizado_por' => Auth::id(),
            ]);

            // Registrar devolución en el historial.
            Movimiento::create([
                'producto_id' => $producto->id,
                'tipo' => 'entrada',
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => 'Cancelación de consumo sesión #' . $session->id,
                'registrado_por' => Auth::id(),
            ]);

            // Conservar historial del consumo.
            $consumo->update([
                'estado' => 'cancelado',
            ]);
        });

        return redirect()
            ->route('sessions.index')
            ->with('success', 'Consumo retirado. El inventario fue restaurado.');
    }
}
