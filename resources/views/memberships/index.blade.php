@extends('layouts.app')

@section('title', 'Consultar membresías')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div>
        <h1 class="text-2xl font-bold text-white">
            🎟️ Consultar membresías
        </h1>

        <p class="mt-1 text-sm text-slate-400">
            Consulta los planes, fechas y estado de las membresías de los clientes.
        </p>
    </div>

    {{-- BÚSQUEDA Y FILTROS --}}
    <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">

        <form action="{{ route('memberships.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Buscar cliente
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Nombre o código CG..."
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white placeholder-slate-500 focus:border-cyan-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Estado de membresía
                </label>

                <select
                    name="status"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white focus:border-cyan-500 focus:outline-none">

                    <option value="">Todos los estados</option>
                    <option value="active" @selected($status === 'active')>
                        Activas
                    </option>
                    <option value="expired" @selected($status === 'expired')>
                        Vencidas
                    </option>
                    <option value="cancelled" @selected($status === 'cancelled')>
                        Canceladas
                    </option>

                </select>
            </div>

            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-cyan-600 px-4 py-3 font-semibold text-white transition hover:bg-cyan-500">
                    🔍 Buscar
                </button>

                <a
                    href="{{ route('memberships.index') }}"
                    class="rounded-lg bg-slate-700 px-4 py-3 font-semibold text-white transition hover:bg-slate-600">
                    Limpiar
                </a>

            </div>

        </form>
    </div>

    {{-- TABLA DE MEMBRESÍAS --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900">

        <div class="flex flex-col gap-2 border-b border-slate-700 p-5 sm:flex-row sm:items-center sm:justify-between">

            <h2 class="font-semibold text-white">
                Listado de membresías
            </h2>

            <span class="text-sm text-slate-400">
                {{ $memberships->total() }} resultados encontrados
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-800 text-slate-300">

                    <tr>
                        <th class="px-5 py-4">Cliente</th>
                        <th class="px-5 py-4">Código</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Inicio</th>
                        <th class="px-5 py-4">Vencimiento</th>
                        <th class="px-5 py-4">Minutos disponibles</th>
                        <th class="px-5 py-4">Estado</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse ($memberships as $membership)

                        @php
                            $membershipStatus = $membership->status;

                            if (
                                $membershipStatus === 'active' &&
                                $membership->end_date->lt(today())
                            ) {
                                $membershipStatus = 'expired';
                            }

                            $statusLabels = [
                                'active' => 'Activa',
                                'expired' => 'Vencida',
                                'cancelled' => 'Cancelada',
                            ];

                            $statusColors = [
                                'active' => 'bg-emerald-500/10 text-emerald-400',
                                'expired' => 'bg-amber-500/10 text-amber-400',
                                'cancelled' => 'bg-red-500/10 text-red-400',
                            ];
                        @endphp

                        <tr class="transition hover:bg-slate-800/60">

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $membership->customer->full_name ?? 'Cliente no disponible' }}
                            </td>

                            <td class="px-5 py-4 text-cyan-400">
                                {{ $membership->customer->customer_code ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $membership->plan->name ?? 'Plan no disponible' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $membership->start_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $membership->end_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-cyan-400">
                                {{ number_format($membership->bonus_minutes_remaining) }} min
                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $statusColors[$membershipStatus] ?? 'bg-slate-700 text-slate-300' }}">

                                    {{ $statusLabels[$membershipStatus] ?? $membershipStatus }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="text-3xl">🎟️</div>

                                <p class="mt-3 font-semibold text-white">
                                    No se encontraron membresías
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Prueba con otro nombre, código o estado.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINACIÓN --}}
        <div class="border-t border-slate-700 p-5">
            {{ $memberships->links() }}
        </div>

    </div>

    {{-- AVISO DE SOLO LECTURA --}}
    @if (auth()->user()->role === 'asesor')
        <div class="rounded-xl border border-cyan-800 bg-cyan-950/30 p-4">

            <p class="text-sm text-cyan-300">
                🔒 Modo de consulta: puedes verificar las membresías,
                pero no puedes modificar planes, fechas, estados ni pagos.
            </p>

        </div>
    @endif

</div>

@endsection
