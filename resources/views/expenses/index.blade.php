<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gastos | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <div class="mx-auto max-w-7xl p-4 md:p-8">

        <!-- ENCABEZADO -->
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-cyan-400">CLAN OF GAMERS</h1>
                <p class="mt-1 text-slate-400">Administración de gastos</p>
            </div>

            <a href="{{ url('/dashboard') }}"
                class="rounded-lg bg-slate-800 px-4 py-2 hover:bg-slate-700">
                Volver al panel
            </a>
        </div>

        <!-- MENSAJES -->
        @if (session('success'))
            <div class="mb-5 rounded-lg border border-green-700 bg-green-950 p-4 text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-700 bg-red-950 p-4 text-red-300">
                <p class="mb-2 font-semibold">No se pudo registrar el gasto:</p>
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FONDO PERMANENTE COMPARTIDO -->
        <section class="mb-8 rounded-xl border border-slate-700 bg-slate-900 p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-cyan-400">
                        💰 Fondo permanente compartido
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Un único fondo para todos los asesores y todos los turnos.
                    </p>
                </div>

                @if ($fundOpen)
                    <span class="rounded-full bg-green-900 px-3 py-2 text-xs text-green-300">
                        Fondo abierto
                    </span>
                @else
                    <span class="rounded-full bg-red-900 px-3 py-2 text-xs text-red-300">
                        Fondo no abierto
                    </span>
                @endif
            </div>

            <!-- RESUMEN DEL FONDO -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Total aportado</p>
                    <p class="mt-2 text-2xl font-bold text-white">
                        S/ {{ number_format($openingFundAmount, 2) }}
                    </p>
                </div>

                <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Total gastado</p>
                    <p class="mt-2 text-2xl font-bold text-red-400">
                        S/ {{ number_format($openingFundSpent, 2) }}
                    </p>
                </div>

                <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Saldo disponible</p>
                    <p class="mt-2 text-2xl font-bold {{ $openingFundRemaining > 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        S/ {{ number_format($openingFundRemaining, 2) }}
                    </p>
                </div>

            </div>

            @if (!$fundOpen)
                <div class="mt-5 rounded-lg border border-yellow-700 bg-yellow-950/30 p-4 text-yellow-300">
                    El fondo todavía no ha sido abierto por el administrador.
                </div>
            @elseif ($openingFundRemaining <= 0)
                <div class="mt-5 rounded-lg border border-red-700 bg-red-950 p-4 text-red-300">
                    <strong>Fondo agotado.</strong>
                    No se pueden registrar más gastos con cargo al fondo hasta realizar una recarga.
                </div>
            @else
                <div class="mt-5 rounded-lg border border-emerald-800 bg-emerald-950 p-4 text-emerald-300">
                    Fondo activo. El saldo es compartido entre todos los asesores.
                </div>
            @endif

            <p class="mt-4 text-xs text-slate-400">
                Las recargas se suman al saldo existente. Los gastos de caja diaria,
                Yape y Plin no modifican el fondo permanente.
            </p>

        </section>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            <!-- FORMULARIO DE GASTOS -->
            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5 lg:col-span-1">

                <h2 class="mb-5 text-xl font-bold">Registrar nuevo gasto</h2>

                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">Categoría</label>
                        <input type="text" name="category" maxlength="60"
                            value="{{ old('category') }}"
                            placeholder="Ejemplo: Servicios, mantenimiento..."
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">Descripción</label>
                        <textarea name="description" maxlength="255" rows="3" required
                            placeholder="Detalle del gasto..."
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">Monto (S/)</label>
                        <input type="number" name="amount" min="0.01"
                            max="999999.99" step="0.01"
                            value="{{ old('amount') }}" placeholder="0.00" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">Fecha del gasto</label>
                        <input type="date" name="expense_date"
                            value="{{ old('expense_date', now()->toDateString()) }}"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                    </div>

                    <!-- MEDIO DE PAGO -->
                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">Medio de pago</label>

                        <select name="payment_method" id="payment_method" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">

                            <option value="cash" @selected(old('payment_method', 'cash') === 'cash')>
                                Efectivo
                            </option>

                            <option value="yape" @selected(old('payment_method') === 'yape')>
                                Yape
                            </option>

                            <option value="plin" @selected(old('payment_method') === 'plin')>
                                Plin
                            </option>
                        </select>
                    </div>

                    <!-- ORIGEN DEL EFECTIVO -->
                    <div class="mb-6" id="cash_source_container">
                        <label class="mb-2 block text-sm text-slate-300">
                            Origen del dinero
                        </label>

                        <select name="cash_source" id="cash_source"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">

                            <option value="daily"
                                @selected(old('cash_source', 'daily') === 'daily')>
                                Ingresos de caja diaria
                            </option>

                            <option value="opening_fund"
                                @selected(old('cash_source') === 'opening_fund')
                                @disabled(!$fundOpen || $openingFundRemaining <= 0)>
                                Fondo permanente (S/ {{ number_format($openingFundRemaining, 2) }})
                            </option>

                        </select>

                        <p class="mt-2 text-xs text-slate-400">
                            Si seleccionas fondo permanente, el gasto se descontará
                            del saldo compartido de todos los asesores.
                        </p>

                        @if (!$fundOpen)
                            <p class="mt-2 text-xs text-yellow-400">
                                El fondo todavía no está abierto.
                            </p>
                        @elseif ($openingFundRemaining <= 0)
                            <p class="mt-2 text-xs text-red-400">
                                No hay saldo disponible en el fondo.
                            </p>
                        @endif
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-cyan-600 px-5 py-3 font-bold text-white hover:bg-cyan-500">
                        Registrar gasto
                    </button>

                </form>
            </section>

            <!-- HISTORIAL -->
            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5 lg:col-span-2">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Historial de gastos</h2>
                        <p class="mt-1 text-sm text-slate-400">
                            Registro de egresos del negocio
                        </p>
                    </div>

                    <span class="rounded-lg bg-slate-800 px-3 py-2 text-sm text-cyan-400">
                        {{ $expenses->total() }} registros
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[750px] text-left text-sm">

                        <thead class="border-b border-slate-700 text-slate-400">
                            <tr>
                                <th class="px-3 py-3">Fecha</th>
                                <th class="px-3 py-3">Categoría</th>
                                <th class="px-3 py-3">Descripción</th>
                                <th class="px-3 py-3">Responsable</th>
                                <th class="px-3 py-3">Pago</th>
                                <th class="px-3 py-3">Origen</th>
                                <th class="px-3 py-3 text-right">Monto</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @forelse ($expenses as $expense)

                                @foreach ($expense->payments as $payment)
                                    <tr class="hover:bg-slate-800/50">

                                        <td class="whitespace-nowrap px-3 py-4 text-slate-400">
                                            {{ $expense->expense_date?->format('d/m/Y') }}
                                        </td>

                                        <td class="px-3 py-4 font-semibold text-cyan-400">
                                            {{ $expense->category }}
                                        </td>

                                        <td class="px-3 py-4 text-slate-300">
                                            {{ $expense->description }}
                                        </td>

                                        <td class="px-3 py-4 font-semibold text-cyan-400">
                                            {{ $expense->createdBy?->full_name ?? 'Sin identificar' }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4">
                                            @if ($payment->payment_method === 'cash')
                                                <span class="text-green-400">Efectivo</span>
                                            @elseif ($payment->payment_method === 'yape')
                                                <span class="text-purple-400">Yape</span>
                                            @else
                                                <span class="text-blue-400">Plin</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4 text-slate-300">
                                            @if ($payment->payment_method !== 'cash')
                                                <span class="text-slate-500">Saldo digital</span>
                                            @elseif ($payment->cash_source === 'opening_fund')
                                                <span class="text-yellow-400">Fondo permanente</span>
                                            @else
                                                <span class="text-cyan-400">Caja diaria</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4 text-right font-bold text-red-400">
                                            - S/ {{ number_format($payment->amount, 2) }}
                                        </td>

                                    </tr>
                                @endforeach

                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-10 text-center text-slate-500">
                                        Todavía no hay gastos registrados.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- PAGINACIÓN -->
                <div class="mt-5">
                    {{ $expenses->links() }}
                </div>

            </section>

        </div>
    </div>

    <!-- CONTROL DEL ORIGEN DEL DINERO -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const paymentMethod = document.getElementById('payment_method');
            const sourceContainer = document.getElementById('cash_source_container');
            const cashSource = document.getElementById('cash_source');

            function updateCashSource() {

                const isCash = paymentMethod.value === 'cash';

                sourceContainer.style.display = isCash ? 'block' : 'none';

                // Evitar enviar cash_source cuando el pago es Yape o Plin.
                cashSource.disabled = !isCash;
            }

            paymentMethod.addEventListener('change', updateCashSource);

            updateCashSource();
        });
    </script>

</body>
</html>
