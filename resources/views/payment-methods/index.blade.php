@extends('layouts.app')

@section('title', 'Métodos de pago')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Métodos de pago</h1>
            <p class="mt-1 text-sm text-slate-400">
                Administra los medios de pago de CLAN OF GAMERS.
            </p>
        </div>

        <a href="{{ route('admin.payment-methods.create') }}"
           class="rounded-xl bg-cyan-500 px-5 py-3 text-center font-semibold text-slate-950 transition hover:bg-cyan-400">
            + Nuevo método
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-700 bg-slate-900">
        <div class="border-b border-slate-700 p-5">
            <h2 class="font-semibold text-white">Medios registrados</h2>
            <p class="mt-1 text-sm text-slate-400">
                Total: {{ $paymentMethods->count() }} métodos
            </p>
        </div>

        @forelse($paymentMethods as $method)
            <div class="flex flex-col gap-4 border-b border-slate-800 p-5 last:border-0 md:flex-row md:items-center md:justify-between">

                <div class="flex items-center gap-4">
                    @if($method->qr_image)
                        <img src="{{ asset('storage/'.$method->qr_image) }}"
                             alt="QR {{ $method->name }}"
                             class="h-16 w-16 rounded-xl bg-white object-contain p-1">
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-slate-800 text-2xl text-cyan-400">
                            <span>₲</span>
                        </div>
                    @endif

                    <div>
                        <h3 class="font-bold text-white">{{ $method->name }}</h3>
                        <p class="text-sm text-slate-400">{{ $method->type }}</p>
                        <p class="mt-1 text-sm text-slate-300">
                            {{ $method->account_number ?: 'Sin número o cuenta' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Titular: {{ $method->account_holder ?: 'No especificado' }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if($method->active)
                        <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">
                            Activo
                        </span>
                    @else
                        <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                            Inactivo
                        </span>
                    @endif

                    <a href="{{ route('admin.payment-methods.edit', $method) }}"
                       class="rounded-lg border border-slate-600 px-4 py-2 text-sm text-slate-200 hover:bg-slate-800">
                        Editar
                    </a>

                    <form action="{{ route('admin.payment-methods.toggle', $method) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="rounded-lg border border-slate-600 px-4 py-2 text-sm text-slate-200 hover:bg-slate-800">
                            {{ $method->active ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <p class="font-semibold text-white">No hay métodos de pago registrados.</p>
                <p class="mt-2 text-sm text-slate-400">
                    Registra tu primer método para comenzar.
                </p>
            </div>
        @endforelse
    </div>
</div>
@endsection
