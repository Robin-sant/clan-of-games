
@extends('layouts.app')

@section('title', 'Productos | TIENDA')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                📦 PRODUCTOS
            </h1>
            <p class="mt-2 text-slate-400">
                Catálogo y administración de productos.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">

            <a href="{{ route('tienda.dashboard') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-600 bg-slate-800 px-4 py-3 text-sm font-semibold text-cyan-400 transition hover:border-cyan-500 hover:bg-slate-700">
                ← Volver a TIENDA
            </a>

            <a href="{{ route('tienda.productos.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-cyan-500 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                + Agregar producto
            </a>

        </div>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-400">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
            <p class="mb-2 font-semibold">Se encontraron errores:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- LISTADO --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-700 px-5 py-4">
            <div>
                <h2 class="text-lg font-bold text-white">
                    Catálogo de productos
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Productos registrados en TIENDA.
                </p>
            </div>

            <span class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-400">
                {{ $productos->total() }} registros
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Producto</th>
                        <th class="px-5 py-4">Categoría</th>
                        <th class="px-5 py-4">Precio compra</th>
                        <th class="px-5 py-4">Precio venta</th>
                        <th class="px-5 py-4">Stock</th>
                        <th class="px-5 py-4">Estado</th>
                        <th class="px-5 py-4">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($productos as $producto)

                        <tr class="transition hover:bg-slate-800/50">

                            {{-- PRODUCTO --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    @if($producto->fotografia)
                                        <img
                                            src="{{ asset('storage/' . $producto->fotografia) }}"
                                            alt="{{ $producto->nombre }}"
                                            class="h-12 w-12 rounded-lg border border-slate-700 object-cover">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-slate-800 text-2xl">
                                            📦
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-white">
                                            {{ $producto->nombre }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            SKU: {{ $producto->codigo_sku ?? 'Sin SKU' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- CATEGORÍA --}}
                            <td class="px-5 py-4 text-slate-300">
                                {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                            </td>

                            {{-- PRECIO COMPRA --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-300">
                                S/ {{ number_format($producto->precio_compra, 2) }}
                            </td>

                            {{-- PRECIO VENTA --}}
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-green-400">
                                S/ {{ number_format($producto->precio_venta, 2) }}
                            </td>

                            {{-- STOCK --}}
                            <td class="px-5 py-4">
                                <span class="font-bold {{ $producto->stock == 0 ? 'text-red-400' : ($producto->stock <= $producto->stock_minimo ? 'text-yellow-400' : 'text-green-400') }}">
                                    {{ $producto->stock }}
                                </span>
                            </td>

                            {{-- ESTADO --}}
                            <td class="px-5 py-4">
                                @if($producto->activo)
                                    <span class="rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-400">
                                        Disponible
                                    </span>
                                @else
                                    <span class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                        Desactivado
                                    </span>
                                @endif
                            </td>

                            {{-- ACCIONES --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                <a href="{{ route('tienda.productos.edit', $producto) }}"
                                   class="font-semibold text-cyan-400 transition hover:text-cyan-300">
                                    Editar
                                </a>

                                @if(in_array(auth()->user()->role, ['admin', 'administrador', 'administrator']))

                                    <form
                                        action="{{ route('tienda.productos.destroy', $producto) }}"
                                        method="POST"
                                        class="inline"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="ml-3 font-semibold text-red-400 transition hover:text-red-300">
                                            Eliminar
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="text-4xl">📦</div>

                                <p class="mt-3 font-semibold text-slate-300">
                                    Todavía no hay productos registrados.
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Agrega tu primer producto para comenzar.
                                </p>

                                <a href="{{ route('tienda.productos.create') }}"
                                   class="mt-4 inline-flex rounded-lg bg-cyan-500 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-cyan-400">
                                    + Agregar producto
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($productos->hasPages())
            <div class="border-t border-slate-700 px-5 py-4">
                {{ $productos->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
