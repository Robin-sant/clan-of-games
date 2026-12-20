<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sesiones | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <div class="mx-auto max-w-7xl p-4 md:p-8">

        <!-- ENCABEZADO -->
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-cyan-400">CLAN OF GAMERS</h1>
                <p class="mt-1 text-slate-400">Administración de sesiones</p>
            </div>

            <a href="{{ url('/dashboard') }}" class="rounded-lg bg-slate-800 px-4 py-2 hover:bg-slate-700">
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
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- RESUMEN -->
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Máquinas disponibles</p>
                <p class="mt-2 text-3xl font-bold text-green-400">
                    {{ $machines->where('status', 'available')->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Máquinas ocupadas</p>
                <p class="mt-2 text-3xl font-bold text-blue-400">
                    {{ $machines->where('status', 'occupied')->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">Sesiones activas</p>
                <p class="mt-2 text-3xl font-bold text-cyan-400">
                    {{ $sessions->count() }}
                </p>
            </div>

        </div>

        <!-- FORMULARIO Y MÁQUINAS -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

            <!-- NUEVA SESIÓN -->
            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5">

                <h2 class="mb-5 text-xl font-bold">Iniciar nueva sesión</h2>

                <form action="{{ route('sessions.store') }}" method="POST" id="sessionForm">

                    @csrf

                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">
                            Seleccionar máquina
                        </label>

                        <select name="machine_id" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">

                            <option value="">Seleccionar máquina</option>

                            @foreach ($machines->where('status', 'available') as $machine)
                                <option value="{{ $machine->id }}">
                                    {{ $machine->name }} - S/ {{ $machine->hourly_rate }}/hora
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">
                            Modalidad de sesión
                        </label>

                        <select name="session_mode" id="session_mode" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">

                            <option value="prepaid">Tiempo contratado</option>
                            <option value="open">Por consumo</option>

                        </select>
                    </div>

                    <div class="mb-5" id="plannedMinutesBox">
                        <label class="mb-2 block text-sm text-slate-300">
                            Minutos contratados
                        </label>

                        <input type="number" name="planned_minutes" id="planned_minutes" min="1"
                            placeholder="Ejemplo: 60"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">
                    </div>

                    <!-- TIPO DE CLIENTE -->
                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">
                            Tipo de cliente
                        </label>

                        <select id="customerType" class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">

                            <option value="walkin">Cliente ocasional</option>
                            <option value="registered">Cliente registrado</option>
                            <option value="subscriber">Suscriptor con QR</option>

                        </select>
                    </div>

                    <!-- CLIENTE OCASIONAL -->
                    <div id="walkinBox" class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">
                            Nombre del cliente
                        </label>

                        <input type="text" id="walkinName" maxlength="120" placeholder="Nombre del cliente"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">
                    </div>

                    <!-- CLIENTE REGISTRADO -->
                    <div id="registeredBox" class="mb-5 hidden">
                        <label class="mb-2 block text-sm text-slate-300">
                            Seleccionar cliente
                        </label>

                        <select id="registeredCustomer"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">

                            <option value="">Seleccionar cliente</option>

                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" data-name="{{ $customer->full_name }}">
                                    {{ $customer->full_name }} - {{ $customer->customer_code }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- SUSCRIPTOR QR -->
                    <div id="subscriberBox" class="mb-5 hidden">

                        <label class="mb-2 block text-sm text-slate-300">
                            Código del suscriptor
                        </label>

                        <div class="flex gap-2">
                            <input type="text" id="customerCode" placeholder="Escribir o escanear código"
                                class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-800 p-3">

                            <button type="button" id="lookupButton"
                                class="rounded-lg bg-blue-600 px-4 py-2 font-semibold hover:bg-blue-500">
                                Buscar
                            </button>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <button type="button" id="startScanner"
                                class="rounded-lg bg-cyan-700 px-4 py-2 hover:bg-cyan-600">
                                Activar cámara
                            </button>

                            <button type="button" id="stopScanner"
                                class="hidden rounded-lg bg-red-700 px-4 py-2 hover:bg-red-600">
                                Detener cámara
                            </button>

                        </div>

                        <div id="qr-reader" class="mt-4 w-full overflow-hidden rounded-lg">
                        </div>

                        <p id="qrMessage" class="mt-2 text-sm text-slate-400"></p>

                        <div id="membershipInfo"
                            class="mt-4 hidden rounded-lg border border-cyan-800 bg-slate-800 p-4">

                            <h3 class="mb-3 font-bold text-cyan-400">
                                Datos del suscriptor
                            </h3>

                            <p id="subscriberName"></p>
                            <p id="subscriberPlan" class="mt-1"></p>
                            <p id="subscriberExpiry" class="mt-1 text-sm text-slate-400"></p>
                            <p id="subscriberMinutes" class="mt-1 text-sm text-green-400"></p>
                            <p id="subscriberDiscount" class="mt-1 text-sm text-yellow-400"></p>
                        </div>
                    </div>

                    <!-- DATOS DEL CLIENTE -->
                    <input type="hidden" name="customer_id" id="customerId">
                    <input type="hidden" name="customer_name" id="customerName">
                    <input type="hidden" name="customer_membership_id" id="customerMembershipId">
                    <!-- MANDOS -->
                    <div class="mb-5">
                        <label class="mb-2 block text-sm text-slate-300">
                            Mandos adicionales
                        </label>

                        <input type="number" name="mandos" min="0" value="0"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block text-slate-300">
                            Estado del pago
                        </label>

                        <select name="payment_status" id="payment_status" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-4 text-white">

                            <option value="PENDIENTE">Pendiente de pago</option>
                            <option value="PAGADO">Pagado</option>
                            <option value="CANJE">Canje</option>
                        </select>
                    </div>

                    <div id="payment-method-container" class="mb-5">
                        <label class="mb-2 block text-slate-300">
                            Método de pago
                        </label>

                        <select name="payment_method" id="payment_method"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-4 text-white">

                            <option value="cash">Efectivo</option>
                            <option value="yape">Yape</option>
                            <option value="plin">Plin</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-blue-600 p-3 font-bold hover:bg-blue-500">
                        Iniciar sesión
                    </button>

                </form>
            </section>

            <!-- ESTADO DE MÁQUINAS -->
            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5">

                <h2 class="mb-5 text-xl font-bold">Estado de las máquinas</h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                    @foreach ($machines as $machine)
                        <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">

                            <h3 class="font-bold">{{ $machine->name }}</h3>

                            <p class="mt-1 text-sm text-slate-400">
                                {{ $machine->machine_type }}
                            </p>

                            <p class="mt-2 font-semibold">
                                S/ {{ $machine->hourly_rate }}/hora
                            </p>

                            <span
                                class="mt-3 inline-block rounded-full px-3 py-1 text-xs font-semibold
                            {{ $machine->status === 'available' ? 'bg-green-950 text-green-400' : '' }}
                            {{ $machine->status === 'occupied' ? 'bg-blue-950 text-blue-400' : '' }}
                            {{ $machine->status === 'maintenance' ? 'bg-red-950 text-red-400' : '' }}">

                                {{ $machine->status === 'available' ? 'Disponible' : ($machine->status === 'occupied' ? 'Ocupada' : 'Mantenimiento') }}

                            </span>

                        </div>
                    @endforeach



                </div>
            </section>

        </div>

        <!-- SESIONES ACTIVAS -->
        <section class="mt-8 rounded-xl border border-slate-800 bg-slate-900 p-5">

            <h2 class="mb-5 text-xl font-bold">Sesiones activas</h2>
            <a href="{{ route('sessions.history') }}"
                class="rounded-lg bg-slate-800 px-4 py-2 text-cyan-400 hover:bg-slate-700">
                📋 Historial de sesiones
            </a>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="border-b border-slate-700 text-slate-400">
                        <tr>
                            <th class="p-3">Máquina</th>
                            <th class="p-3">Cliente</th>
                            <th class="p-3">Mandos</th>
                            <th class="p-3">Inicio</th>
                            <th class="p-3">Tiempo</th>
                            <th class="p-3">Modalidad</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sessions as $session)
                            <tr class="border-b border-slate-800">

                                <td class="p-3">
                                    {{ $session->machine->name ?? 'Sin máquina' }}
                                </td>

                                <td class="p-3">
                                    {{ $session->customer->full_name ?? ($session->customer_name ?? 'Cliente ocasional') }}
                                </td>

                                <td class="p-3">
                                    <span
                                        class="font-semibold text-cyan-300">{{ (int) ($session->mandos ?? 0) }}</span>
                                    <p class="text-xs text-slate-400">S/
                                        {{ number_format((int) ($session->mandos ?? 0) * 1, 2) }}</p>
                                </td>

                                <td class="p-3">
                                    {{ $session->start_time }}
                                </td>

                                <td class="p-3">
                                    <div>
                                        <p class="session-timer font-mono text-lg font-bold text-cyan-400"
                                            data-start="{{ $session->start_time->timestamp }}"
                                            data-paused="{{ $session->paused_seconds ?? 0 }}"
                                            data-pause-start="{{ $session->paused_at ? $session->paused_at->timestamp : '' }}"
                                            data-mode="{{ $session->session_mode }}"
                                            data-payment-status="{{ $session->payment_status }}"
                                            data-planned="{{ $session->planned_minutes ?? 0 }}"
                                            data-rate="{{ $session->hourly_rate_snapshot }}"
                                            data-mandos="{{ (int) ($session->mandos ?? 0) }}"
                                            data-mando-price="1.00">
                                            Calculando...
                                        </p>

                                        <p class="session-timer-status text-xs text-slate-400">
                                            Calculando estado...
                                        </p>

                                        <p class="session-amount mt-1 text-sm font-bold text-yellow-400">
                                            Total: S/ 0.00
                                        </p>
                                        <p class="session-amount-detail text-xs text-slate-400">
                                            Juego: S/ 0.00 · Mandos: S/ 0.00
                                        </p>
                                    </div>
                                </td>

                                <td class="p-3">
                                    {{ $session->session_mode === 'prepaid' ? 'Contratado' : 'Por consumo' }}
                                </td>

                                <!-- ESTADO -->
                                <td class="p-3">

                                    @if ($session->paused_at)
                                        <span class="rounded-full bg-yellow-950 px-3 py-1 text-yellow-400">
                                            Pausada
                                        </span>
                                    @else
                                        <span class="rounded-full bg-green-950 px-3 py-1 text-green-400">
                                            Activa
                                        </span>
                                    @endif

                                </td>

                                <!-- ACCIONES -->

                                <td class="p-3">

                                    <div class="flex flex-wrap gap-2">

                                        {{-- PAUSAR O REANUDAR --}}
                                        @if ($session->paused_at)
                                            <form action="{{ route('sessions.resume', $session->id) }}"
                                                method="POST" class="session-control-form" data-action="resume">
                                                @csrf

                                                <button type="submit"
                                                    class="rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-500">
                                                    Reanudar
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('sessions.pause', $session->id) }}" method="POST"
                                                class="session-control-form" data-action="pause">
                                                @csrf

                                                <button type="submit"
                                                    class="rounded-lg bg-yellow-600 px-4 py-2 font-semibold text-white hover:bg-yellow-500">
                                                    Pausar
                                                </button>
                                            </form>
                                        @endif

                                        {{-- ACTUALIZAR MANDOS DURANTE LA SESIÓN --}}
                                        <form action="{{ route('sessions.details', $session->id) }}" method="POST"
                                            class="flex flex-wrap items-center gap-2 rounded-lg border border-slate-700 bg-slate-800 p-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="text-xs text-slate-300"
                                                for="mandos-{{ $session->id }}">Mandos</label>
                                            <input type="number" id="mandos-{{ $session->id }}" name="mandos"
                                                min="0" max="100" required
                                                value="{{ (int) ($session->mandos ?? 0) }}"
                                                class="w-20 rounded-lg border border-slate-600 bg-slate-900 p-2 text-white">
                                            <input type="hidden" name="extra_amount"
                                                value="{{ number_format((float) ($session->extra_amount ?? 0), 2, '.', '') }}">
                                            <button type="submit"
                                                class="rounded-lg bg-cyan-700 px-3 py-2 text-xs font-semibold text-white hover:bg-cyan-600">
                                                Actualizar
                                            </button>
                                        </form>

                                        {{-- FINALIZAR --}}
                                        <form action="{{ route('sessions.finish', $session->id) }}" method="POST"
                                            class="finish-session-form" data-session-id="{{ $session->id }}"
                                            data-bonus-minutes="{{ (int) ($session->customerMembership?->bonus_minutes_remaining ?? 0) }}"
                                            data-plan-discount="{{ (float) ($session->customerMembership?->plan?->discount_percent ?? 0) }}"
                                            data-has-membership="{{ $session->customer_membership_id ? 1 : 0 }}"
                                            data-already-paid="{{ number_format((float) ($session->payments?->sum('amount') ?? 0), 2, '.', '') }}"
                                            data-extra-amount="{{ number_format((float) ($session->extra_amount ?? 0), 2, '.', '') }}"
                                            data-pending-consumptions="{{ number_format((float) ($session->consumos?->where('estado', 'pendiente')->sum('subtotal') ?? 0), 2, '.', '') }}">

                                            @csrf
                                            <input type="hidden" name="payments[cash]" value="0">
                                            <input type="hidden" name="payments[yape]" value="0">
                                            <input type="hidden" name="payments[plin]" value="0">
                                            <input type="hidden" name="payments[canje]" value="0">
                                            <input type="hidden" name="winner_discount" value="0">
                                            <input type="hidden" name="use_bonus_minutes" value="0">

                                            <button type="submit"
                                                class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-500">
                                                Finalizar
                                            </button>

                                        </form>

                                    </div>

                                    {{-- GOLOSINAS DE LA SESIÓN --}}
                                    <div class="w-full mt-3 rounded-lg border border-purple-700 bg-slate-900 p-3">

                                        <div class="mb-3 flex items-center justify-between">
                                            <h3 class="font-bold text-purple-300">
                                                🍫 Golosinas y consumos
                                            </h3>

                                            <span class="text-sm font-bold text-yellow-400">
                                                S/
                                                {{ number_format($session->consumos->where('estado', 'pendiente')->sum('subtotal'), 2) }}
                                            </span>
                                        </div>

                                        {{-- PRODUCTOS CONSUMIDOS --}}
                                        @forelse($session->consumos->where('estado', 'pendiente') as $consumo)
                                            <div
                                                class="mb-2 flex items-center justify-between gap-2 rounded bg-slate-800 p-2">

                                                <div>
                                                    <p class="font-semibold">
                                                        {{ $consumo->producto->nombre ?? 'Producto' }}
                                                    </p>

                                                    <p class="text-xs text-slate-400">
                                                        {{ $consumo->cantidad }} x S/
                                                        {{ number_format($consumo->precio_unitario, 2) }}
                                                    </p>
                                                </div>

                                                <div class="flex items-center gap-2">

                                                    <span class="font-bold text-green-400">
                                                        S/ {{ number_format($consumo->subtotal, 2) }}
                                                    </span>

                                                    <form
                                                        action="{{ route('sessions.consumptions.destroy', [$session->id, $consumo->id]) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('¿Retirar esta golosina y devolver el stock?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="rounded bg-red-700 px-2 py-1 text-xs hover:bg-red-600">
                                                            Retirar
                                                        </button>
                                                    </form>

                                                </div>
                                            </div>

                                        @empty

                                            <p class="mb-3 text-xs text-slate-400">
                                                Todavía no hay golosinas en esta sesión.
                                            </p>
                                        @endforelse

                                        {{-- AGREGAR PRODUCTO --}}
                                        <form action="{{ route('sessions.consumptions.store', $session->id) }}"
                                            method="POST" class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-3">

                                            @csrf

                                            <select name="producto_id" required
                                                class="rounded-lg border border-slate-700 bg-slate-800 p-2 text-sm sm:col-span-2">

                                                <option value="">Seleccionar golosina</option>

                                                @foreach ($productosTienda as $producto)
                                                    <option value="{{ $producto->id }}">
                                                        {{ $producto->nombre }}
                                                        | S/ {{ number_format($producto->precio_venta, 2) }}
                                                        | Stock: {{ $producto->stock }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            <input type="number" name="cantidad" min="1" max="1000"
                                                value="1" required
                                                class="rounded-lg border border-slate-700 bg-slate-800 p-2 text-sm">

                                            <button type="submit"
                                                class="rounded-lg bg-purple-700 px-3 py-2 text-sm font-bold hover:bg-purple-600 sm:col-span-3">

                                                + Agregar golosina

                                            </button>

                                        </form>

                                    </div>


                                </td>


                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="p-5 text-center text-slate-400">
                                    No hay sesiones activas.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <!-- MODAL DE PAGO Y FINALIZACIÓN -->
        <div id="finishModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4">
            <div class="w-full max-w-md rounded-2xl border border-cyan-500/30 bg-slate-900 p-6 shadow-2xl">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-950 text-2xl">🎮</div>
                    <div>
                        <h2 class="text-xl font-bold text-cyan-400">CLAN OF GAMERS</h2>
                        <p class="text-sm text-slate-400">Finalización y pago de sesión</p>
                    </div>
                </div>

                <div class="mb-4 rounded-lg border border-slate-700 bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Saldo pendiente estimado de la sesión</p>
                    <p id="finishBalance" class="mt-1 text-2xl font-bold text-yellow-400">S/ 0.00</p>
                    <p id="finishCalculationNote" class="mt-1 text-xs text-slate-400">
                        El importe definitivo será calculado nuevamente por el servidor.
                    </p>
                    <p id="finishDiscountNote" class="mt-2 text-xs text-cyan-300"></p>
                </div>

                <label id="finishBonusMinutesBox"
                    class="mb-4 hidden items-center gap-2 rounded-lg border border-green-700 bg-green-950/30 p-3 text-sm text-green-200">
                    <input type="checkbox" id="finishApplyBonusMinutes"
                        class="rounded border-green-500 bg-slate-800">
                    <span>
                        Aplicar minutos gratuitos disponibles
                        <span id="finishBonusMinutesAvailable" class="font-bold"></span>
                    </span>
                </label>

                <label id="finishWinnerDiscountBox"
                    class="mb-4 flex items-center gap-2 rounded-lg border border-amber-500/30 bg-amber-950/30 p-3 text-sm text-amber-200">
                    <input type="checkbox" id="finishWinnerDiscount" class="rounded border-amber-500 bg-slate-800">
                    Aplicar descuento de ganador (-40 %) al tiempo de juego
                </label>

                <div class="mb-4 space-y-3">
                    <p class="text-sm font-semibold text-slate-200">Distribuir pago por método</p>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="finishCashAmount" class="mb-1 block text-sm text-slate-300">Efectivo (S/)</label>
                            <input type="number" id="finishCashAmount" min="0" step="0.01" value="0"
                                class="finish-payment-input w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                        </div>
                        <div>
                            <label for="finishYapeAmount" class="mb-1 block text-sm text-slate-300">Yape (S/)</label>
                            <input type="number" id="finishYapeAmount" min="0" step="0.01" value="0"
                                class="finish-payment-input w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                        </div>
                        <div>
                            <label for="finishPlinAmount" class="mb-1 block text-sm text-slate-300">Plin (S/)</label>
                            <input type="number" id="finishPlinAmount" min="0" step="0.01" value="0"
                                class="finish-payment-input w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                        </div>
                        <div>
                            <label for="finishCanjeAmount" class="mb-1 block text-sm text-slate-300">Canje (S/)</label>
                            <input type="number" id="finishCanjeAmount" min="0" step="0.01" value="0"
                                class="finish-payment-input w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-white">
                        </div>
                    </div>
                    <div class="rounded-lg bg-slate-800 p-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-400">Total ingresado</span>
                            <strong id="finishPaymentTotal" class="text-green-400">S/ 0.00</strong>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Puedes combinar efectivo, Yape y Plin. El canje debe registrarse por separado.
                        </p>
                    </div>
                </div>

                <label class="mb-5 flex items-center gap-2 text-sm text-slate-300">
                    <input type="checkbox" id="finishLeavePending" class="rounded border-slate-600 bg-slate-800">
                    Dejar todo el saldo pendiente
                </label>

                <p id="finishPaymentError" class="mb-4 hidden text-sm text-red-400"></p>

                <div class="flex justify-end gap-3">
                    <button type="button" id="cancelFinish"
                        class="rounded-lg bg-slate-700 px-5 py-2 font-semibold text-white hover:bg-slate-600">
                        Cancelar
                    </button>
                    <button type="button" id="confirmFinish"
                        class="rounded-lg bg-red-600 px-5 py-2 font-semibold text-white hover:bg-red-500">
                        Finalizar sesión
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL PERSONALIZADO PARA PAUSAR Y REANUDAR -->
        <div id="sessionControlModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4">
            <div class="w-full max-w-md rounded-2xl border border-cyan-500/30 bg-slate-900 p-6 shadow-2xl">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-950 text-2xl">🎮</div>
                    <div>
                        <h2 class="text-xl font-bold text-cyan-400">CLAN OF GAMERS</h2>
                        <p class="text-sm text-slate-400">Control de sesión</p>
                    </div>
                </div>
                <h3 id="controlModalTitle" class="mb-2 text-lg font-semibold text-white">Confirmar acción</h3>
                <p id="controlModalMessage" class="mb-6 text-sm text-slate-400">¿Deseas continuar?</p>
                <div class="flex justify-end gap-3">
                    <button type="button" id="cancelControl"
                        class="rounded-lg bg-slate-700 px-5 py-2 font-semibold text-white hover:bg-slate-600">Cancelar</button>
                    <button type="button" id="confirmControl"
                        class="rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white hover:bg-blue-500">Confirmar</button>
                </div>
            </div>
        </div>

    </div>

    <script>
        const customerType = document.getElementById('customerType');
        const walkinBox = document.getElementById('walkinBox');
        const registeredBox = document.getElementById('registeredBox');
        const subscriberBox = document.getElementById('subscriberBox');

        const customerId = document.getElementById('customerId');
        const customerName = document.getElementById('customerName');
        const customerMembershipId = document.getElementById('customerMembershipId');

        const walkinName = document.getElementById('walkinName');
        const registeredCustomer = document.getElementById('registeredCustomer');

        const sessionMode = document.getElementById('session_mode');
        const plannedMinutesBox = document.getElementById('plannedMinutesBox');
        const plannedMinutes = document.getElementById('planned_minutes');

        let qrScanner = null;
        let scannerRunning = false;
        let subscriberLoaded = false;

        // TIPO DE CLIENTE
        function updateCustomerType() {

            const type = customerType.value;

            walkinBox.classList.toggle('hidden', type !== 'walkin');
            registeredBox.classList.toggle('hidden', type !== 'registered');
            subscriberBox.classList.toggle('hidden', type !== 'subscriber');

            // Limpiar datos del cliente
            customerId.value = '';
            customerName.value = '';
            customerMembershipId.value = '';

            registeredCustomer.value = '';
            walkinName.value = '';
            // Reiniciar estado del suscriptor
            subscriberLoaded = false;

            document.getElementById('membershipInfo').classList.add('hidden');
            document.getElementById('qrMessage').textContent = '';

            walkinName.required = type === 'walkin';
        }
        customerType.addEventListener('change', updateCustomerType);

        // CLIENTE REGISTRADO
        registeredCustomer.addEventListener('change', function() {

            const option = this.options[this.selectedIndex];

            customerId.value = this.value;
            customerName.value = option.dataset.name || '';

        });

        // CLIENTE OCASIONAL
        walkinName.addEventListener('input', function() {

            customerName.value = this.value;

        });

        // MODALIDAD DE SESIÓN
        function updateSessionMode() {

            const prepaid = sessionMode.value === 'prepaid';

            plannedMinutesBox.classList.toggle('hidden', !prepaid);
            plannedMinutes.required = prepaid;

        }

        sessionMode.addEventListener('change', updateSessionMode);
        // BUSCAR SUSCRIPTOR
        async function lookupSubscriber(code) {

            const message = document.getElementById('qrMessage');

            message.textContent = 'Buscando suscriptor...';

            try {

                const response = await fetch(
                    "{{ route('sessions.lookup-subscriber') }}", {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },

                        body: JSON.stringify({
                            qr_token: code
                        })
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'No se encontró una membresía vigente.');
                }

                customerId.value = data.customer.id;
                customerName.value = data.customer.full_name;
                customerMembershipId.value = data.membership.id;
                subscriberLoaded = true;

                document.getElementById('subscriberName').textContent =
                    'Cliente: ' + data.customer.full_name;

                document.getElementById('subscriberPlan').textContent =
                    'Plan: ' + data.membership.plan_name;

                document.getElementById('subscriberExpiry').textContent =
                    'Vence: ' + data.membership.end_date;

                document.getElementById('subscriberMinutes').textContent =
                    'Minutos gratuitos disponibles: ' +
                    data.membership.bonus_minutes_remaining;

                document.getElementById('subscriberDiscount').textContent =
                    'Descuento: ' + data.membership.discount_percent + '%';

                document.getElementById('membershipInfo').classList.remove('hidden');

                message.textContent = 'Suscriptor identificado correctamente.';

            } catch (error) {

                customerId.value = '';
                customerName.value = '';

                subscriberLoaded = false;

                document.getElementById('membershipInfo').classList.add('hidden');

                message.textContent = error.message;

            }
        }

        // BUSCAR MANUALMENTE
        document.getElementById('lookupButton').addEventListener('click', function() {

            const code = document.getElementById('customerCode').value.trim();

            if (!code) {

                document.getElementById('qrMessage').textContent =
                    'Ingresa un código de suscriptor.';

                return;
            }

            lookupSubscriber(code);

        });

        // ACTIVAR CÁMARA
        document.getElementById('startScanner').addEventListener('click', async function() {

            const message = document.getElementById('qrMessage');

            if (!window.Html5Qrcode) {

                message.textContent = 'No se pudo cargar el lector QR.';

                return;
            }

            if (scannerRunning) return;

            try {

                qrScanner = new Html5Qrcode('qr-reader');

                await qrScanner.start({
                        facingMode: 'environment'
                    },

                    {
                        fps: 10,
                        qrbox: {
                            width: 220,
                            height: 220
                        }
                    },

                    async (decodedText) => {

                            document.getElementById('customerCode').value = decodedText;

                            await stopScanner();

                            lookupSubscriber(decodedText);

                        },

                        () => {}
                );

                scannerRunning = true;

                document.getElementById('startScanner').classList.add('hidden');
                document.getElementById('stopScanner').classList.remove('hidden');

                message.textContent = 'Cámara activada. Apunta al código QR.';

            } catch (error) {

                message.textContent =
                    'No se pudo activar la cámara. Verifica los permisos del navegador y la conexión segura HTTPS.';

            }
        });

        // DETENER CÁMARA
        async function stopScanner() {

            if (qrScanner && scannerRunning) {

                await qrScanner.stop();
                qrScanner.clear();

            }

            scannerRunning = false;

            document.getElementById('startScanner').classList.remove('hidden');
            document.getElementById('stopScanner').classList.add('hidden');

        }

        document.getElementById('stopScanner').addEventListener('click', stopScanner);

        // VALIDAR FORMULARIO
        document.getElementById('sessionForm').addEventListener('submit', function(event) {

            const type = customerType.value;

            if (type === 'registered' && !customerId.value) {

                event.preventDefault();

                alert('Selecciona un cliente registrado.');

                return;
            }

            if (type === 'subscriber' && !subscriberLoaded) {

                event.preventDefault();

                alert('Primero identifica un suscriptor con una membresía vigente.');

                return;
            }

            if (type === 'walkin') {

                customerName.value = walkinName.value;

            }

        });

        // INICIALIZAR
        updateCustomerType();
        updateSessionMode();

        // TEMPORIZADORES DE SESIONES
        function formatTime(totalSeconds) {
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            return [
                String(hours).padStart(2, '0'),
                String(minutes).padStart(2, '0'),
                String(seconds).padStart(2, '0')
            ].join(':');
        }

        function updateSessionTimers() {
            const now = Math.floor(Date.now() / 1000);

            document.querySelectorAll('.session-timer').forEach(timer => {
                const start = Number(timer.dataset.start);
                const pausedSeconds = Number(timer.dataset.paused || 0);
                const pauseStart = timer.dataset.pauseStart;
                const mode = timer.dataset.mode;
                const plannedMinutes = Number(timer.dataset.planned || 0);
                const hourlyRate = Number(timer.dataset.rate || 0);
                const mandos = Number(timer.dataset.mandos || 0);
                const mandoPrice = Number(timer.dataset.mandoPrice || 1);

                const isPaused = pauseStart !== '';

                let elapsedSeconds;

                if (isPaused) {
                    elapsedSeconds = Number(pauseStart) - start - pausedSeconds;
                } else {
                    elapsedSeconds = now - start - pausedSeconds;
                }

                elapsedSeconds = Math.max(0, elapsedSeconds);
                // Calcular el monto en tiempo real.
                let chargeableSeconds = elapsedSeconds;

                if (mode === 'prepaid') {
                    const contractedSeconds = plannedMinutes * 60;
                    chargeableSeconds = Math.max(0, elapsedSeconds - contractedSeconds);
                }

                // Redondear el tiempo hacia arriba al siguiente S/ 0.50.
                // Los mandos se suman completos y no reciben descuento.
                const rawGameAmount = (chargeableSeconds / 3600) * hourlyRate;
                const gameAmount = rawGameAmount > 0 ?
                    Math.ceil((rawGameAmount - 0.000001) / 0.50) * 0.50 :
                    0;
                const mandoAmount = mandos * mandoPrice;
                const totalAmount = gameAmount + mandoAmount;

                const amountElement = timer.parentElement.querySelector('.session-amount');
                const detailElement = timer.parentElement.querySelector('.session-amount-detail');

                amountElement.textContent = 'Total: S/ ' + totalAmount.toFixed(2);
                detailElement.textContent =
                    'Juego: S/ ' + gameAmount.toFixed(2) +
                    ' · Mandos (' + mandos + '): S/ ' + mandoAmount.toFixed(2);

                const status = timer.parentElement.querySelector('.session-timer-status');

                if (mode === 'prepaid') {
                    const contractedSeconds = plannedMinutes * 60;
                    const remainingSeconds = contractedSeconds - elapsedSeconds;

                    if (remainingSeconds > 0) {
                        timer.textContent = formatTime(remainingSeconds);
                        timer.className = 'session-timer font-mono text-lg font-bold text-cyan-400';

                        status.textContent = isPaused ?
                            'Sesión pausada · Tiempo restante' :
                            'Tiempo contratado restante';

                        status.className = 'session-timer-status text-xs text-slate-400';

                    } else {
                        const overtime = Math.abs(remainingSeconds);

                        timer.textContent = '+' + formatTime(overtime);
                        timer.className = 'session-timer font-mono text-lg font-bold text-red-500';

                        status.textContent = isPaused ?
                            'Tiempo contratado terminado · Pausada' :
                            '¡Tiempo contratado terminado! · Excedente en curso';

                        status.className = 'session-timer-status text-xs font-semibold text-red-400';
                    }

                } else {
                    timer.textContent = formatTime(elapsedSeconds);
                    timer.className = 'session-timer font-mono text-lg font-bold text-green-400';

                    status.textContent = isPaused ?
                        'Sesión pausada' :
                        'Tiempo transcurrido';

                    status.className = 'session-timer-status text-xs text-slate-400';
                }
            });
        }

        updateSessionTimers();
        setInterval(updateSessionTimers, 1000);

        // MODAL DE FINALIZACIÓN Y REGISTRO DE PAGO
        const finishModal = document.getElementById('finishModal');
        const cancelFinish = document.getElementById('cancelFinish');
        const confirmFinish = document.getElementById('confirmFinish');
        const finishBalance = document.getElementById('finishBalance');
        const finishCashAmount = document.getElementById('finishCashAmount');
        const finishYapeAmount = document.getElementById('finishYapeAmount');
        const finishPlinAmount = document.getElementById('finishPlinAmount');
        const finishCanjeAmount = document.getElementById('finishCanjeAmount');
        const finishPaymentInputs = [
            finishCashAmount,
            finishYapeAmount,
            finishPlinAmount,
            finishCanjeAmount
        ];
        const finishPaymentTotal = document.getElementById('finishPaymentTotal');
        const finishLeavePending = document.getElementById('finishLeavePending');
        const finishWinnerDiscount = document.getElementById('finishWinnerDiscount');
        const finishWinnerDiscountBox = document.getElementById('finishWinnerDiscountBox');
        const finishBonusMinutesBox = document.getElementById('finishBonusMinutesBox');
        const finishApplyBonusMinutes = document.getElementById('finishApplyBonusMinutes');
        const finishBonusMinutesAvailable = document.getElementById('finishBonusMinutesAvailable');
        const finishPaymentError = document.getElementById('finishPaymentError');
        const finishDiscountNote = document.getElementById('finishDiscountNote');

        let selectedFinishForm = null;
        let estimatedFinishBalance = 0;
        let selectedBonusMinutesAvailable = 0;

        function roundUpToHalf(value) {
            if (value <= 0) return 0;
            return Math.round(Math.ceil((value - 0.000001) / 0.50) * 0.50 * 100) / 100;
        }

        function roundUpToTenCents(value) {
            if (value <= 0) return 0;
            return Math.round(Math.ceil((value - 0.000001) / 0.10) * 0.10 * 100) / 100;
        }

        function calculateFinishBalance(
            form,
            applyWinnerDiscount = false,
            applyBonusMinutes = false
        ) {
            const row = form.closest('tr');
            const timer = row ? row.querySelector('.session-timer') : null;

            if (!timer) return 0;

            const now = Math.floor(Date.now() / 1000);
            const start = Number(timer.dataset.start || 0);
            const pausedSeconds = Number(timer.dataset.paused || 0);
            const pauseStart = timer.dataset.pauseStart;
            const mode = timer.dataset.mode;
            const plannedMinutes = Number(timer.dataset.planned || 0);
            const hourlyRate = Number(timer.dataset.rate || 0);
            const mandos = Number(timer.dataset.mandos || 0);
            const mandoAmount = mandos * Number(timer.dataset.mandoPrice || 1);

            const planDiscountPercent = Math.max(
                0,
                Math.min(100, Number(form.dataset.planDiscount || 0))
            );

            const alreadyPaid = Math.max(0, Number(form.dataset.alreadyPaid || 0));
            const extraAmount = Math.max(0, Number(form.dataset.extraAmount || 0));

            // Golosinas y productos pendientes de pago.
            const pendingConsumptions = Math.max(
                0,
                Number(form.dataset.pendingConsumptions || 0)
            );

            const elapsedSeconds = Math.max(
                0,
                (pauseStart !== '' ? Number(pauseStart) : now) - start - pausedSeconds
            );

            let contractedAmount = 0;
            let eligibleSeconds = elapsedSeconds;

            if (mode === 'prepaid') {
                contractedAmount = roundUpToHalf(
                    (plannedMinutes / 60) * hourlyRate
                );

                // En prepago, los minutos gratuitos solo cubren el excedente.
                eligibleSeconds = Math.max(
                    0,
                    elapsedSeconds - plannedMinutes * 60
                );
            }

            let bonusSeconds = 0;

            if (applyBonusMinutes && selectedBonusMinutesAvailable > 0) {
                const eligibleWholeMinutes = Math.floor(eligibleSeconds / 60);
                const bonusMinutesUsed = Math.min(
                    selectedBonusMinutesAvailable,
                    eligibleWholeMinutes
                );
                bonusSeconds = bonusMinutesUsed * 60;
            }

            const billableSeconds = Math.max(0, eligibleSeconds - bonusSeconds);
            const rawTimeAmount = (billableSeconds / 3600) * hourlyRate;
            const timeAmount = roundUpToHalf(rawTimeAmount);

            // Se aplica el mayor descuento: plan o ganador. No se acumulan.
            const winnerDiscountPercent = applyWinnerDiscount ? 40 : 0;
            const effectiveDiscountPercent = Math.max(
                planDiscountPercent,
                winnerDiscountPercent
            );

            const grossGameAmount = contractedAmount + timeAmount;
            const discountedGameAmount = Math.round(
                grossGameAmount * (1 - effectiveDiscountPercent / 100) * 100
            ) / 100;

            // Alquiler + mandos + extras + golosinas pendientes.
            const totalBeforePayments =
                discountedGameAmount +
                mandoAmount +
                extraAmount +
                pendingConsumptions;

            // Redondear hacia arriba a múltiplos de S/ 0.10.
            const roundedTotal = roundUpToTenCents(totalBeforePayments);

            // Descontar los pagos ya registrados.
            const balance = Math.max(0, roundedTotal - alreadyPaid);

            return Math.round((balance + Number.EPSILON) * 100) / 100;
        }

        function getFinishPaymentAmounts() {
            return {
                cash: Math.max(0, Number(finishCashAmount.value || 0)),
                yape: Math.max(0, Number(finishYapeAmount.value || 0)),
                plin: Math.max(0, Number(finishPlinAmount.value || 0)),
                canje: Math.max(0, Number(finishCanjeAmount.value || 0))
            };
        }

        function updateFinishPaymentFields() {
            const leavePending = finishLeavePending.checked;

            finishPaymentInputs.forEach(input => {
                input.disabled = leavePending;
                if (leavePending) input.value = '0';
            });

            if (leavePending) {
                finishPaymentError.classList.add('hidden');
            }

            updateFinishPaymentTotal();
        }

        function updateFinishPaymentTotal() {
            const amounts = getFinishPaymentAmounts();
            const total = amounts.cash + amounts.yape + amounts.plin + amounts.canje;
            finishPaymentTotal.textContent = 'S/ ' + total.toFixed(2);
            return { amounts, total };
        }

        finishPaymentInputs.forEach(input => {
            input.addEventListener('input', function() {
                finishLeavePending.checked = false;
                finishPaymentInputs.forEach(field => field.disabled = false);
                updateFinishPaymentTotal();
            });
        });

        document.querySelectorAll('.finish-session-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                selectedFinishForm = this;
                finishWinnerDiscount.checked = false;

                // Los suscriptores ya reciben el descuento de su plan:
                // no deben ver ni poder seleccionar el descuento de ganador.
                const hasMembership = this.dataset.hasMembership === '1';
                finishWinnerDiscountBox.classList.toggle('hidden', hasMembership);

                finishApplyBonusMinutes.checked = false;
                selectedBonusMinutesAvailable = Number(this.dataset.bonusMinutes || 0);
                finishBonusMinutesBox.classList.toggle('hidden', selectedBonusMinutesAvailable <= 0);
                finishBonusMinutesBox.classList.toggle('flex', selectedBonusMinutesAvailable > 0);
                finishBonusMinutesAvailable.textContent = selectedBonusMinutesAvailable > 0 ?
                    '(' + selectedBonusMinutesAvailable + ' disponibles)' :
                    '';
                estimatedFinishBalance = calculateFinishBalance(this, false, false);

                const planDiscount = Math.max(0, Math.min(100, Number(this.dataset.planDiscount || 0)));
                const effectiveDiscount = Math.max(planDiscount, 0);
                finishDiscountNote.textContent = effectiveDiscount > 0 ?
                    'Descuento automático del plan: ' + effectiveDiscount +
                    '% sobre el juego. Mandos y extras se cobran completos.' :
                    'Sin descuento de plan. Mandos y extras se cobran completos.';

                finishBalance.textContent = 'S/ ' + estimatedFinishBalance.toFixed(2);
                finishPaymentInputs.forEach(input => {
                    input.value = '0';
                    input.disabled = false;
                });
                finishCashAmount.value = estimatedFinishBalance.toFixed(2);
                finishLeavePending.checked = false;
                updateFinishPaymentTotal();
                finishPaymentError.classList.add('hidden');

                finishModal.classList.remove('hidden');
                finishModal.classList.add('flex');
            });
        });

        finishLeavePending.addEventListener('change', updateFinishPaymentFields);

        finishWinnerDiscount.addEventListener('change', function() {
            if (!selectedFinishForm) return;
            estimatedFinishBalance = calculateFinishBalance(
                selectedFinishForm,
                this.checked,
                finishApplyBonusMinutes.checked
            );
            const planDiscount = Math.max(0, Number(selectedFinishForm.dataset.planDiscount || 0));
            const effectiveDiscount = Math.max(planDiscount, this.checked ? 40 : 0);
            finishDiscountNote.textContent = effectiveDiscount > 0 ?
                'Descuento aplicado: ' + effectiveDiscount +
                '% (se usa el mayor entre plan y ganador; no se acumulan).' :
                'Sin descuento. Mandos y extras se cobran completos.';
            finishBalance.textContent = 'S/ ' + estimatedFinishBalance.toFixed(2);
            if (!finishLeavePending.checked) {
                // Mantener los importes ingresados; el usuario puede ajustar la distribución.
                updateFinishPaymentTotal();
            }
        });

        finishApplyBonusMinutes.addEventListener('change', function() {
            if (!selectedFinishForm) return;

            estimatedFinishBalance = calculateFinishBalance(
                selectedFinishForm,
                finishWinnerDiscount.checked,
                this.checked
            );

            const planDiscount = Math.max(0, Number(selectedFinishForm.dataset.planDiscount || 0));
            const effectiveDiscount = Math.max(planDiscount, finishWinnerDiscount.checked ? 40 : 0);
            finishDiscountNote.textContent = effectiveDiscount > 0 ?
                'Descuento aplicado: ' + effectiveDiscount +
                '% (se usa el mayor entre plan y ganador; no se acumulan).' :
                'Sin descuento. Mandos y extras se cobran completos.';
            finishBalance.textContent = 'S/ ' + estimatedFinishBalance.toFixed(2);

            if (!finishLeavePending.checked) {
                // Mantener los importes ingresados; el usuario puede ajustar la distribución.
                updateFinishPaymentTotal();
            }
        });

        cancelFinish.addEventListener('click', function() {
            finishModal.classList.add('hidden');
            finishModal.classList.remove('flex');
            confirmFinish.disabled = false;
            confirmFinish.textContent = 'Finalizar sesión';
            selectedFinishForm = null;
            finishApplyBonusMinutes.checked = false;
            selectedBonusMinutesAvailable = 0;
        });

        confirmFinish.addEventListener('click', function() {
            if (!selectedFinishForm) return;

            selectedFinishForm.querySelector('input[name="winner_discount"]').value =
                finishWinnerDiscount.checked ? '1' : '0';
            selectedFinishForm.querySelector('input[name="use_bonus_minutes"]').value =
                finishApplyBonusMinutes.checked ? '1' : '0';

            const paymentFields = {
                cash: selectedFinishForm.querySelector('input[name="payments[cash]"]'),
                yape: selectedFinishForm.querySelector('input[name="payments[yape]"]'),
                plin: selectedFinishForm.querySelector('input[name="payments[plin]"]'),
                canje: selectedFinishForm.querySelector('input[name="payments[canje]"]')
            };

            if (finishLeavePending.checked) {
                Object.values(paymentFields).forEach(field => field.value = '0');
            } else {
                const { amounts, total } = updateFinishPaymentTotal();
                const hasCanje = amounts.canje > 0;
                const hasMoney = amounts.cash > 0 || amounts.yape > 0 || amounts.plin > 0;

                if (finishPaymentInputs.some(input => {
                    const value = Number(input.value);
                    return !Number.isFinite(value) || value < 0;
                })) {
                    finishPaymentError.textContent = 'Ingresa importes válidos, iguales o mayores que cero.';
                    finishPaymentError.classList.remove('hidden');
                    return;
                }

                if (hasCanje && hasMoney) {
                    finishPaymentError.textContent = 'El canje no se puede combinar con efectivo, Yape o Plin.';
                    finishPaymentError.classList.remove('hidden');
                    return;
                }

                if (total > estimatedFinishBalance + 0.009) {
                    finishPaymentError.textContent =
                        'La suma de los pagos no puede superar el saldo pendiente estimado.';
                    finishPaymentError.classList.remove('hidden');
                    return;
                }

                Object.keys(paymentFields).forEach(method => {
                    paymentFields[method].value = amounts[method].toFixed(2);
                });
            }

            confirmFinish.disabled = true;
            confirmFinish.textContent = 'Procesando...';
            selectedFinishForm.submit();
        });

        // MODAL PERSONALIZADO PARA PAUSAR Y REANUDAR
        const controlModal = document.getElementById('sessionControlModal');
        const controlTitle = document.getElementById('controlModalTitle');
        const controlMessage = document.getElementById('controlModalMessage');
        const confirmControl = document.getElementById('confirmControl');
        const cancelControl = document.getElementById('cancelControl');

        let selectedControlForm = null;

        document.querySelectorAll('.session-control-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                selectedControlForm = this;

                if (this.dataset.action === 'pause') {
                    controlTitle.textContent = '¿Pausar sesión?';
                    controlMessage.textContent =
                        'El temporizador se detendrá y el tiempo dejará de acumularse hasta que reanudes la sesión.';
                    confirmControl.textContent = 'Sí, pausar';
                    confirmControl.className =
                        'rounded-lg bg-yellow-600 px-5 py-2 font-semibold text-white hover:bg-yellow-500';
                } else {
                    controlTitle.textContent = '¿Reanudar sesión?';
                    controlMessage.textContent =
                        'El temporizador volverá a funcionar y se continuará contabilizando el tiempo de juego.';
                    confirmControl.textContent = 'Sí, reanudar';
                    confirmControl.className =
                        'rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-500';
                }

                controlModal.classList.remove('hidden');
                controlModal.classList.add('flex');
            });
        });

        cancelControl.addEventListener('click', function() {
            controlModal.classList.add('hidden');
            controlModal.classList.remove('flex');
            selectedControlForm = null;
        });

        confirmControl.addEventListener('click', function() {
            if (selectedControlForm) {
                selectedControlForm.submit();
            }
        });

        const paymentStatus = document.getElementById('payment_status');
        const paymentMethodContainer = document.getElementById('payment-method-container');
        const paymentMethod = document.getElementById('payment_method');

        function updatePaymentMethod() {
            const status = paymentStatus.value;

            paymentMethodContainer.style.display =
                status === 'PAGADO' ? 'block' : 'none';

            paymentMethod.required = status === 'PAGADO';
        }

        paymentStatus.addEventListener('change', updatePaymentMethod);
        updatePaymentMethod();
    </script>

</body>

</html>
