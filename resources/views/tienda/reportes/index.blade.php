
@extends('layouts.app')

@section('title', 'Reportes | TIENDA')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                📈 REPORTES
            </h1>
            <p class="mt-2 text-slate-400">
                Análisis de ventas, ganancias e inventario.
            </p>
        </div>

        <a href="{{ route('tienda.dashboard') }}"
           class="inline-flex items-center gap-2 self-start rounded-lg border border-slate-600 bg-slate-800 px-4 py-2 text-sm font-semibold text-cyan-400 transition hover:border-cyan-500 hover:bg-slate-700">
            ← Volver a la TIENDA
        </a>
    </div>

    {{-- FILTROS --}}
    <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">

        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">
                Filtrar reportes
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Selecciona el período que deseas consultar.
            </p>
        </div>

        <form method="GET" action="{{ route('tienda.reportes.index') }}"
              class="grid grid-cols-1 items-end gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Desde
                </label>
                <input type="date"
                       name="desde"
                       value="{{ $desde }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Hasta
                </label>
                <input type="date"
                       name="hasta"
                       value="{{ $hasta }}"
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-cyan-500 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                    Consultar
                </button>

                <a href="{{ route('tienda.reportes.index') }}"
                   class="rounded-lg border border-slate-600 bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-slate-700">
                    Limpiar
                </a>
            </div>

        </form>
    </div>

    {{-- RESUMEN DE VENTAS --}}
    <div>
        <h2 class="mb-4 text-lg font-bold text-white">
            Resumen comercial
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- VENTAS --}}
            <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Ventas completadas</p>
                    <span class="text-2xl">🛒</span>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-white">
                    {{ $totalVentas }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">
                    Operaciones comerciales
                </p>
            </div>

            {{-- INGRESOS --}}
            <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Ingresos</p>
                    <span class="text-2xl">💰</span>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-cyan-400">
                    S/ {{ number_format($ingresos, 2) }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">
                    Total de ventas completadas
                </p>
            </div>

            {{-- COSTOS --}}
            <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Costo de productos</p>
                    <span class="text-2xl">📦</span>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-yellow-400">
                    S/ {{ number_format($costos, 2) }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">
                    Costo de unidades vendidas
                </p>
            </div>

            {{-- GANANCIA --}}
            <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Ganancia bruta</p>
                    <span class="text-2xl">📈</span>
                </div>
                <h3 class="mt-3 text-3xl font-bold {{ $ganancia >= 0 ? 'text-green-400' : 'text-red-400' }}">
                    S/ {{ number_format($ganancia, 2) }}
                </h3>
                <p class="mt-2 text-xs text-slate-500">
                    Ingresos menos costo de productos
                </p>
            </div>

        </div>
    </div>

    {{-- INDICADORES ADICIONALES --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400">Unidades vendidas</p>
                    <h3 class="mt-2 text-3xl font-bold text-cyan-400">
                        {{ $productosVendidos }}
                    </h3>
                </div>
                <span class="text-3xl">📦</span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400">Ventas anuladas</p>
                    <h3 class="mt-2 text-3xl font-bold text-red-400">
                        {{ $anulaciones }}
                    </h3>
                </div>
                <span class="text-3xl">❌</span>
            </div>
        </div>

    </div>

    {{-- PRODUCTOS MÁS VENDIDOS --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                🏆 Productos más vendidos
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Productos con mayor cantidad de unidades vendidas.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Producto</th>
                        <th class="px-5 py-4">Unidades</th>
                        <th class="px-5 py-4">Ingresos</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($productosTop as $producto)
                        <tr class="transition hover:bg-slate-800/50">
                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $producto->nombre_producto }}
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                {{ $producto->unidades }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-green-400">
                                S/ {{ number_format($producto->ingresos, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-slate-400">
                                No hay ventas en el período seleccionado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- VENTAS POR DÍA --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                📅 Ventas por día
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Resumen diario de las operaciones comerciales.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Fecha</th>
                        <th class="px-5 py-4">Cantidad de ventas</th>
                        <th class="px-5 py-4">Ingresos</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($ventasPorDia as $dia)
                        <tr class="transition hover:bg-slate-800/50">
                            <td class="px-5 py-4 text-slate-300">
                                {{ $dia->fecha }}
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                {{ $dia->cantidad }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-green-400">
                                S/ {{ number_format($dia->ingresos, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-slate-400">
                                Sin registros disponibles.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- ALERTAS DE INVENTARIO --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                ⚠️ Alertas de inventario
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Productos que requieren reposición o revisión.
            </p>
        </div>

        <div class="p-5">

            <div class="mb-5 rounded-lg border border-red-500/30 bg-red-500/10 p-4">
                <p class="text-sm text-slate-300">
                    Productos agotados
                </p>
                <p class="mt-1 text-2xl font-bold text-red-400">
                    {{ $productosAgotados }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">

                    <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-4">Producto</th>
                            <th class="px-5 py-4">Categoría</th>
                            <th class="px-5 py-4">Stock actual</th>
                            <th class="px-5 py-4">Stock mínimo</th>
                            <th class="px-5 py-4">Estado</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @forelse($stockBajo as $producto)
                            <tr class="transition hover:bg-slate-800/50">

                                <td class="px-5 py-4 font-semibold text-white">
                                    {{ $producto->nombre }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                </td>

                                <td class="px-5 py-4 font-bold text-white">
                                    {{ $producto->stock }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $producto->stock_minimo }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($producto->stock == 0)
                                        <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                            Agotado
                                        </span>
                                    @else
                                        <span class="rounded-full bg-yellow-500/10 px-3 py-1 text-xs font-semibold text-yellow-400">
                                            Stock bajo
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                    No hay alertas de stock bajo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
