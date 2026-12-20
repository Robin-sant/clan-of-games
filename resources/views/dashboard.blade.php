@extends('layouts.app')

@section('title', 'Dashboard | CLAN OF GAMERS')

@section('content')

<div class="w-full space-y-9 text-white">

    @if($isAdmin)

       <!--- DASHBOARD DEL ADMINISTRADOR ---->

        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold">Panel de control</h1>
                <p class="mt-2 text-slate-400">
                    Bienvenido, {{ auth()->user()->full_name }}
                </p>
            </div>

            
<div class="relative z-30">
    <details class="group relative">
        <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 transition hover:border-cyan-500">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cyan-900/50 text-lg">
                👤
            </div>

            <div class="text-left">
                <p class="max-w-[160px] truncate font-semibold text-white">
                    {{ auth()->user()->full_name }}
                </p>
                <p class="text-xs text-cyan-400">
                    Administrador
                </p>
            </div>

            <span class="text-slate-400 transition group-open:rotate-180">
                ▼
            </span>
        </summary>

        <div class="absolute right-0 mt-2 w-64 overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-2xl">
            <div class="border-b border-slate-700 p-4">
                <p class="font-semibold text-white">
                    {{ auth()->user()->full_name }}
                </p>
                <p class="mt-1 text-sm text-cyan-400">
                    Administrador
                </p>
            </div>

            <div class="p-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-lg bg-red-900/40 px-4 py-3 text-left font-semibold text-red-400 transition hover:bg-red-700 hover:text-white">
                        🚪 Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </details>
</div>

        </header>

        <section>
            <h2 class="mb-2 text-2xl font-semibold">
                Bienvenido a CLAN OF GAMERS
            </h2>
            <p class="text-slate-400">
                Centro de administración y gestión del negocio.
            </p>
        </section>

        {{-- ESTADÍSTICAS DE MÁQUINAS --}}
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Total de máquinas</p>
                <p class="mt-5 text-4xl font-bold text-cyan-400">
                    {{ $totalMachines }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Máquinas disponibles</p>
                <p class="mt-5 text-4xl font-bold text-emerald-400">
                    {{ $availableMachines }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Máquinas ocupadas</p>
                <p class="mt-5 text-4xl font-bold text-amber-400">
                    {{ $occupiedMachines }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">En mantenimiento</p>
                <p class="mt-5 text-4xl font-bold text-rose-400">
                    {{ $maintenanceMachines }}
                </p>
            </div>

        </section>

        {{-- RESUMEN DEL NEGOCIO --}}
        <section>
            <h2 class="mb-5 text-xl font-semibold">
                Resumen del negocio
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                    <p class="text-sm text-slate-400">Clientes registrados</p>
                    <p class="mt-5 text-4xl font-bold text-cyan-400">
                        {{ $totalCustomers }}
                    </p>
                </div>

            </div>
        </section>

        {{-- ACCESOS RÁPIDOS --}}
        <section>
            <h2 class="mb-5 text-xl font-semibold">
                Accesos rápidos
            </h2>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                <a href="{{ route('machines.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">🖥️ Gestión de máquinas</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Administrar equipos y disponibilidad.
                    </p>
                </a>

                <a href="{{ route('customers.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">👥 Gestión de clientes</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar y administrar clientes.
                    </p>
                </a>

                <a href="{{ route('membership-plans.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">🎟️ Planes de membresía</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Crear, editar y administrar planes.
                    </p>
                </a>

                <a href="{{ route('sessions.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">⏱️ Control de sesiones</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Iniciar y controlar tiempos de juego.
                    </p>
                </a>

                <a href="{{ route('cash-closing.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">💰 Gestión de caja</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar ingresos y movimientos.
                    </p>
                </a>

                <a href="{{ route('reports.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">📊 Reportes</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar información del negocio.
                    </p>
                </a>

            </div>
        </section>

        <footer class="border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
            CLAN OF GAMERS · Panel de administración
        </footer>

    @else

        {{-- ==========================================
             DASHBOARD DEL ASESOR
        =========================================== --}}

        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold">
                    Mi panel de asesor
                </h1>
                <p class="mt-2 text-slate-400">
                    Bienvenido, {{ auth()->user()->full_name }}
                </p>
            </div>

           
<div class="relative z-30">
    <details class="group relative">
        <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl border border-cyan-700 bg-cyan-950 px-4 py-3 transition hover:border-cyan-400">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cyan-900 text-lg">
                👤
            </div>

            <div class="text-left">
                <p class="max-w-[160px] truncate font-semibold text-white">
                    {{ auth()->user()->full_name }}
                </p>
                <p class="text-xs text-cyan-400">
                    Asesor
                </p>
            </div>

            <span class="text-cyan-400 transition group-open:rotate-180">
                ▼
            </span>
        </summary>

        <div class="absolute right-0 mt-2 w-64 overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-2xl">
            <div class="border-b border-slate-700 p-4">
                <p class="font-semibold text-white">
                    {{ auth()->user()->full_name }}
                </p>
                <p class="mt-1 text-sm text-cyan-400">
                    Asesor
                </p>
            </div>

            <div class="p-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-lg bg-red-900/40 px-4 py-3 text-left font-semibold text-red-400 transition hover:bg-red-700 hover:text-white">
                        🚪 Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </details>
</div>

        </header>

        <section>
            <h2 class="text-2xl font-semibold">
                Bienvenido a CLAN OF GAMERS
            </h2>
            <p class="mt-2 text-slate-400">
                Aquí puedes consultar tu actividad y gestionar tus operaciones.
            </p>
        </section>

        {{-- ESTADÍSTICAS PERSONALES --}}
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Mis sesiones</p>
                <p class="mt-5 text-4xl font-bold text-cyan-400">
                    {{ $myTotalSessions }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Sesiones activas</p>
                <p class="mt-5 text-4xl font-bold text-emerald-400">
                    {{ $myActiveSessions }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Sesiones finalizadas</p>
                <p class="mt-5 text-4xl font-bold text-amber-400">
                    {{ $myFinishedSessions }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Mis ingresos registrados</p>
                <p class="mt-5 text-4xl font-bold text-cyan-400">
                    S/ {{ number_format($myIncome, 2) }}
                </p>
            </div>

        </section>

        {{-- ESTADO DE LAS MÁQUINAS --}}
        <section>
            <h2 class="mb-5 text-xl font-semibold">
                Estado de las máquinas
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                    <p class="text-sm text-slate-400">Total de máquinas</p>
                    <p class="mt-4 text-3xl font-bold text-cyan-400">
                        {{ $totalMachines }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                    <p class="text-sm text-slate-400">Disponibles</p>
                    <p class="mt-4 text-3xl font-bold text-emerald-400">
                        {{ $availableMachines }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                    <p class="text-sm text-slate-400">Ocupadas</p>
                    <p class="mt-4 text-3xl font-bold text-amber-400">
                        {{ $occupiedMachines }}
                    </p>
                </div>

            </div>
        </section>

        {{-- HERRAMIENTAS DEL ASESOR --}}
        <section>
            <h2 class="mb-5 text-xl font-semibold">
                Mis herramientas de trabajo
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                <a href="{{ route('sessions.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">⏱️ Mis sesiones</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Gestionar sesiones de juego.
                    </p>
                </a>

                <a href="{{ route('customers.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">👥 Clientes</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar y registrar clientes.
                    </p>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">💳 Mis pagos</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar los pagos registrados.
                    </p>
                </a>

                <a href="{{ route('cash-closing.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">💰 Mi caja</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar y gestionar mi cierre diario.
                    </p>
                </a>

                <a href="{{ route('machines.index') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-400 hover:bg-slate-800">
                    <h3 class="font-semibold">🖥️ Máquinas</h3>
                    <p class="mt-3 text-sm text-slate-400">
                        Consultar equipos y disponibilidad.
                    </p>
                </a>

            </div>
        </section>

        <footer class="border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
            CLAN OF GAMERS · Panel de asesor
        </footer>

    @endif

</div>

@endsection
