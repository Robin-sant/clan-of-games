<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cierre de Caja | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="mx-auto max-w-7xl p-4 md:p-8">

    <!-- ENCABEZADO -->
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-cyan-400">CLAN OF GAMERS</h1>
            <p class="mt-1 text-slate-400">Control y cierre diario de caja</p>
        </div>

        <a href="{{ url('/dashboard') }}"
           class="rounded-lg bg-slate-800 px-4 py-2 hover:bg-slate-700">
            Volver al panel
        </a>
    </div>

    <!-- MENSAJES -->
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-700 bg-green-950/40 p-4 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-700 bg-red-950/40 p-4 text-red-300">
            <p class="mb-2 font-bold">No se pudo completar la operación:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FECHA Y RESPONSABLE -->
    <section class="mb-8 rounded-xl border border-slate-800 bg-slate-900 p-5">
        <form action="{{ route('cash-closing.index') }}" method="GET"
              class="flex flex-wrap items-end gap-4">

            <div>
                <label class="mb-2 block text-sm text-slate-300">
                    Fecha del reporte
                </label>

                <input type="date" name="date" value="{{ $date }}"
                       class="rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
            </div>

            <button type="submit"
                    class="rounded-lg bg-cyan-600 px-5 py-3 font-bold hover:bg-cyan-500">
                Consultar
            </button>
        </form>

        <p class="mt-3 text-sm text-slate-400">
            Responsable:
            <span class="font-semibold text-cyan-400">
                {{ $user->full_name }}
            </span>
        </p>

        @if ($isAdmin)
            <p class="mt-2 text-sm font-semibold text-purple-400">
                Modo administrador: supervisión de cierres de todos los asesores.
            </p>
        @endif
    </section>

    <!-- FONDO PERMANENTE -->
    <section class="mb-8 rounded-xl border border-yellow-700 bg-slate-900 p-6">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-yellow-400">
                    💰 Fondo permanente compartido
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Fondo único para todo el negocio, compartido por todos los asesores y turnos.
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

        <div class="mb-5 grid grid-cols-1 gap-5 md:grid-cols-3">

            <div class="rounded-xl border border-yellow-700 bg-slate-800 p-5">
                <p class="text-sm text-slate-400">Total aportado</p>
                <p class="mt-2 text-3xl font-bold text-yellow-400">
                    S/ {{ number_format($openingFundAmount, 2) }}
                </p>
            </div>

            <div class="rounded-xl border border-red-800 bg-slate-800 p-5">
                <p class="text-sm text-slate-400">Total gastado</p>
                <p class="mt-2 text-3xl font-bold text-red-400">
                    S/ {{ number_format($openingFundSpent, 2) }}
                </p>
            </div>

            <div class="rounded-xl border border-green-800 bg-slate-800 p-5">
                <p class="text-sm text-slate-400">Saldo disponible</p>
                <p class="mt-2 text-3xl font-bold text-green-400">
                    S/ {{ number_format($openingFundRemaining, 2) }}
                </p>
            </div>

        </div>

        <p class="mb-5 text-sm text-slate-400">
            El fondo no se reinicia por fecha ni por cambio de turno.
            Los gastos realizados con cargo al fondo reducen el saldo compartido.
            Las recargas se acumulan al saldo existente.
        </p>

        @if (!$fundOpen)
            <div class="mb-5 rounded-lg border border-yellow-800 bg-yellow-950/30 p-4 text-yellow-300">
                El fondo todavía no ha sido abierto. El administrador debe realizar la apertura inicial de S/100.00.
            </div>
        @elseif ($openingFundRemaining <= 0)
            <div class="mb-5 rounded-lg border border-red-800 bg-red-950/30 p-4 text-red-300">
                El fondo no tiene saldo disponible. El administrador puede recargarlo.
            </div>
        @else
            <div class="mb-5 rounded-lg border border-green-800 bg-green-950/30 p-4 text-green-300">
                El fondo está disponible para los gastos autorizados de todos los asesores.
            </div>
        @endif

        @if ($isAdmin)

            @if (!$fundOpen)

                <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                    <h3 class="mb-3 text-lg font-bold text-yellow-400">
                        Apertura inicial del fondo
                    </h3>

                    <p class="mb-4 text-sm text-slate-300">
                        El fondo se abrirá una sola vez con S/100.00.
                    </p>

                    <div class="mb-4 rounded-lg border border-yellow-700 bg-slate-900 p-4">
                        <p class="text-sm text-slate-400">Importe de apertura</p>
                        <p class="mt-1 text-3xl font-bold text-yellow-400">S/ 100.00</p>
                    </div>

                    <form action="{{ route('cash-closing.fund.open') }}" method="POST">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('¿Confirmas la apertura del fondo con S/100.00?')"
                                class="w-full rounded-lg bg-yellow-600 px-5 py-3 font-bold hover:bg-yellow-500">
                            Abrir fondo con S/100
                        </button>
                    </form>
                </div>

            @else

                <div class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                    <h3 class="mb-3 text-lg font-bold text-green-400">
                        Recargar fondo permanente
                    </h3>

                    <form action="{{ route('cash-closing.fund.replenish') }}" method="POST">
                        @csrf

                        <label class="mb-2 block text-sm text-slate-300">
                            Importe de recarga (S/)
                        </label>

                        <input type="number" name="amount" min="0.01"
                               max="999999.99" step="0.01" required
                               value="{{ old('amount') }}"
                               placeholder="Ejemplo: 30.00"
                               class="mb-4 w-full rounded-lg border border-slate-600 bg-slate-900 p-3 text-white">

                        <label class="mb-2 block text-sm text-slate-300">
                            Descripción (opcional)
                        </label>

                        <input type="text" name="description" maxlength="255"
                               value="{{ old('description') }}"
                               placeholder="Recarga del fondo compartido"
                               class="mb-4 w-full rounded-lg border border-slate-600 bg-slate-900 p-3 text-white">

                        <button type="submit"
                                onclick="return confirm('¿Confirmas la recarga del fondo?')"
                                class="w-full rounded-lg bg-green-700 px-5 py-3 font-bold hover:bg-green-600">
                            Recargar fondo
                        </button>
                    </form>
                </div>

            @endif

        @else

            <div class="rounded-lg border border-slate-700 bg-slate-800 p-4 text-sm text-slate-300">
                <strong class="text-cyan-400">Acceso de asesor:</strong>
                Puedes consultar el saldo compartido. Las aperturas y recargas están reservadas al administrador.
            </div>

        @endif

    </section>

    <!-- INGRESOS POR ACTIVIDAD -->
    <h2 class="mb-4 text-xl font-bold">Ingresos del día por actividad</h2>

    <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

        <!-- SESIONES -->
        <div class="rounded-xl border border-cyan-800 bg-slate-900 p-5">
            <div class="mb-4">
                <p class="text-sm text-slate-400">Alquiler y mandos</p>
                <h3 class="text-lg font-bold text-cyan-400">Sesiones</h3>
            </div>

            <p class="mb-4 text-3xl font-bold text-white">
                S/ {{ number_format(
                    $sessionCashIncome + $sessionYapeIncome + $sessionPlinIncome,
                    2
                ) }}
            </p>

            <div class="space-y-2 border-t border-slate-700 pt-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-400">Efectivo</span>
                    <span>S/ {{ number_format($sessionCashIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Yape</span>
                    <span>S/ {{ number_format($sessionYapeIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Plin</span>
                    <span>S/ {{ number_format($sessionPlinIncome, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- TIENDA -->
        <div class="rounded-xl border border-green-800 bg-slate-900 p-5">
            <div class="mb-4">
                <p class="text-sm text-slate-400">Ventas normales</p>
                <h3 class="text-lg font-bold text-green-400">TIENDA</h3>
            </div>

            <p class="mb-4 text-3xl font-bold text-white">
                S/ {{ number_format(
                    $storeCashIncome + $storeYapeIncome + $storePlinIncome
                    + $storeCardIncome + $storeOtherIncome,
                    2
                ) }}
            </p>

            <div class="space-y-2 border-t border-slate-700 pt-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-400">Efectivo</span>
                    <span>S/ {{ number_format($storeCashIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Yape</span>
                    <span>S/ {{ number_format($storeYapeIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Plin</span>
                    <span>S/ {{ number_format($storePlinIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Tarjeta</span>
                    <span>S/ {{ number_format($storeCardIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Otros</span>
                    <span>S/ {{ number_format($storeOtherIncome, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- MEMBRESÍAS -->
        <div class="rounded-xl border border-purple-800 bg-slate-900 p-5">
            <div class="mb-4">
                <p class="text-sm text-slate-400">Pagos de membresías</p>
                <h3 class="text-lg font-bold text-purple-400">Membresías</h3>
            </div>

            <p class="mb-4 text-3xl font-bold text-white">
                S/ {{ number_format(
                    $membershipCashIncome + $membershipYapeIncome + $membershipPlinIncome,
                    2
                ) }}
            </p>

            <div class="space-y-2 border-t border-slate-700 pt-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-400">Efectivo</span>
                    <span>S/ {{ number_format($membershipCashIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Yape</span>
                    <span>S/ {{ number_format($membershipYapeIncome, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Plin</span>
                    <span>S/ {{ number_format($membershipPlinIncome, 2) }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- GOLOSINAS -->
    <section class="mb-8 rounded-xl border border-orange-800 bg-slate-900 p-5">
        <h2 class="text-xl font-bold text-orange-400">
            Golosinas consumidas durante sesiones
        </h2>

        <p class="mt-2 text-sm text-slate-400">
            Este apartado se conectará al registro de consumos de sesiones.
            Los consumos pendientes de pago no deben contabilizarse como ingresos.
        </p>

        <p class="mt-3 text-2xl font-bold text-orange-300">
            Pendiente de implementación
        </p>
    </section>

    <!-- INGRESOS GENERALES -->
    <h2 class="mb-4 text-xl font-bold">Ingresos generales por método de pago</h2>

    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5">

        <div class="rounded-xl border border-green-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Efectivo</p>
            <p class="mt-2 text-3xl font-bold text-green-400">
                S/ {{ number_format($cashIncome, 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-purple-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Yape</p>
            <p class="mt-2 text-3xl font-bold text-purple-400">
                S/ {{ number_format($yapeIncome, 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-blue-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Plin</p>
            <p class="mt-2 text-3xl font-bold text-blue-400">
                S/ {{ number_format($plinIncome, 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-indigo-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Tarjeta</p>
            <p class="mt-2 text-3xl font-bold text-indigo-400">
                S/ {{ number_format($cardIncome, 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-orange-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Otros</p>
            <p class="mt-2 text-3xl font-bold text-orange-400">
                S/ {{ number_format($otherIncome, 2) }}
            </p>
        </div>

    </div>

    <!-- GASTOS -->
    <h2 class="mb-4 text-xl font-bold">Gastos del día</h2>

    <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-xl border border-red-900 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Gastos de caja diaria en efectivo</p>
            <p class="mt-2 text-3xl font-bold text-red-400">
                S/ {{ number_format($cashExpenses, 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-red-900 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Gastos por Yape</p>
            <p class="mt-2 text-3xl font-bold text-red-400">
                S/ {{ number_format($yapeExpenses, 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-red-900 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Gastos por Plin</p>
            <p class="mt-2 text-3xl font-bold text-red-400">
                S/ {{ number_format($plinExpenses, 2) }}
            </p>
        </div>

    </div>

    <!-- RESUMEN DE CAJA -->
    <h2 class="mb-4 text-xl font-bold">Resumen general de caja</h2>

    <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-2">

        <div class="rounded-xl border border-cyan-700 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Efectivo esperado en caja diaria</p>

            <p class="mt-3 text-4xl font-bold text-cyan-400">
                S/ {{ number_format($expectedCash, 2) }}
            </p>

            <p class="mt-3 text-xs text-slate-500">
                Ingresos en efectivo menos gastos pagados con ingresos del día.
                No incluye el fondo permanente.
            </p>
        </div>

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Total neto del día</p>

            <p class="mt-3 text-4xl font-bold {{ $netTotal >= 0 ? 'text-green-400' : 'text-red-400' }}">
                S/ {{ number_format($netTotal, 2) }}
            </p>

            <p class="mt-3 text-xs text-slate-500">
                Ingresos menos gastos registrados. No incluye el fondo permanente.
            </p>
        </div>

    </div>

    <!-- ESTADO DEL CIERRE -->
    <section class="mb-8 rounded-xl border border-slate-800 bg-slate-900 p-6">

        <h2 class="mb-4 text-xl font-bold">Estado de mi caja</h2>

        @if (!$closing)

            <div class="rounded-lg border border-yellow-800 bg-yellow-950/30 p-4 text-yellow-300">
                <strong>Cierre pendiente.</strong>
                Todavía no has registrado el cierre definitivo de esta fecha.
            </div>

        @elseif ($closing->status === 'closed')

            <div class="rounded-lg border border-green-800 bg-green-950/30 p-4 text-green-300">
                <strong>Caja cerrada.</strong>
                Este cierre ya fue registrado como definitivo.

                <p class="mt-2 text-sm">
                    Efectivo esperado:
                    S/ {{ number_format($closing->expected_cash_snapshot, 2) }}
                </p>

                <p class="text-sm">
                    Efectivo contado:
                    S/ {{ number_format($closing->counted_cash, 2) }}
                </p>

                @php
                    $cashDifference = round(
                        (float) $closing->counted_cash -
                        (float) $closing->expected_cash_snapshot,
                        2
                    );
                @endphp

                <p class="text-sm">
                    Diferencia: S/ {{ number_format($cashDifference, 2) }}
                </p>
                <p class="mt-2 text-sm font-semibold {{ $cashDifference > 0 ? 'text-green-400' : ($cashDifference < 0 ? 'text-red-400' : 'text-slate-300') }}">
                    @if ($cashDifference > 0)
                        Sobrante físico registrado: S/ {{ number_format($cashDifference, 2) }}
                    @elseif ($cashDifference < 0)
                        Faltante físico registrado: S/ {{ number_format(abs($cashDifference), 2) }}
                    @else
                        Sin sobrante ni faltante físico.
                    @endif
                </p>

                <p class="text-sm">
                    Fecha de cierre: {{ $closing->closed_at }}
                </p>
            </div>

        @else

            <div class="rounded-lg border border-yellow-800 bg-yellow-950/30 p-4 text-yellow-300">
                <strong>Caja abierta.</strong>
                Este registro fue reabierto y está pendiente de un nuevo cierre.
            </div>

        @endif

    </section>

    <!-- FORMULARIO DE CIERRE -->
    @if (!$closing || $closing->status !== 'closed')

        <section class="mb-10 rounded-xl border border-cyan-800 bg-slate-900 p-6">

            <h2 class="mb-2 text-2xl font-bold text-cyan-400">
                Registrar cierre definitivo
            </h2>

            <p class="mb-6 text-sm text-slate-400">
                Verifica los importes antes de confirmar el cierre diario.
            </p>

            <form action="{{ route('cash-closing.store') }}" method="POST">
                @csrf

                <input type="hidden" name="closing_date" value="{{ $date }}">

                <div class="mb-6 grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Efectivo contado en caja (S/)
                        </label>

                        <input type="number" name="counted_cash"
                               step="0.01" min="0" required
                               value="{{ old('counted_cash', $closing->counted_cash ?? '') }}"
                               placeholder="Ejemplo: 250.00"
                               class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">

                        <div class="mt-3 rounded-lg border border-slate-700 bg-slate-900 p-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400">Efectivo esperado</span>
                                <span>S/ {{ number_format($expectedCash, 2) }}</span>
                            </div>
                            <div class="mt-2 flex justify-between text-sm">
                                <span class="text-slate-400">Sobrante físico</span>
                                <span id="cashSurplusPreview" class="font-semibold text-green-400">S/ 0.00</span>
                            </div>
                            <div class="mt-1 flex justify-between text-sm">
                                <span class="text-slate-400">Faltante físico</span>
                                <span id="cashShortagePreview" class="font-semibold text-red-400">S/ 0.00</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">
                                Se calcula automáticamente. El sobrante no se registra como venta ni aumenta los ingresos.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Meta diaria (S/)
                        </label>

                        <input type="number" name="daily_target"
                               step="0.01" min="0"
                               value="{{ old('daily_target', $closing->daily_target ?? 0) }}"
                               class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                    </div>

                </div>

                <!-- AJUSTES -->
                <h3 class="mb-4 text-lg font-bold text-white">
                    Ajustes adicionales
                </h3>

                <p class="mb-4 text-sm text-slate-400">
                    Registra conceptos adicionales o diferencias justificadas.
                    Los ajustes no modifican automáticamente los ingresos.
                </p>

                <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">

                    @for ($i = 1; $i <= 4; $i++)

                        <div class="rounded-lg border {{ $i === 4 ? 'border-green-700 bg-green-950/20' : 'border-slate-700 bg-slate-800' }} p-4">

                            <p class="mb-3 font-semibold {{ $i === 4 ? 'text-green-400' : 'text-cyan-400' }}">
                                @if ($i === 4)
                                    Sobrante físico (automático)
                                @else
                                    Ajuste {{ $i }}
                                @endif
                            </p>

                            <label class="mb-2 block text-sm text-slate-300">
                                Concepto
                            </label>

                            @if ($i === 4)
                                <input type="text"
                                       name="adjustment_4_name"
                                       value="Sobrante físico"
                                       readonly
                                       class="mb-3 w-full rounded-lg border border-green-800 bg-slate-900 p-3 text-green-300">
                            @else
                                <input type="text"
                                       name="adjustment_{{ $i }}_name"
                                       maxlength="100"
                                       value="{{ old('adjustment_' . $i . '_name', $closing->{'adjustment_' . $i . '_name'} ?? '') }}"
                                       placeholder="Descripción del ajuste"
                                       class="mb-3 w-full rounded-lg border border-slate-600 bg-slate-900 p-3 text-white">
                            @endif

                            <label class="mb-2 block text-sm text-slate-300">
                                Importe (S/)
                            </label>

                            @if ($i === 4)
                                <input type="number"
                                       id="cashSurplusAdjustment"
                                       name="adjustment_4_amount"
                                       step="0.01"
                                       min="0"
                                       value="0.00"
                                       readonly
                                       class="w-full rounded-lg border border-green-800 bg-slate-900 p-3 font-bold text-green-300">
                                <p class="mt-2 text-xs text-slate-400">
                                    Se calcula comparando el efectivo contado con el efectivo esperado.
                                </p>
                            @else
                                <input type="number"
                                       name="adjustment_{{ $i }}_amount"
                                       step="0.01"
                                       value="{{ old('adjustment_' . $i . '_amount', $closing->{'adjustment_' . $i . '_amount'} ?? 0) }}"
                                       class="w-full rounded-lg border border-slate-600 bg-slate-900 p-3 text-white">
                            @endif

                        </div>

                    @endfor

                </div>

                <!-- OBSERVACIONES -->
                <div class="mb-6">
                    <label class="mb-2 block text-sm font-semibold text-slate-300">
                        Observaciones del cierre
                    </label>

                    <textarea name="notes" rows="4"
                              placeholder="Escribe alguna observación sobre el cierre..."
                              class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">{{ old('notes', $closing->notes ?? '') }}</textarea>
                </div>

                <div class="mb-6 rounded-lg border border-yellow-800 bg-yellow-950/20 p-4 text-sm text-yellow-300">
                    Al confirmar, el cierre quedará registrado como definitivo.
                    Si necesitas corregirlo posteriormente, deberás solicitar al administrador que lo reabra.
                </div>

                <button type="submit"
                        onclick="return confirm('¿Estás seguro de registrar el cierre definitivo de caja?')"
                        class="w-full rounded-lg bg-cyan-600 px-6 py-4 font-bold hover:bg-cyan-500 md:w-auto">
                    Confirmar cierre de caja
                </button>

            </form>

        </section>

    @endif

    <!-- SUPERVISIÓN ADMINISTRADOR -->
    @if ($isAdmin)

        <section class="mb-10 rounded-xl border border-purple-800 bg-slate-900 p-6">

            <h2 class="mb-2 text-2xl font-bold text-purple-400">
                Supervisión de cierres
            </h2>

            <p class="mb-6 text-sm text-slate-400">
                Cierres registrados por todos los asesores para el día {{ $date }}.
            </p>

            @if ($advisorClosings->isEmpty())

                <div class="rounded-lg border border-slate-700 bg-slate-800 p-5 text-center text-slate-400">
                    No hay cierres registrados para esta fecha.
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">

                        <thead class="border-b border-slate-700 text-slate-400">
                            <tr>
                                <th class="p-3">Asesor</th>
                                <th class="p-3">Efectivo esperado</th>
                                <th class="p-3">Efectivo contado</th>
                                <th class="p-3">Sobrante físico</th>
                                <th class="p-3">Total neto</th>
                                <th class="p-3">Estado</th>
                                <th class="p-3">Acción</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($advisorClosings as $advisorClosing)

                                <tr class="border-b border-slate-800">

                                    <td class="p-3 font-semibold">
                                        {{ $advisorClosing->advisor_name ?? 'Usuario #' . $advisorClosing->closed_by }}
                                    </td>

                                    <td class="p-3 text-cyan-400">
                                        S/ {{ number_format($advisorClosing->expected_cash_snapshot ?? 0, 2) }}
                                    </td>

                                    <td class="p-3">
                                        S/ {{ number_format($advisorClosing->counted_cash ?? 0, 2) }}
                                    </td>

                                    <td class="p-3 text-green-400">
                                        @php
                                            $advisorDifference = round(
                                                (float) ($advisorClosing->counted_cash ?? 0) -
                                                (float) ($advisorClosing->expected_cash_snapshot ?? 0),
                                                2
                                            );
                                        @endphp
                                        S/ {{ number_format(max(0, $advisorDifference), 2) }}
                                    </td>

                                    <td class="p-3 text-green-400">
                                        S/ {{ number_format($advisorClosing->net_total_snapshot ?? 0, 2) }}
                                    </td>

                                    <td class="p-3">

                                        @if ($advisorClosing->status === 'closed')
                                            <span class="rounded-full bg-green-900 px-3 py-1 text-green-300">
                                                Cerrada
                                            </span>
                                        @elseif ($advisorClosing->status === 'open')
                                            <span class="rounded-full bg-yellow-900 px-3 py-1 text-yellow-300">
                                                Reabierta
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-900 px-3 py-1 text-red-300">
                                                Pendiente
                                            </span>
                                        @endif

                                    </td>

                                    <td class="p-3">

                                        @if ($advisorClosing->status === 'closed')

                                            <form action="{{ route('cash-closing.reopen', $advisorClosing->id) }}"
                                                  method="POST" class="space-y-2">
                                                @csrf

                                                <input type="text" name="reason"
                                                       required minlength="5" maxlength="1000"
                                                       placeholder="Motivo de reapertura"
                                                       class="w-full rounded-lg border border-slate-700 bg-slate-800 p-2 text-white">

                                                <button type="submit"
                                                        onclick="return confirm('¿Confirmas la reapertura de esta caja?')"
                                                        class="rounded-lg bg-red-700 px-3 py-2 font-semibold hover:bg-red-600">
                                                    Reabrir caja
                                                </button>
                                            </form>

                                        @else

                                            <span class="text-slate-500">Sin acciones</span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

            @endif

        </section>

    @endif

    <footer class="border-t border-slate-800 py-6 text-center text-sm text-slate-500">
        CLAN OF GAMERS | Sistema de control y administración de caja
    </footer>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const countedInput = document.querySelector('input[name="counted_cash"]');
    const expected = Number(@json((float) $expectedCash));
    const surplusOutput = document.getElementById('cashSurplusPreview');
    const shortageOutput = document.getElementById('cashShortagePreview');
    const surplusAdjustment = document.getElementById('cashSurplusAdjustment');

    if (!countedInput || !surplusOutput || !shortageOutput) return;

    function updateCashDifference() {
        const counted = Math.max(0, Number(countedInput.value || 0));
        const difference = Math.round((counted - expected) * 100) / 100;
        const surplus = Math.max(0, difference);

        surplusOutput.textContent = 'S/ ' + surplus.toFixed(2);
        shortageOutput.textContent = 'S/ ' + Math.max(0, -difference).toFixed(2);

        if (surplusAdjustment) {
            surplusAdjustment.value = surplus.toFixed(2);
        }
    }

    countedInput.addEventListener('input', updateCashDifference);
    updateCashDifference();
});
</script>

</body>
</html>
