@extends('layouts.app')

@section('title', 'Nueva categoría | TIENDA')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">

    {{-- Encabezado --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                Nueva categoría
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                Registra una categoría para organizar los productos de TIENDA.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('tienda.categorias.index') }}"
               class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-600">
                ← Categorías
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
            <p class="mb-2 font-semibold">No se pudo registrar la categoría:</p>
            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('tienda.categorias.store') }}"
          method="POST"
          class="space-y-6 rounded-xl border border-slate-700 bg-slate-900 p-6">

        @csrf

        <div class="border-b border-slate-700 pb-4">
            <h2 class="font-semibold text-white">
                Información de la categoría
            </h2>
            <p class="mt-1 text-xs text-slate-400">
                Completa los datos solicitados para crear una nueva categoría.
            </p>
        </div>

        {{-- Nombre --}}
        <div>
            <label for="nombre" class="mb-2 block text-sm font-medium text-slate-300">
                Nombre de la categoría *
            </label>

            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre') }}"
                   required
                   maxlength="100"
                   autofocus
                   placeholder="Ejemplo: Gaseosas y bebidas"
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-500">

            <p class="mt-1 text-xs text-slate-500">
                Utiliza un nombre claro y fácil de identificar.
            </p>
        </div>

        {{-- Descripción --}}
        <div>
            <label for="descripcion" class="mb-2 block text-sm font-medium text-slate-300">
                Descripción
            </label>

            <textarea id="descripcion"
                      name="descripcion"
                      rows="4"
                      placeholder="Describe brevemente los productos que pertenecerán a esta categoría..."
                      class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-500">{{ old('descripcion') }}</textarea>
        </div>

        {{-- Información --}}
        <div class="rounded-lg border border-cyan-800/60 bg-cyan-950/30 p-4">
            <p class="text-sm font-semibold text-cyan-300">
                Información importante
            </p>
            <p class="mt-1 text-xs leading-5 text-slate-400">
                Una vez creada, podrás asignar esta categoría a los productos
                y modificar su información desde el módulo de categorías.
            </p>
        </div>

        {{-- Botones --}}
        <div class="flex flex-wrap gap-3 border-t border-slate-700 pt-5">
            <button type="submit"
                    class="rounded-lg bg-cyan-600 px-6 py-3 font-semibold text-white transition hover:bg-cyan-500">
                Guardar categoría
            </button>

            <a href="{{ route('tienda.categorias.index') }}"
               class="rounded-lg bg-slate-700 px-6 py-3 font-semibold text-white transition hover:bg-slate-600">
                Cancelar
            </a>
        </div>

    </form>
</div>
@endsection
