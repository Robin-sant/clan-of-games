@extends('layouts.app')

@section('title', 'Categorías | TIENDA')

@section('content')
<div class="w-full space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-cyan-400 sm:text-3xl">
                Categorías
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                Organiza los productos de TIENDA.
            </p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('tienda.dashboard') }}"
               class="rounded-lg border border-cyan-500 px-4 py-3 text-center text-sm font-semibold text-cyan-400 hover:bg-cyan-500/10">
                ← Panel TIENDA
            </a>

            <a href="{{ route('tienda.categorias.create') }}"
               class="rounded-lg bg-cyan-600 px-5 py-3 text-center font-semibold text-white hover:bg-cyan-500">
                + Nueva categoría
            </a>
        </div>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-700 bg-green-900/30 p-4 text-sm text-green-300">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-700 bg-red-900/30 p-4 text-sm text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-700 bg-red-900/30 p-4 text-red-300">
            <p class="mb-2 font-semibold">Se encontraron errores:</p>
            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RESUMEN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Categorías registradas</p>
            <p class="mt-2 text-3xl font-bold text-white">
                {{ $categorias->total() }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Productos asociados en esta página</p>
            <p class="mt-2 text-3xl font-bold text-cyan-400">
                {{ $categorias->sum('productos_count') }}
            </p>
        </div>
    </div>

    {{-- VISTA CELULAR --}}
    <div class="space-y-3 md:hidden">

        <h2 class="font-semibold text-white">
            Listado de categorías
        </h2>

        @forelse($categorias as $categoria)
            <div class="space-y-4 rounded-xl border border-slate-700 bg-slate-900 p-4">

                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="break-words font-bold text-white">
                            {{ $categoria->nombre }}
                        </h3>

                        <p class="mt-1 break-words text-sm text-slate-400">
                            {{ $categoria->descripcion ?: 'Sin descripción' }}
                        </p>
                    </div>

                    @if($categoria->activo)
                        <span class="shrink-0 rounded-full bg-green-900/40 px-3 py-1 text-xs font-semibold text-green-400">
                            Activa
                        </span>
                    @else
                        <span class="shrink-0 rounded-full bg-red-900/40 px-3 py-1 text-xs font-semibold text-red-400">
                            Inactiva
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between border-t border-slate-700 pt-3">
                    <span class="text-sm text-slate-400">Productos asociados</span>
                    <span class="font-bold text-cyan-400">
                        {{ $categoria->productos_count }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-700 pt-3">
                    <a href="{{ route('tienda.categorias.edit', $categoria) }}"
                       class="flex-1 rounded-lg bg-cyan-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-cyan-500">
                        Editar
                    </a>

                    <form action="{{ route('tienda.categorias.toggle', $categoria) }}"
                          method="POST"
                          class="flex-1"
                          onsubmit="return confirm('¿Deseas cambiar el estado de esta categoría?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="w-full rounded-lg px-3 py-2 text-sm font-semibold
                                {{ $categoria->activo
                                    ? 'bg-red-900/40 text-red-400 hover:bg-red-900/70'
                                    : 'bg-green-900/40 text-green-400 hover:bg-green-900/70' }}">
                            {{ $categoria->activo ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <div class="rounded-xl border border-slate-700 bg-slate-900 p-8 text-center text-slate-400">
                Todavía no hay categorías registradas.
            </div>
        @endforelse

    </div>

    {{-- VISTA TABLET Y PC --}}
    <div class="hidden overflow-hidden rounded-xl border border-slate-700 bg-slate-900 md:block">

        <div class="border-b border-slate-700 p-5">
            <h2 class="font-semibold text-white">
                Listado de categorías
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-800 text-cyan-400">
                    <tr>
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Descripción</th>
                        <th class="p-4 text-center">Productos</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($categorias as $categoria)
                        <tr class="transition hover:bg-slate-800/50">

                            <td class="p-4 font-semibold text-white">
                                {{ $categoria->nombre }}
                            </td>

                            <td class="max-w-xs p-4 text-slate-400">
                                {{ $categoria->descripcion ?: 'Sin descripción' }}
                            </td>

                            <td class="p-4 text-center">
                                <span class="rounded-lg bg-slate-800 px-3 py-1 font-semibold text-cyan-300">
                                    {{ $categoria->productos_count }}
                                </span>
                            </td>

                            <td class="p-4 text-center">
                                @if($categoria->activo)
                                    <span class="rounded-full bg-green-900/40 px-3 py-1 text-xs font-semibold text-green-400">
                                        Activa
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-900/40 px-3 py-1 text-xs font-semibold text-red-400">
                                        Inactiva
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex items-center justify-center gap-4 whitespace-nowrap">

                                    <a href="{{ route('tienda.categorias.edit', $categoria) }}"
                                       class="font-semibold text-cyan-400 hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('tienda.categorias.toggle', $categoria) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas cambiar el estado de esta categoría?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="font-semibold hover:underline
                                                {{ $categoria->activo ? 'text-red-400' : 'text-green-400' }}">
                                            {{ $categoria->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                Todavía no hay categorías registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINACIÓN --}}
    @if($categorias->hasPages())
        <div class="overflow-x-auto rounded-lg border border-slate-800 bg-slate-900 p-4">
            {{ $categorias->links() }}
        </div>
    @endif

</div>
@endsection
