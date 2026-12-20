@extends('layouts.app')

@section('title', 'Configuración | CLAN OF GAMERS')

@section('content')

<div class="w-full space-y-8 text-white">

    {{-- ENCABEZADO --}}
    <div>
        <h1 class="text-3xl font-bold">
            ⚙️ Configuración
        </h1>

        <p class="mt-2 text-slate-400">
            Administra los parámetros generales de CLAN OF GAMERS.
        </p>
    </div>

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="rounded-lg border border-emerald-700 bg-emerald-900/30 p-4 text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    {{-- OPCIONES DE CONFIGURACIÓN --}}
    <div class="grid w-full grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

        {{-- DATOS DEL NEGOCIO --}}
        <a href="{{ route('business-settings.index') }}"
           class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">
            <div class="mb-4 text-3xl">🏢</div>

            <h2 class="text-lg font-semibold">
                Datos del negocio
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Nombre comercial, logo, teléfono, dirección y datos del establecimiento.
            </p>

            <p class="mt-5 text-sm text-slate-500">
                Administrar datos del negocio →
            </p>
        </a>

        {{-- TARIFAS Y MÁQUINAS --}}
        <a href="{{ route('tariff-settings.index') }}"
           class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-4 text-3xl">🎮</div>

            <h2 class="text-lg font-semibold">
                Tarifas y máquinas
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Configuración de precios, tarifas por hora y parámetros de equipos.
            </p>

            <p class="mt-5 text-sm text-slate-500">
                Administrar tarifas y máquinas →
            </p>
        </a>

        {{-- USUARIOS Y PERMISOS --}}
        <a href="{{ route('users.index') }}"
           class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-4 text-3xl">👥</div>

            <h2 class="text-lg font-semibold">
                Usuarios y permisos
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Crear, editar, activar y desactivar cuentas de asesores.
            </p>

            <p class="mt-5 text-sm font-semibold text-cyan-400">
                Administrar usuarios →
            </p>
        </a>

        {{-- CAJA Y PAGOS --}}
        <a href="{{ route('admin.payment-methods.index') }}"
           class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-4 text-3xl">💳</div>

            <h2 class="text-lg font-semibold">
                Caja y pagos
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Métodos de pago y parámetros de caja.
            </p>

            <p class="mt-5 text-sm text-slate-500">
                Administrar métodos de pago →
            </p>
        </a>

        {{-- NOTIFICACIONES --}}
        <div class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">
        
            <div class="mb-4 text-3xl">🔔</div>

            <h2 class="text-lg font-semibold">
                Notificaciones
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Alertas de sesiones, membresías y avisos del sistema.
            </p>

            <p class="mt-5 text-sm text-slate-500">
                Administrar notificaciones →
            </p>
        </div>

        {{-- SEGURIDAD Y RESPALDOS --}}
        <div class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">

            <div class="mb-4 text-3xl">🛡️</div>

            <h2 class="text-lg font-semibold">
                Seguridad y respaldos
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Protección de cuentas, auditoría y copias de seguridad.
            </p>

            <p class="mt-5 text-sm text-slate-500">
                Administrar seguridad y respaldos →
            </p>
        </div>

    </div>

    {{-- INFORMACIÓN DEL SISTEMA --}}
    <div class="block rounded-xl border border-slate-700 bg-slate-900 p-6 transition hover:border-cyan-500 hover:bg-slate-800">

        <h3 class="font-semibold text-cyan-400">
            Información del sistema
        </h3>

        <p class="mt-3 text-sm text-slate-400">
            CLAN OF GAMERS · Panel de administración
        </p>

        <p class="mt-1 text-sm text-slate-500">
            Acceso exclusivo para administradores.
        </p>

    </div>

</div>

@endsection
