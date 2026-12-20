@extends('customer.auth.layout')

@section('title', 'Planes disponibles | CLAN OF GAMERS')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-white">
        🎟️ Planes disponibles
    </h2>

    <p class="mt-2 text-sm text-slate-400">
        Selecciona tu plan, realiza el pago y adjunta tu comprobante.
    </p>
</div>

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-700 bg-red-950/50 p-4 text-sm text-red-300">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- MÉTODOS DE PAGO ACTIVOS --}}
<div class="mb-8">
    <h3 class="mb-4 text-lg font-bold text-white">
        💳 Métodos de pago disponibles
    </h3>

    @forelse ($paymentMethods as $method)

        <div class="mb-4 rounded-xl border border-slate-700 bg-slate-900 p-5">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-start">

                @if ($method->qr_image)
                    <div class="shrink-0">
                        <img
                            src="{{ asset('storage/'.$method->qr_image) }}"
                            alt="QR de {{ $method->name }}"
                            class="h-44 w-44 rounded-xl bg-white object-contain p-2">
                    </div>
                @endif

                <div class="flex-1">
                    <h4 class="text-xl font-bold text-cyan-400">
                        {{ $method->name }}
                    </h4>

                    <p class="mt-1 text-sm text-slate-400">
                        {{ $method->type }}
                    </p>

                    @if ($method->account_number)
                        <div class="mt-4">
                            <p class="text-xs text-slate-500">
                                Número o cuenta
                            </p>

                            <p class="text-xl font-bold tracking-wide text-white">
                                {{ $method->account_number }}
                            </p>
                        </div>
                    @endif

                    @if ($method->account_holder)
                        <div class="mt-3">
                            <p class="text-xs text-slate-500">
                                Titular
                            </p>

                            <p class="font-semibold text-slate-200">
                                {{ $method->account_holder }}
                            </p>
                        </div>
                    @endif

                    @if ($method->instructions)
                        <p class="mt-3 text-sm text-slate-300">
                            {{ $method->instructions }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

    @empty

        <div class="rounded-xl border border-amber-700/50 bg-amber-950/20 p-5">
            <p class="font-semibold text-amber-300">
                No hay métodos de pago disponibles.
            </p>

            <p class="mt-2 text-sm text-slate-400">
                El administrador todavía no ha habilitado ningún método de pago.
            </p>
        </div>

    @endforelse
</div>

{{-- PLANES DISPONIBLES --}}
<div class="space-y-5">

    @forelse ($plans as $plan)

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">

            <h3 class="text-xl font-bold text-cyan-400">
                {{ $plan->name }}
            </h3>

            <p class="mt-2 text-sm text-slate-400">
                {{ $plan->description }}
            </p>

            <div class="my-5">
                <span class="text-3xl font-black text-white">
                    S/ {{ number_format((float) $plan->price, 2) }}
                </span>
            </div>

            <div class="space-y-2 text-sm text-slate-300">
                <p>📅 Duración: {{ $plan->duration_days }} días</p>
                <p>🎁 Descuento: {{ $plan->discount_percent }}%</p>
                <p>⏱️ Bonificación: {{ $plan->bonus_minutes }} minutos</p>
            </div>

            @if ($paymentMethods->isNotEmpty())

                <form
                    action="{{ route('customer.membership.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mt-5 space-y-4">

                    @csrf

                    <input
                        type="hidden"
                        name="plan_id"
                        value="{{ $plan->id }}">

                    {{-- Selección del método de pago --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Selecciona tu método de pago *
                        </label>

                        <select
                            name="payment_method_id"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">

                            <option value="">Seleccionar método</option>

                            @foreach ($paymentMethods as $method)
                                <option
                                    value="{{ $method->id }}"
                                    @selected(old('payment_method_id') == $method->id)>
                                    {{ $method->name }} - {{ $method->type }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Número de operación --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Número de operación (opcional)
                        </label>

                        <input
                            type="text"
                            name="payment_reference"
                            maxlength="100"
                            value="{{ old('payment_reference') }}"
                            placeholder="Número de operación"
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-500">
                    </div>

                    {{-- Comprobante obligatorio --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Comprobante de pago *
                        </label>

                        <input
                            type="file"
                            name="proof_image"
                            accept="image/jpeg,image/png,image/webp"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3 text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-600 file:px-3 file:py-2 file:font-semibold file:text-white">

                        <p class="mt-2 text-xs text-slate-500">
                            Formatos permitidos: JPG, PNG y WEBP. Máximo 5 MB.
                        </p>
                    </div>

                    <div class="rounded-lg border border-amber-700/40 bg-amber-950/20 p-3">
                        <p class="text-sm text-amber-300">
                            Tu membresía no se activará inmediatamente.
                            El administrador verificará tu comprobante antes de aprobar la solicitud.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-cyan-600 px-4 py-3 font-bold text-white transition hover:bg-cyan-500">

                        Enviar comprobante y solicitar plan

                    </button>

                </form>

            @else

                <div class="mt-5 rounded-lg bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">
                        No es posible solicitar este plan porque no hay métodos de pago activos.
                    </p>
                </div>

            @endif

        </div>

    @empty

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-8 text-center">
            <p class="text-3xl">🎮</p>

            <p class="mt-3 font-semibold text-white">
                No hay planes disponibles
            </p>

            <p class="mt-2 text-sm text-slate-400">
                Vuelve a consultar más adelante.
            </p>
        </div>

    @endforelse

</div>

<div class="mt-6 text-center">
    <a
        href="{{ route('customer.dashboard') }}"
        class="font-semibold text-cyan-400 hover:text-cyan-300">
        ← Volver a mi portal
    </a>
</div>

@endsection
