@extends('layouts.app')

@section('title', 'TIENDA | CLAN OF GAMERS')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div>
        <h1 class="text-3xl font-bold text-cyan-400">
            🛒 TIENDA
        </h1>

        <p class="mt-2 text-slate-400">
            Administración independiente de productos, ventas e inventario.
        </p>
    </div>

    {{-- MÓDULOS --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

        {{-- PRODUCTOS --}}
        <a href="{{ route('tienda.productos.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">📦</div>
            <h2 class="text-xl font-bold text-white">Productos</h2>
            <p class="mt-2 text-sm text-slate-400">
                Registrar, editar y administrar productos.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Ingresar →
            </span>
        </a>

        {{-- VENTAS --}}
        <a href="{{ route('tienda.ventas.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">🛒</div>
            <h2 class="text-xl font-bold text-white">Ventas</h2>
            <p class="mt-2 text-sm text-slate-400">
                Registrar ventas, consultar historial y anular operaciones.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Ingresar →
            </span>
        </a>

        {{-- INVENTARIO --}}
        <a href="{{ route('tienda.inventario.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">📊</div>
            <h2 class="text-xl font-bold text-white">Inventario</h2>
            <p class="mt-2 text-sm text-slate-400">
                Registrar entradas, salidas y ajustes de productos.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Ingresar →
            </span>
        </a>

        {{-- STOCK --}}
        <a href="{{ route('tienda.inventario.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">🏷️</div>
            <h2 class="text-xl font-bold text-white">Stock</h2>
            <p class="mt-2 text-sm text-slate-400">
                Consultar existencias, productos agotados y alertas.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Consultar →
            </span>
        </a>

        {{-- REPORTES --}}
        <a href="{{ route('tienda.reportes.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">📈</div>
            <h2 class="text-xl font-bold text-white">Reportes</h2>
            <p class="mt-2 text-sm text-slate-400">
                Consultar ingresos, costos, ganancias y productos vendidos.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Ingresar →
            </span>
        </a>

        {{-- CATEGORÍAS --}}
        <a href="{{ route('tienda.categorias.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">🏷️</div>
            <h2 class="text-xl font-bold text-white">Categorías</h2>
            <p class="mt-2 text-sm text-slate-400">
                Crear, organizar y administrar categorías de productos.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Ingresar →
            </span>
        </a>

        {{-- CONFIGURACIÓN --}}
        <a href="{{ route('tienda.configuracion.index') }}"
            class="block rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-3 text-4xl">⚙️</div>
            <h2 class="text-xl font-bold text-white">Configuración</h2>
            <p class="mt-2 text-sm text-slate-400">
                Administrar información y opciones de TIENDA.
            </p>
            <span class="mt-4 inline-block text-sm font-semibold text-cyan-400">
                Ingresar →
            </span>
        </a>

    </div>

</div>

@endsection
