@extends('customer.auth.layout')

@section('title', 'Mis solicitudes | CLAN OF GAMERS')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-white">
        📝 Mis solicitudes
    </h2>

    <p class="mt-2 text-sm text-slate-400">
        Consulta el estado de tus solicitudes de membresía.
    </p>
</div>

<div class="space-y-4">

    @forelse ($requests as $item)

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">

            <div class="flex items-center justify-between gap-3">
                <h3 class="font-bold text-white">
                    {{ $item->plan->name ?? 'Plan no disponible' }}
                </h3>

                @if ($item->status === 'pending')
                    <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400">
                        Pendiente
                    </span>
                @elseif ($item->status === 'approved')
                    <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">
                        Aprobada
                    </span>
                @else
                    <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                        Rechazada
                    </span>
                @endif
            </div>

            <div class="mt-4 space-y-2 text-sm text-slate-400">
                <p>
                    Tipo:
                    {{ $item->request_type === 'renewal' ? 'Renovación' : 'Nueva membresía' }}
                </p>

                <p>
                    Importe:
                    <span class="font-semibold text-white">
                        S/ {{ number_format((float) $item->amount, 2) }}
                    </span>
                </p>

                <p>
                    Fecha:
                    {{ $item->requested_at->format('d/m/Y H:i') }}
                </p>

                @if ($item->status === 'rejected' && $item->notes)
                    <p class="rounded-lg bg-red-950/30 p-3 text-red-300">
                        {{ $item->notes }}
                    </p>
                @endif
            </div>

        </div>

    @empty

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-8 text-center">
            <p class="text-3xl">📋</p>

            <p class="mt-3 font-semibold text-white">
                Todavía no tienes solicitudes
            </p>

            <p class="mt-2 text-sm text-slate-400">
                Explora nuestros planes para comenzar.
            </p>
        </div>

    @endforelse

    {{ $requests->links() }}

</div>

<div class="mt-6 text-center">
    <a href="{{ route('customer.plans') }}"
       class="font-semibold text-cyan-400 hover:text-cyan-300">
        Ver planes disponibles
    </a>
</div>

@endsection
