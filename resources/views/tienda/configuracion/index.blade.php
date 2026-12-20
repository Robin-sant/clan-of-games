
@extends('layouts.app')

@section('title', 'Configuración | TIENDA')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                ⚙️ Configuración
            </h1>
            <p class="mt-2 text-slate-400">
                Administración de los datos generales y opciones de la tienda.
            </p>
        </div>

        <a href="{{ route('tienda.dashboard') }}"
           class="inline-flex items-center gap-2 self-start rounded-lg border border-slate-600 bg-slate-800 px-4 py-2 text-sm font-semibold text-cyan-400 transition hover:border-cyan-500 hover:bg-slate-700">
            ← Volver a la TIENDA
        </a>
    </div>

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-400">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- ERRORES --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
            <p class="mb-2 font-semibold">No se pudo guardar la configuración:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DATOS GENERALES --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-lg font-bold text-white">
                Datos generales de la tienda
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Información comercial y parámetros de inventario.
            </p>
        </div>

        <div class="p-5">

            {{-- VISTA PARA ADMINISTRADOR --}}
            @if(auth()->user()->role === 'admin')

                <form action="{{ route('tienda.configuracion.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- NOMBRE --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Nombre de la tienda
                            </label>

                            <input type="text"
                                name="nombre_tienda"
                                value="{{ old('nombre_tienda', $configuracion->nombre_tienda ?? 'TIENDA CLAN OF GAMERS') }}"
                                maxlength="255"
                                required
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                        </div>

                        {{-- TELÉFONO --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Teléfono
                            </label>

                            <input type="text"
                                name="telefono"
                                value="{{ old('telefono', $configuracion->telefono ?? '') }}"
                                maxlength="30"
                                placeholder="Número de contacto"
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-500">
                        </div>

                        {{-- DIRECCIÓN --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Dirección
                            </label>

                            <input type="text"
                                name="direccion"
                                value="{{ old('direccion', $configuracion->direccion ?? '') }}"
                                maxlength="255"
                                placeholder="Dirección del establecimiento"
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-500">
                        </div>

                        {{-- DESCRIPCIÓN --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Descripción
                            </label>

                            <input type="text"
                                name="descripcion"
                                value="{{ old('descripcion', $configuracion->descripcion ?? '') }}"
                                maxlength="255"
                                placeholder="Descripción de la tienda"
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-500">
                        </div>

                        {{-- MONEDA --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Moneda
                            </label>

                            <select name="moneda"
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">

                                <option value="PEN"
                                    {{ old('moneda', $configuracion->moneda ?? 'PEN') === 'PEN' ? 'selected' : '' }}>
                                    Sol peruano (PEN)
                                </option>

                            </select>
                        </div>

                        {{-- SÍMBOLO --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Símbolo monetario
                            </label>

                            <input type="text"
                                name="simbolo_moneda"
                                value="{{ old('simbolo_moneda', $configuracion->simbolo_moneda ?? 'S/') }}"
                                maxlength="5"
                                required
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">
                        </div>

                        {{-- STOCK MÍNIMO --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Stock mínimo general
                            </label>

                            <input type="number"
                                name="stock_minimo_general"
                                min="0"
                                value="{{ old('stock_minimo_general', $configuracion->stock_minimo_general ?? 5) }}"
                                required
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">

                            <p class="mt-1 text-xs text-slate-500">
                                Cantidad de referencia para las alertas de inventario.
                            </p>
                        </div>

                    </div>

                    {{-- ALERTAS --}}
                    <div class="mt-6 rounded-lg border border-slate-700 bg-slate-800/60 p-4">

                        <input type="hidden" name="alertas_stock" value="0">

                        <label class="flex cursor-pointer items-center gap-3">
                            <input type="checkbox"
                                name="alertas_stock"
                                value="1"
                                id="alertas_stock"
                                {{ old('alertas_stock', $configuracion->alertas_stock ?? true) ? 'checked' : '' }}
                                class="h-5 w-5 rounded border-slate-600 bg-slate-700 text-cyan-500 focus:ring-cyan-500">

                            <span>
                                <span class="block text-sm font-semibold text-white">
                                    Activar alertas de stock bajo
                                </span>
                                <span class="mt-1 block text-xs text-slate-400">
                                    Habilita la identificación de productos con existencias bajas.
                                </span>
                            </span>
                        </label>

                    </div>

                    {{-- BOTONES --}}
                    <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-700 pt-5">

                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-cyan-500 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                            ✓ Guardar configuración
                        </button>

                        <a href="{{ route('tienda.dashboard') }}"
                            class="rounded-lg border border-slate-600 bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-slate-700">
                            Cancelar
                        </a>

                    </div>

                </form>

            @else

                {{-- VISTA DE SOLO LECTURA PARA ASESORES --}}
                <div class="mb-5 rounded-lg border border-yellow-500/30 bg-yellow-500/10 p-4">
                    <p class="text-sm text-yellow-400">
                        <span class="font-bold">Información:</span>
                        Solo el administrador puede modificar la configuración de TIENDA.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Nombre de la tienda</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->nombre_tienda ?? 'TIENDA CLAN OF GAMERS' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Teléfono</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->telefono ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Dirección</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->direccion ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Descripción</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->descripcion ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Moneda</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->moneda ?? 'PEN' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Símbolo monetario</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->simbolo_moneda ?? 'S/' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Stock mínimo general</p>
                        <p class="mt-2 font-semibold text-white">
                            {{ $configuracion->stock_minimo_general ?? 5 }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Alertas de stock</p>
                        <p class="mt-2 font-semibold {{ ($configuracion->alertas_stock ?? true) ? 'text-green-400' : 'text-red-400' }}">
                            {{ ($configuracion->alertas_stock ?? true) ? 'Activadas' : 'Desactivadas' }}
                        </p>
                    </div>

                </div>

            @endif

        </div>
    </div>

</div>

@endsection
