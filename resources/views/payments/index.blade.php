<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pagos de membresías | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">

<main class="mx-auto max-w-7xl p-4 md:p-8">

    <!-- ENCABEZADO -->
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">
                💳 Pagos de membresías
            </h1>
            <p class="mt-2 text-slate-400">
                Registro y control de cobros de planes de membresía.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="rounded-lg bg-slate-800 px-5 py-3 font-semibold hover:bg-slate-700">
            ← Volver al Dashboard
        </a>
    </div>

    <!-- MENSAJES -->
    @if(session('success'))
        <div class="mb-5 rounded-lg border border-emerald-700 bg-emerald-950 p-4 text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-700 bg-red-950 p-4 text-red-300">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- RESUMEN DE PAGOS -->
    <section class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Pagos registrados</p>
            <h2 class="mt-3 text-3xl font-bold text-cyan-400">
                {{ $totalPayments }}
            </h2>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Importe total histórico</p>
            <h2 class="mt-3 text-3xl font-bold text-emerald-400">
                S/ {{ number_format((float) $totalAmount, 2) }}
            </h2>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Cobros registrados hoy</p>
            <h2 class="mt-3 text-3xl font-bold text-yellow-400">
                S/ {{ number_format((float) $todayAmount, 2) }}
            </h2>
        </div>

    </section>

    <!-- FILTROS -->
    <section class="mb-6 rounded-xl border border-slate-800 bg-slate-900 p-5">

        <form action="{{ route('payments.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Buscar cliente o código..."
                class="rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

            <select
                name="payment_method"
                class="rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                <option value="">Todos los métodos</option>
                <option value="cash" @selected(request('payment_method') === 'cash')>
                    Efectivo
                </option>
                <option value="yape" @selected(request('payment_method') === 'yape')>
                    Yape
                </option>
                <option value="plin" @selected(request('payment_method') === 'plin')>
                    Plin
                </option>

            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-blue-600 px-4 py-3 font-bold hover:bg-blue-500">
                    🔍 Buscar
                </button>

                <a href="{{ route('payments.index') }}"
                   class="rounded-lg bg-slate-800 px-4 py-3 font-semibold hover:bg-slate-700">
                    Limpiar
                </a>
            </div>

        </form>

    </section>

    <!-- HISTORIAL DE PAGOS -->
    <section class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="text-xl font-bold">
                Historial de pagos de membresías
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Pagos verificados y registrados por el administrador.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-slate-800 text-slate-300">
                    <tr>
                        <th class="p-4">N.º</th>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Código</th>
                        <th class="p-4">Plan</th>
                        <th class="p-4">Importe</th>
                        <th class="p-4">Método</th>
                        <th class="p-4">Fecha de pago</th>
                        <th class="p-4">Observaciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($payments as $payment)

                        @php
                            $methodLabels = [
                                'cash' => 'Efectivo',
                                'yape' => 'Yape',
                                'plin' => 'Plin',
                            ];
                        @endphp

                        <tr class="hover:bg-slate-800/50">

                            <td class="p-4 text-slate-400">
                                {{ $payment->id }}
                            </td>

                            <td class="p-4 font-semibold text-white">
                                {{ $payment->membership?->customer?->full_name ?? 'Cliente no disponible' }}
                            </td>

                            <td class="p-4 text-slate-300">
                                {{ $payment->membership?->customer?->customer_code ?? '—' }}
                            </td>

                            <td class="p-4 font-semibold text-cyan-400">
                                {{ $payment->membership?->plan?->name ?? 'Plan no disponible' }}
                            </td>

                            <td class="p-4 font-bold text-emerald-400">
                                S/ {{ number_format((float) $payment->amount, 2) }}
                            </td>

                            <td class="p-4">
                                @if($payment->payment_method === 'cash')
                                    <span class="rounded-full bg-emerald-950 px-3 py-1 text-emerald-400">
                                        💵 Efectivo
                                    </span>
                                @elseif($payment->payment_method === 'yape')
                                    <span class="rounded-full bg-purple-950 px-3 py-1 text-purple-300">
                                        📱 Yape
                                    </span>
                                @elseif($payment->payment_method === 'plin')
                                    <span class="rounded-full bg-blue-950 px-3 py-1 text-blue-300">
                                        📲 Plin
                                    </span>
                                @else
                                    {{ $payment->payment_method }}
                                @endif
                            </td>

                            <td class="p-4 text-slate-300">
                                {{ $payment->payment_date?->format('d/m/Y H:i') ?? '—' }}
                            </td>

                            <td class="p-4 text-slate-400">
                                {{ $payment->notes ?: '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="p-12 text-center text-slate-400">
                                <div class="mb-3 text-4xl">💳</div>
                                <p class="font-semibold">
                                    No hay pagos de membresías registrados.
                                </p>
                                <p class="mt-2 text-sm">
                                    Los pagos aparecerán cuando el administrador apruebe las solicitudes.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- PAGINACIÓN -->
    <div class="mt-6">
        {{ $payments->links() }}
    </div>

    <footer class="mt-10 border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
        CLAN OF GAMERS · Control de pagos de membresías
    </footer>

</main>

</body>
</html>
