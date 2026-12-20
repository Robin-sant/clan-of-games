@extends('layouts.app')

@section('title', 'Editar categoría | TIENDA')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">

    <div>
        <a href="{{ route('tienda.categorias.index') }}" class="text-cyan-400 hover:underline">
            ← Volver a categorías
        </a>

        <h1 class="mt-3 text-3xl font-bold text-cyan-400">Editar categoría</h1>
    </div>

    @if($errors->any())
        <div class="rounded-lg bg-red-900/40 p-4 text-red-300">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('tienda.categorias.update', $categoria) }}" method="POST"
          class="space-y-5 rounded-xl border border-slate-700 bg-slate-900 p-6">

        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block font-semibold">Nombre de la categoría *</label>
            <input type="text" name="nombre"
                   value="{{ old('nombre', $categoria->nombre) }}" required maxlength="100"
                   class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
        </div>

        <div>
            <label class="mb-2 block font-semibold">Descripción</label>
            <textarea name="descripcion" rows="4"
                      class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">{{ old('descripcion', $categoria->descripcion) }}</textarea>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit"
                    class="rounded-lg bg-cyan-600 px-6 py-3 font-semibold hover:bg-cyan-500">
                Guardar cambios
            </button>

            <a href="{{ route('tienda.categorias.index') }}"
               class="rounded-lg bg-slate-700 px-6 py-3 font-semibold hover:bg-slate-600">
                Cancelar
            </a>
        </div>
    </form>

</div>
@endsection
