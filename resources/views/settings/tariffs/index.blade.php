@extends('layouts.app')

@section('title', 'Tarifas y máquinas')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-white">
            Tarifas y máquinas
        </h1>
        <p class="mt-1 text-sm text-slate-400">
            Administra los precios por hora de cada tipo de equipo.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-red-300">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">

        @foreach($types as $type)
            @php
                $group = $tariffs->firstWhere('machine_type', $type);
            @endphp

            <div class="rounded-2xl border border-slate-700 bg-slate-900 p-5">

                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">
                        {{ $type }}
                    </h2>

                    <span class="rounded-full bg-cyan-500/10 px-3 py-1 text-xs text-cyan-300">
                        {{ $group->total ?? 0 }} máquinas
                    </span>
                </div>

                @if($group)
                    <div class="mb-5 space-y-2 text-sm">
                        <p class="text-slate-400">
                            Tarifa mínima:
                            <strong class="text-white">
                                S/ {{ number_format($group->min_rate, 2) }}
                            </strong>
                        </p>

                        <p class="text-slate-400">
                            Tarifa máxima:
                            <strong class="text-white">
                                S/ {{ number_format($group->max_rate, 2) }}
                            </strong>
                        </p>
                    </div>

                    <form action="{{ route('tariff-settings.update') }}"
                          method="POST"
                          class="space-y-4">

                        @csrf
                        @method('PUT')

                        <input type="hidden"
                               name="machine_type"
                               value="{{ $type }}">

                        <div>
                            <label class="mb-2 block text-sm text-slate-300">
                                Nuevo precio por hora (S/)
                            </label>

                            <input
                                type="number"
                                name="hourly_rate"
                                min="0"
                                max="99999999.99"
                                step="0.01"
                                value="{{ old('hourly_rate', $group->min_rate) }}"
                                required
                                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white focus:border-cyan-500 focus:outline-none"
                            >
                        </div>

                        <button
                            type="submit"
                            onclick="return confirm('¿Aplicar esta tarifa a todas las máquinas disponibles de tipo {{ $type }}?')"
                            class="w-full rounded-lg bg-cyan-600 px-4 py-3 font-semibold text-white transition hover:bg-cyan-500">

                            Actualizar tarifa
                        </button>

                    </form>
                @else
                    <p class="py-5 text-center text-sm text-slate-500">
                        Todavía no hay máquinas registradas de este tipo.
                    </p>
                @endif

            </div>
        @endforeach

    </div>

{{-- TARIFAS INDIVIDUALES --}}
<div class="mt-8 space-y-5">

    <div>
        <h2 class="text-xl font-bold text-white">
            Tarifas individuales
        </h2>
        <p class="mt-1 text-sm text-slate-400">
            Modifica el precio de una máquina sin cambiar las demás.
        </p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-700 bg-slate-900">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-800 text-slate-300">
                <tr>
                    <th class="p-4">Máquina</th>
                    <th class="p-4">Tipo</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4">Tarifa actual</th>
                    <th class="p-4">Nueva tarifa</th>
                    <th class="p-4">Acción</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-800">
                @forelse($machines as $machine)
                    <tr>
                        <td class="p-4 font-semibold text-white">
                            {{ $machine->name }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $machine->machine_type }}
                        </td>

                        <td class="p-4">
                            @if($machine->status === 'occupied')
                                <span class="text-amber-400">Ocupada</span>
                            @elseif($machine->status === 'maintenance')
                                <span class="text-red-400">Mantenimiento</span>
                            @else
                                <span class="text-green-400">Disponible</span>
                            @endif
                        </td>

                        <td class="p-4 font-semibold text-cyan-400">
                            S/ {{ number_format($machine->hourly_rate, 2) }}
                        </td>

                        <td class="p-4">
                            @if($machine->status !== 'occupied')
                                <form
                                    id="tariff-machine-{{ $machine->id }}"
                                    action="{{ route('tariff-settings.update') }}"
                                    method="POST"
                                    class="flex items-center gap-2"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="hidden"
                                        name="machine_id"
                                        value="{{ $machine->id }}"
                                    >

                                    <input
                                        type="number"
                                        name="hourly_rate"
                                        min="0"
                                        max="99999999.99"
                                        step="0.01"
                                        value="{{ number_format($machine->hourly_rate, 2, '.', '') }}"
                                        required
                                        class="w-28 rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white"
                                    >
                                </form>
                            @else
                                <span class="text-xs text-slate-500">
                                    Sesión activa
                                </span>
                            @endif
                        </td>

                        <td class="p-4">
                            @if($machine->status !== 'occupied')
                                <button
                                    type="submit"
                                    form="tariff-machine-{{ $machine->id }}"
                                    onclick="return confirm('¿Actualizar la tarifa de {{ $machine->name }}?')"
                                    class="rounded-lg bg-cyan-600 px-3 py-2 font-semibold text-white hover:bg-cyan-500"
                                >
                                    Guardar
                                </button>
                            @else
                                <span class="text-xs text-slate-500">
                                    No editable
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">
                            No hay máquinas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


    <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4 text-sm text-amber-300">
        <strong>Importante:</strong>
        Las máquinas con sesiones activas no se modificarán.
        Las sesiones conservarán su tarifa registrada al comenzar.
    </div>

    <a href="{{ route('machines.index') }}"
       class="inline-flex rounded-lg border border-slate-700 px-5 py-3 text-sm text-slate-300 hover:bg-slate-800">
        Volver a máquinas
    </a>

</div>
@endsection
