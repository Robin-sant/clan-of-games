@extends('layouts.app')

@section('title', 'Agregar producto | TIENDA')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                📦 Agregar producto
            </h1>
            <p class="mt-2 text-slate-400">
                Registra un nuevo producto en el catálogo de TIENDA.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a href="{{ route('tienda.productos.index') }}"
               class="rounded-lg border border-slate-600 bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-300 transition hover:bg-slate-700">
                ← Productos
            </a>

            <a href="{{ route('tienda.dashboard') }}"
               class="rounded-lg border border-cyan-500/40 bg-slate-800 px-4 py-2 text-sm font-semibold text-cyan-400 transition hover:border-cyan-500 hover:bg-slate-700">
                Panel de TIENDA
            </a>

        </div>
    </div>

    {{-- ERRORES --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">

            <p class="mb-2 font-semibold">
                No se pudo registrar el producto:
            </p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- FORMULARIO --}}
    <form action="{{ route('tienda.productos.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        @csrf

        {{-- DATOS GENERALES --}}
        <div class="border-b border-slate-700 px-6 py-5">
            <h2 class="text-lg font-bold text-white">
                Información del producto
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Completa los datos principales del producto.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

            {{-- NOMBRE --}}
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Nombre del producto *
                </label>

                <input type="text"
                       name="nombre"
                       value="{{ old('nombre') }}"
                       maxlength="150"
                       required
                       placeholder="Ejemplo: Gaseosa Coca Cola 500 ml"
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
            </div>

            {{-- CATEGORÍA --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Categoría *
                </label>

                <select name="categoria_id"
                        required
                        class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">

                    <option value="">Seleccionar categoría</option>

                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}"
                            @selected(old('categoria_id') == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- SKU --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Código SKU
                </label>

                <input type="text"
                       name="codigo_sku"
                       value="{{ old('codigo_sku') }}"
                       maxlength="60"
                       placeholder="Ejemplo: PROD-001"
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-500">
            </div>

            {{-- PRECIO COMPRA --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Precio de compra (S/) *
                </label>

                <input type="number"
                       name="precio_compra"
                       step="0.01"
                       min="0"
                       value="{{ old('precio_compra', 0) }}"
                       required
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">
            </div>

            {{-- PRECIO VENTA --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Precio de venta (S/) *
                </label>

                <input type="number"
                       name="precio_venta"
                       step="0.01"
                       min="0.01"
                       value="{{ old('precio_venta') }}"
                       required
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">
            </div>

            {{-- STOCK INICIAL --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Stock inicial *
                </label>

                <input type="number"
                       name="stock"
                       min="0"
                       value="{{ old('stock', 0) }}"
                       required
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">

                <p class="mt-1 text-xs text-slate-500">
                    Cantidad inicial disponible.
                </p>
            </div>

            {{-- STOCK MÍNIMO --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Stock mínimo *
                </label>

                <input type="number"
                       name="stock_minimo"
                       min="0"
                       value="{{ old('stock_minimo', 5) }}"
                       required
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">

                <p class="mt-1 text-xs text-slate-500">
                    Nivel para identificar existencias bajas.
                </p>
            </div>

            {{-- FOTOGRAFÍA --}}
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Fotografía del producto
                </label>

                <input type="file"
                       name="fotografia"
                       accept="image/*"
                       class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-500 file:px-4 file:py-2 file:font-semibold file:text-slate-950 hover:file:bg-cyan-400">

                <p class="mt-2 text-xs text-slate-500">
                    Selecciona una imagen para identificar visualmente el producto.
                </p>
            </div>

            {{-- DESCRIPCIÓN --}}
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Descripción
                </label>

                <textarea name="descripcion"
                          rows="4"
                          placeholder="Detalles adicionales del producto..."
                          class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-500">{{ old('descripcion') }}</textarea>
            </div>

        </div>

        {{-- BOTONES --}}
        <div class="flex flex-wrap gap-3 border-t border-slate-700 bg-slate-800/40 px-6 py-5">

            <button type="submit"
                    class="rounded-lg bg-cyan-500 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                ✓ Guardar producto
            </button>

            <a href="{{ route('tienda.productos.index') }}"
               class="rounded-lg border border-slate-600 bg-slate-800 px-6 py-3 text-sm font-semibold text-slate-300 transition hover:bg-slate-700">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection
