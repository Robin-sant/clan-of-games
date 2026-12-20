@extends('layouts.app')

@section('title', 'Ventas | TIENDA')

@section('content')

<div class="space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                🛒 Ventas de TIENDA
            </h1>

            <p class="mt-2 text-slate-400">
                Historial de operaciones comerciales.
            </p>
        </a>
        </div>

        <div class="flex flex-wrap gap-3">

            {{-- VOLVER AL PANEL --}}
            <a href="{{ route('tienda.dashboard') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-600 bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:border-cyan-500 hover:text-cyan-400">
                ← Volver a TIENDA
            </a>

            {{-- NUEVA VENTA --}}
            <a href="{{ route('tienda.ventas.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-cyan-500 px-4 py-2 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                + Nueva venta
            </a>

        </div>
    </div>

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-400">
            <span class="font-semibold">✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- ERRORES --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
            <p class="mb-2 font-semibold">No se pudo completar la operación:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HISTORIAL --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-lg">

        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <div>
                <h2 class="text-lg font-bold text-white">
                    Historial de ventas
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Consulta las operaciones realizadas en TIENDA.
                </p>
            </div>

            <span class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-400">
                {{ $ventas->total() }} registros
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-800/80 text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Código</th>
                        <th class="px-5 py-4">Fecha</th>
                        <th class="px-5 py-4">Asesor</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Método de pago</th>
                        <th class="px-5 py-4">Estado</th>
                        <th class="px-5 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($ventas as $venta)

                        <tr class="transition hover:bg-slate-800/50">

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-cyan-400">
                                {{ $venta->codigo }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-300">
                                {{ $venta->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $venta->usuario->full_name ?? 'Usuario' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-white">
                                S/ {{ number_format($venta->total, 2) }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ ucfirst($venta->metodo_pago) }}
                            </td>

                            <td class="px-5 py-4">

                                @if($venta->estado === 'completada')

                                    <span class="inline-flex rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-400">
                                        Completada
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                        Anulada
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('tienda.ventas.show', $venta) }}"
                                   class="inline-flex items-center rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-400 transition hover:bg-cyan-500 hover:text-slate-950">
                                    Ver detalle →
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="text-4xl">🛒</div>

                                <p class="mt-3 font-semibold text-slate-300">
                                    Todavía no hay ventas registradas.
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Cuando realices una venta, aparecerá en este historial.
                                </p>

                                <a href="{{ route('tienda.ventas.create') }}"
                                   class="mt-4 inline-flex rounded-lg bg-cyan-500 px-4 py-2 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">
                                    Registrar primera venta
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINACIÓN --}}
        @if($ventas->hasPages())
            <div class="border-t border-slate-700 px-5 py-4">
                {{ $ventas->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
