@extends('layouts.app')

@section('title', 'Editar producto | TIENDA')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- Encabezado --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                Editar producto
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                Modifica la información del producto seleccionado.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('tienda.productos.index') }}"
               class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-600">
                ← Productos
            </a>

            <a href="{{ route('tienda.dashboard') }}"
               class="rounded-lg border border-cyan-500 px-4 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-500/10">
                Panel de TIENDA
            </a>
        </div>
    </div>

    {{-- Errores --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-700 bg-red-900/30 p-4 text-red-300">
            <p class="mb-2 font-semibold">Revisa los siguientes errores:</p>
            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('tienda.productos.update', $producto) }}"
          method="POST"
          enctype="multipart/form-data"
          class="grid grid-cols-1 gap-5 rounded-xl border border-slate-700 bg-slate-900 p-6 md:grid-cols-2">

        @csrf
        @method('PUT')

        {{-- Nombre --}}
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Nombre del producto *
            </label>
            <input type="text"
                   name="nombre"
                   value="{{ old('nombre', $producto->nombre) }}"
                   required
                   maxlength="150"
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">
        </div>

        {{-- Categoría --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Categoría *
            </label>
            <select name="categoria_id"
                    required
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- SKU --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Código SKU
            </label>
            <input type="text"
                   name="codigo_sku"
                   value="{{ old('codigo_sku', $producto->codigo_sku) }}"
                   maxlength="60"
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">
        </div>

        {{-- Precio compra --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Precio de compra (S/) *
            </label>
            <input type="number"
                   name="precio_compra"
                   step="0.01"
                   min="0"
                   value="{{ old('precio_compra', $producto->precio_compra) }}"
                   required
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">
        </div>

        {{-- Precio venta --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Precio de venta (S/) *
            </label>
            <input type="number"
                   name="precio_venta"
                   step="0.01"
                   min="0.01"
                   value="{{ old('precio_venta', $producto->precio_venta) }}"
                   required
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">
        </div>

        {{-- Stock actual --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Stock actual
            </label>
            <input type="number"
                   value="{{ $producto->stock }}"
                   disabled
                   class="w-full cursor-not-allowed rounded-lg border border-slate-700 bg-slate-800 p-3 text-slate-400">
            <p class="mt-1 text-xs text-cyan-400">
                El stock se modifica desde el módulo Inventario.
            </p>
        </div>

        {{-- Stock mínimo --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Stock mínimo *
            </label>
            <input type="number"
                   name="stock_minimo"
                   min="0"
                   value="{{ old('stock_minimo', $producto->stock_minimo) }}"
                   required
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">
        </div>

        {{-- Fotografía --}}
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Fotografía del producto
            </label>

            @if($producto->fotografia)
                <div class="mb-3">
                    <p class="mb-2 text-xs text-slate-400">Fotografía actual:</p>
                    <img src="{{ asset('storage/'.$producto->fotografia) }}"
                         alt="{{ $producto->nombre }}"
                         class="h-28 w-28 rounded-lg border border-slate-700 object-cover">
                </div>
            @else
                <p class="mb-3 text-sm text-slate-500">
                    Este producto todavía no tiene fotografía.
                </p>
            @endif

            <input type="file"
                   name="fotografia"
                   accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-sm text-slate-300">
            <p class="mt-1 text-xs text-slate-500">
                Selecciona una imagen nueva si deseas reemplazar la actual.
            </p>
        </div>

        {{-- Descripción --}}
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Descripción
            </label>
            <textarea name="descripcion"
                      rows="4"
                      class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none focus:border-cyan-500">{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>

        {{-- Estado --}}
        <div class="md:col-span-2">
            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-700 bg-slate-800 p-4">
                <input type="checkbox"
                       name="activo"
                       value="1"
                       @checked(old('activo', $producto->activo))
                       class="h-5 w-5 accent-cyan-500">
                <span>
                    <span class="block font-medium text-white">
                        Producto disponible
                    </span>
                    <span class="text-xs text-slate-400">
                        Permite que el producto pueda utilizarse en nuevas ventas.
                    </span>
                </span>
            </label>
        </div>

        {{-- Botones --}}
        <div class="flex flex-wrap gap-3 border-t border-slate-700 pt-5 md:col-span-2">
            <button type="submit"
                    class="rounded-lg bg-cyan-600 px-6 py-3 font-semibold text-white transition hover:bg-cyan-500">
                Guardar cambios
            </button>

            <a href="{{ route('tienda.productos.index') }}"
               class="rounded-lg bg-slate-700 px-6 py-3 font-semibold text-white transition hover:bg-slate-600">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
