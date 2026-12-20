
@extends('layouts.app')

@section('title', 'Inventario | TIENDA')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                📊 INVENTARIO
            </h1>
            <p class="mt-2 text-slate-400">
                Control de existencias, entradas, salidas y movimientos.
            </p>
        </div>

        <a href="{{ route('tienda.dashboard') }}"
           class="inline-flex items-center gap-2 self-start rounded-lg border border-slate-600 bg-slate-800 px-4 py-2 text-sm font-semibold text-cyan-400 transition hover:border-cyan-500 hover:bg-slate-700">
            ← Volver a la TIENDA
        </a>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-400">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
            <p class="mb-2 font-semibold">No se pudo completar la operación:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- REGISTRAR MOVIMIENTO --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                Registrar movimiento de inventario
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Registra compras, retiros o correcciones de existencias.
            </p>
        </div>

        <div class="p-5">
            <form action="{{ route('tienda.inventario.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Producto
                        </label>

                        <select name="producto_id" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-3 text-white outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                            <option value="">Seleccionar producto</option>

                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }} (Stock: {{ $producto->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Tipo de movimiento
                        </label>

                        <select name="tipo" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-3 text-white outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                            <option value="">Seleccionar</option>
                            <option value="entrada" {{ old('tipo') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                            <option value="salida" {{ old('tipo') == 'salida' ? 'selected' : '' }}>Salida</option>
                            <option value="ajuste" {{ old('tipo') == 'ajuste' ? 'selected' : '' }}>Ajuste (stock final)</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Cantidad
                        </label>

                        <input type="number"
                            name="cantidad"
                            min="1"
                            value="{{ old('cantidad') }}"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-3 text-white outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">

                        <p class="mt-1 text-xs text-slate-500">
                            En ajuste, indica el stock final.
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Motivo
                        </label>

                        <input type="text"
                            name="motivo"
                            value="{{ old('motivo') }}"
                            maxlength="255"
                            placeholder="Compra, retiro, corrección..."
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-3 text-white placeholder-slate-500 outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                    </div>

                </div>

                <div class="mt-5">
                    <button type="submit"
                        class="rounded-lg bg-cyan-500 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                        Registrar movimiento →
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- EXISTENCIAS --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                Existencias de productos
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Consulta las cantidades disponibles y los niveles de stock.
            </p>
        </div>

        <div class="p-5">

            {{-- BUSCADOR --}}
            <form method="GET" action="{{ route('tienda.inventario.index') }}"
                class="mb-5 flex flex-col gap-3 sm:flex-row">

                <input type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar por nombre o SKU..."
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-cyan-500">

                <div class="flex gap-2">
                    <button type="submit"
                        class="rounded-lg bg-cyan-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-400">
                        Buscar
                    </button>

                    <a href="{{ route('tienda.inventario.index') }}"
                        class="rounded-lg border border-slate-600 bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-300 hover:bg-slate-700">
                        Limpiar
                    </a>
                </div>
            </form>

            {{-- TABLA DE EXISTENCIAS --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">

                    <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-4">Producto</th>
                            <th class="px-4 py-4">Categoría</th>
                            <th class="px-4 py-4">Stock actual</th>
                            <th class="px-4 py-4">Stock mínimo</th>
                            <th class="px-4 py-4">Estado</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">

                        @forelse($productos as $producto)
                            <tr class="transition hover:bg-slate-800/50">

                                <td class="px-4 py-4 font-semibold text-white">
                                    {{ $producto->nombre }}
                                </td>

                                <td class="px-4 py-4 text-slate-300">
                                    {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                </td>

                                <td class="px-4 py-4 font-bold text-white">
                                    {{ $producto->stock }}
                                </td>

                                <td class="px-4 py-4 text-slate-300">
                                    {{ $producto->stock_minimo }}
                                </td>

                                <td class="px-4 py-4">
                                    @if($producto->stock == 0)
                                        <span class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                            Agotado
                                        </span>
                                    @elseif($producto->stock <= $producto->stock_minimo)
                                        <span class="rounded-full border border-yellow-500/30 bg-yellow-500/10 px-3 py-1 text-xs font-semibold text-yellow-400">
                                            Stock bajo
                                        </span>
                                    @else
                                        <span class="rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-400">
                                            Disponible
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center">
                                    <p class="font-semibold text-slate-300">
                                        No hay productos registrados.
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Registra productos para controlar sus existencias.
                                    </p>
                                    <a href="{{ route('tienda.productos.create') }}"
                                        class="mt-3 inline-block text-sm font-semibold text-cyan-400 hover:text-cyan-300">
                                        Registrar producto →
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            @if($productos->hasPages())
                <div class="mt-5 border-t border-slate-700 pt-4">
                    {{ $productos->appends(request()->query())->links() }}
                </div>
            @endif

        </div>
    </div>

    {{-- HISTORIAL DE MOVIMIENTOS --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                Historial de movimientos
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Registro de cambios de inventario y usuarios responsables.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-4 py-4">Fecha</th>
                        <th class="px-4 py-4">Producto</th>
                        <th class="px-4 py-4">Movimiento</th>
                        <th class="px-4 py-4">Cantidad</th>
                        <th class="px-4 py-4">Stock anterior</th>
                        <th class="px-4 py-4">Stock nuevo</th>
                        <th class="px-4 py-4">Responsable</th>
                        <th class="px-4 py-4">Motivo</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($movimientos as $movimiento)
                        <tr class="transition hover:bg-slate-800/50">

                            <td class="whitespace-nowrap px-4 py-4 text-slate-300">
                                {{ $movimiento->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-white">
                                {{ $movimiento->producto->nombre ?? 'Producto no disponible' }}
                            </td>

                            <td class="px-4 py-4">
                                @if($movimiento->tipo === 'entrada')
                                    <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-400">
                                        Entrada
                                    </span>
                                @elseif($movimiento->tipo === 'salida')
                                    <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                        Salida
                                    </span>
                                @else
                                    <span class="rounded-full bg-yellow-500/10 px-3 py-1 text-xs font-semibold text-yellow-400">
                                        Ajuste
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4 font-bold text-white">
                                {{ $movimiento->cantidad }}
                            </td>

                            <td class="px-4 py-4 text-slate-300">
                                {{ $movimiento->stock_anterior }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-cyan-400">
                                {{ $movimiento->stock_nuevo }}
                            </td>

                            <td class="px-4 py-4 text-slate-300">
                                {{ $movimiento->responsable->full_name ?? 'Usuario' }}
                            </td>

                            <td class="px-4 py-4 text-slate-400">
                                {{ $movimiento->motivo ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center">
                                <div class="text-3xl">📋</div>
                                <p class="mt-2 font-semibold text-slate-300">
                                    Todavía no hay movimientos registrados.
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Aquí aparecerán las entradas, salidas y ajustes de inventario.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

        @if($movimientos->hasPages())
            <div class="border-t border-slate-700 px-5 py-4">
                {{ $movimientos->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
