@extends('customer.auth.layout')

@section('title', 'Mi portal | CLAN OF GAMERS')

@section('content')

    @php
        $account = auth('customer_accounts')->user();
        $customer = $account->customer;
    @endphp

    <div class="space-y-5">

        {{-- BIENVENIDA --}}
        <div class="rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-xl">

            <div class="mb-4 text-4xl">🎮</div>

            <h2 class="text-2xl font-bold text-white">
                ¡Bienvenido, {{ $customer->full_name }}!
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Este es tu espacio personal de CLAN OF GAMERS.
            </p>

            <div class="mt-5 rounded-lg bg-slate-800 p-4">
                <p class="text-xs text-slate-400">Tu código de cliente</p>

                <p class="mt-1 text-xl font-bold text-cyan-400">
                    {{ $customer->customer_code }}
                </p>
            </div>

            {{-- MI CÓDIGO QR PERSONAL --}}
            <div class="mt-4 rounded-lg border border-cyan-500/30 bg-slate-800 p-5 text-center">

                <p class="text-sm font-bold text-white">
                    📱 Mi código QR personal
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Presenta este código al asesor para identificar tu cuenta.
                </p>

                <div class="mx-auto mt-4 flex w-fit rounded-xl bg-white p-3">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(220)->margin(2)->generate($account->qr_token) !!}
                </div>

                <p class="mt-3 text-xs text-cyan-400">
                    Código único de identificación
                </p>

            </div>

        </div>

        {{-- OPCIONES DE CUENTA --}}
        <div class="rounded-2xl border border-slate-700 bg-slate-900 p-5">

            <h3 class="mb-4 text-lg font-bold text-white">
                Mi cuenta
            </h3>

            <div class="grid grid-cols-1 gap-3">

                {{-- MIS DATOS --}}
                <div class="rounded-lg bg-slate-800 p-4">
                    <p class="font-semibold text-white">
                        👤 Mis datos
                    </p>

                    <p class="mt-1 text-sm text-slate-400">
                        {{ $customer->full_name }}
                    </p>

                    <p class="text-sm text-slate-400">
                        Usuario: {{ $account->username }}
                    </p>
                </div>

                {{-- MIS MEMBRESÍAS --}}
                <a href="{{ route('customer.memberships') }}"
                    class="block rounded-lg border border-slate-700 bg-slate-800 p-4 transition hover:border-cyan-400 hover:bg-slate-700">

                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-white">
                            🎟️ Mis membresías
                        </p>

                        <span class="text-cyan-400">→</span>
                    </div>

                    <p class="mt-2 text-sm text-slate-400">
                        Consulta tu plan, vencimiento y beneficios.
                    </p>

                </a>

                {{-- PLANES DISPONIBLES --}}
                <a href="{{ route('customer.plans') }}"
                    class="block rounded-lg border border-slate-700 bg-slate-800 p-4 transition hover:border-cyan-400 hover:bg-slate-700">

                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-white">
                            🕹️ Planes disponibles
                        </p>

                        <span class="text-cyan-400">→</span>
                    </div>

                    <p class="mt-2 text-sm text-slate-400">
                        Explora los planes, selecciona uno y solicita tu membresía.
                    </p>

                </a>

                {{-- MIS SOLICITUDES --}}
                <a href="{{ route('customer.membership-requests') }}"
                    class="block rounded-lg border border-slate-700 bg-slate-800 p-4 transition hover:border-cyan-400 hover:bg-slate-700">

                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-white">
                            📋 Mis solicitudes
                        </p>

                        <span class="text-cyan-400">→</span>
                    </div>

                    <p class="mt-2 text-sm text-slate-400">
                        Consulta el estado de tus solicitudes de membresía.
                    </p>

                </a>

            </div>

        </div>

        {{-- CERRAR SESIÓN --}}
        <form action="{{ route('customer.logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="w-full rounded-lg bg-red-900/40 px-4 py-3 font-semibold text-red-400 transition hover:bg-red-700 hover:text-white">

                🚪 Cerrar sesión

            </button>
        </form>

    </div>

@endsection
