@extends('customer.auth.layout')

@section('title', 'Mis membresías | CLAN OF GAMERS')

@section('content')

<div class="space-y-5">

    <div class="rounded-2xl border border-slate-700 bg-slate-900 p-6">
        <h1 class="text-2xl font-bold text-white">
            🎟️ Mis membresías
        </h1>

        <p class="mt-2 text-sm text-slate-400">
            Consulta tus planes contratados, beneficios y fechas de vencimiento.
        </p>
    </div>

    @forelse ($memberships as $membership)

        @php
            $today = now()->startOfDay();

            if ($membership->start_date && $membership->start_date->gt($today)) {
                $state = 'Próximamente';
                $stateClass = 'bg-blue-500/15 text-blue-400';
            } elseif (
                $membership->end_date &&
                $membership->end_date->lt($today)
            ) {
                $state = 'Vencida';
                $stateClass = 'bg-red-500/15 text-red-400';
            } elseif ($membership->status === 'active') {
                $state = 'Activa';
                $stateClass = 'bg-emerald-500/15 text-emerald-400';
            } else {
                $state = ucfirst($membership->status);
                $stateClass = 'bg-slate-700 text-slate-300';
            }
        @endphp

        <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5 shadow-xl">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-xl font-bold text-white">
                    {{ $membership->plan?->name ?? 'Plan no disponible' }}
                </h2>

                <span class="rounded-full px-4 py-2 text-xs font-bold {{ $stateClass }}">
                    {{ $state }}
                </span>

            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-lg bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Fecha de inicio</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $membership->start_date?->format('d/m/Y') ?? 'No disponible' }}
                    </p>
                </div>

                <div class="rounded-lg bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Fecha de vencimiento</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $membership->end_date?->format('d/m/Y') ?? 'No disponible' }}
                    </p>
                </div>

                <div class="rounded-lg bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Descuento del plan</p>
                    <p class="mt-1 font-semibold text-cyan-400">
                        {{ $membership->plan?->discount_percent ?? 0 }}%
                    </p>
                </div>

                <div class="rounded-lg bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Minutos de bonificación disponibles</p>
                    <p class="mt-1 font-semibold text-cyan-400">
                        {{ $membership->bonus_minutes_remaining ?? 0 }} minutos
                    </p>
                </div>

            </div>

            @if ($membership->plan?->description)
                <div class="mt-4 rounded-lg bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Descripción</p>
                    <p class="mt-1 text-sm text-white">
                        {{ $membership->plan->description }}
                    </p>
                </div>
            @endif

        </article>

    @empty

        <div class="rounded-2xl border border-slate-700 bg-slate-900 p-8 text-center">

            <div class="text-5xl">🎮</div>

            <h2 class="mt-4 text-xl font-bold text-white">
                Todavía no tienes membresías
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Explora nuestros planes y solicita tu primera membresía.
            </p>

            <a href="{{ route('customer.plans') }}"
                class="mt-5 inline-block rounded-lg bg-cyan-500 px-6 py-3 font-bold text-slate-950 transition hover:bg-cyan-400">
                Ver planes disponibles
            </a>

        </div>

    @endforelse

    <div>
        {{ $memberships->links() }}
    </div>

    <a href="{{ route('customer.dashboard') }}"
        class="block rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 text-center font-semibold text-white transition hover:bg-slate-700">
        ← Volver a mi portal
    </a>

</div>

@endsection
