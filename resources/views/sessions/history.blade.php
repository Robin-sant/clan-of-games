<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de sesiones | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">
<main class="mx-auto max-w-7xl p-4 md:p-8">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">Historial de sesiones</h1>
            <p class="mt-2 text-slate-400">Registro de todas las partidas finalizadas.</p>
        </div>

        <a href="{{ route('sessions.index') }}"
           class="rounded-lg bg-blue-600 px-5 py-3 font-semibold hover:bg-blue-500">
            Volver a sesiones
        </a>
    </div>

    <div class="mb-6 grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Sesiones registradas</p>
            <p class="mt-2 text-3xl font-bold text-cyan-400">{{ $sessions->total() }}</p>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Página actual</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $sessions->currentPage() }}</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-800 bg-slate-900">
        <table class="w-full min-w-[1550px] text-left text-sm">
            <thead class="border-b border-slate-700 bg-slate-800 text-slate-300">
                <tr>
                    <th class="p-4">N.º</th>
                    <th class="p-4">Máquina</th>
                    <th class="p-4">Cliente</th>
                    <th class="p-4">Fecha</th>
                    <th class="p-4">Inicio</th>
                    <th class="p-4">Finalización</th>
                    <th class="p-4">Duración</th>
                    <th class="p-4">Mandos</th>
                    <th class="p-4">Extras</th>
                    <th class="p-4">Min. gratis</th>
                    <th class="p-4">Desc. ganador adicional</th>
                    <th class="p-4">Total final</th>
                    <th class="p-4">Estado de pago</th>
                    <th class="p-4">Método de pago</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-800">
                @forelse($sessions as $session)
                    @php
                        $paymentStatus = strtoupper(trim($session->payment_status ?? 'PENDIENTE'));

                        $paymentMethods = $session->payments
                            ->pluck('payment_method')
                            ->filter()
                            ->unique()
                            ->map(fn($method) => match(strtolower($method)) {
                                'cash' => 'Efectivo',
                                'yape' => 'Yape',
                                'plin' => 'Plin',
                                'canje' => 'Canje',
                                default => ucfirst($method),
                            })
                            ->implode(', ');

                        $mandos = (int) ($session->mandos ?? 0);
                        $mandosAmount = $mandos * 1.00;
                        $extrasAmount = (float) ($session->extra_amount ?? 0);
                        $bonusMinutes = (int) ($session->bonus_minutes_reserved ?? 0);
                        $winnerDiscountAmount = (float) ($session->winner_discount_amount ?? 0);
                        $totalAmount = (float) ($session->total_amount ?? 0);
                    @endphp

                    <tr class="hover:bg-slate-800/60">
                        <td class="p-4 text-slate-400">{{ $session->id }}</td>

                        <td class="p-4 font-semibold text-cyan-400">
                            {{ $session->machine?->name ?? 'Sin máquina' }}
                        </td>

                        <td class="p-4">
                            {{ $session->customer?->full_name ?? $session->customer_name ?? 'Cliente ocasional' }}
                        </td>

                        <td class="whitespace-nowrap p-4 text-slate-300">
                            {{ $session->start_time?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td class="whitespace-nowrap p-4 text-slate-300">
                            {{ $session->start_time?->format('H:i') ?? '-' }}
                        </td>

                        <td class="whitespace-nowrap p-4 text-slate-300">
                            {{ $session->end_time?->format('H:i') ?? '-' }}
                        </td>

                        <td class="whitespace-nowrap p-4">
                            {{ (int) ($session->total_minutes ?? 0) }} min
                        </td>

                        <td class="p-4">
                            <span class="font-semibold">{{ $mandos }}</span>
                            <p class="text-xs text-slate-400">S/ {{ number_format($mandosAmount, 2) }}</p>
                        </td>

                        <td class="whitespace-nowrap p-4">
                            S/ {{ number_format($extrasAmount, 2) }}
                        </td>

                        <td class="p-4">
                            @if($bonusMinutes > 0)
                                <span class="font-semibold text-green-400">{{ $bonusMinutes }} min</span>
                            @else
                                <span class="text-slate-500">0 min</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap p-4 font-semibold text-yellow-300">
                            S/ {{ number_format($winnerDiscountAmount, 2) }}
                        </td>

                        <td class="whitespace-nowrap p-4 text-lg font-bold text-yellow-400">
                            S/ {{ number_format($totalAmount, 2) }}
                        </td>

                        <td class="p-4">
                            @if(in_array($paymentStatus, ['PAGÓ', 'PAGADO', 'CANJE'], true))
                                <span class="rounded-full bg-green-950 px-3 py-1 text-xs font-semibold text-green-400">
                                    {{ $paymentStatus === 'CANJE' ? 'CANJE' : 'PAGADO' }}
                                </span>
                            @elseif(in_array($paymentStatus, ['FALTA', 'PENDIENTE'], true))
                                <span class="rounded-full bg-red-950 px-3 py-1 text-xs font-semibold text-red-400">
                                    {{ $paymentStatus }}
                                </span>
                            @else
                                <span class="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-300">
                                    {{ $paymentStatus }}
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $paymentMethods ?: 'Sin registro' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="p-10 text-center text-slate-400">
                            Todavía no hay sesiones finalizadas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $sessions->links() }}
    </div>
</main>
</body>
</html>
