<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Producto;
use App\Models\Tienda\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date|after_or_equal:desde',
        ]);

        $desde = $filtros['desde'] ?? null;
        $hasta = $filtros['hasta'] ?? null;

        $ventasQuery = Venta::where('estado', 'completada')
            ->when($desde, fn ($q) => $q->whereDate('created_at', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('created_at', '<=', $hasta));

        $totalVentas = (clone $ventasQuery)->count();

        $ingresos = (float) (clone $ventasQuery)->sum('total');

        $anulaciones = Venta::where('estado', 'anulada')
            ->when($desde, fn ($q) => $q->whereDate('created_at', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('created_at', '<=', $hasta))
            ->count();

        $detallesQuery = DB::table('tienda_venta_detalles')
            ->join('tienda_ventas', 'tienda_ventas.id', '=', 'tienda_venta_detalles.venta_id')
            ->where('tienda_ventas.estado', 'completada')
            ->when($desde, fn ($q) => $q->whereDate('tienda_ventas.created_at', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('tienda_ventas.created_at', '<=', $hasta));

        $costos = (float) (clone $detallesQuery)
            ->selectRaw('COALESCE(SUM(cantidad * costo_unitario), 0) as total')
            ->value('total');

        $ganancia = round($ingresos - $costos, 2);

        $productosVendidos = (int) (clone $detallesQuery)
            ->sum('tienda_venta_detalles.cantidad');

        $productosTop = (clone $detallesQuery)
            ->select(
                'tienda_venta_detalles.producto_id',
                'tienda_venta_detalles.nombre_producto'
            )
            ->selectRaw('SUM(tienda_venta_detalles.cantidad) as unidades')
            ->selectRaw('SUM(tienda_venta_detalles.subtotal) as ingresos')
            ->groupBy(
                'tienda_venta_detalles.producto_id',
                'tienda_venta_detalles.nombre_producto'
            )
            ->orderByDesc('unidades')
            ->limit(10)
            ->get();

        $ventasPorDia = (clone $ventasQuery)
            ->selectRaw('DATE(created_at) as fecha')
            ->selectRaw('COUNT(*) as cantidad')
            ->selectRaw('SUM(total) as ingresos')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('fecha')
            ->get();

        $stockBajo = Producto::with('categoria')
            ->where('activo', true)
            ->whereColumn('stock', '<=', 'stock_minimo')
            ->orderBy('stock')
            ->get();

        $productosAgotados = Producto::where('activo', true)
            ->where('stock', 0)
            ->count();

        return view('tienda.reportes.index', compact(
            'desde',
            'hasta',
            'totalVentas',
            'ingresos',
            'costos',
            'ganancia',
            'productosVendidos',
            'anulaciones',
            'productosTop',
            'ventasPorDia',
            'stockBajo',
            'productosAgotados'
        ));
    }
}
