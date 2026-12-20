<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | CLAN OF GAMERS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 p-4 md:p-8">

        <!-- ENCABEZADO -->
        <header class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-2xl font-bold md:text-3xl">
                    👥 Gestión de clientes
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Administración de clientes de CLAN OF GAMERS
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">

                <a href="{{ route('dashboard') }}"
                    class="rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 text-center font-semibold text-cyan-400 transition hover:bg-slate-700">
                    ← Dashboard
                </a>

                <a href="{{ route('customers.create') }}"
                    class="rounded-lg bg-blue-600 px-5 py-3 text-center font-bold text-white transition hover:bg-blue-500">
                    + Registrar cliente
                </a>

            </div>

        </header>

        <!-- MENSAJES -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-400">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-rose-500/30 bg-rose-500/10 p-4 text-sm font-semibold text-rose-400">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <!-- ESTADÍSTICAS -->
        <section class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg">
                <p class="text-sm text-slate-400">Total de clientes</p>
                <h2 class="mt-3 text-4xl font-bold text-cyan-400">
                    {{ $total }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg">
                <p class="text-sm text-slate-400">Clientes activos</p>
                <h2 class="mt-3 text-4xl font-bold text-emerald-400">
                    {{ $active }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg">
                <p class="text-sm text-slate-400">Clientes inactivos</p>
                <h2 class="mt-3 text-4xl font-bold text-rose-400">
                    {{ $inactive }}
                </h2>
            </div>

        </section>

        <!-- BUSCADOR -->
        <section class="mb-6 rounded-xl border border-slate-700 bg-slate-900 p-5">

            <form action="{{ route('customers.index') }}" method="GET"
                class="flex flex-col gap-3 sm:flex-row">

                <div class="flex-1">
                    <label for="search" class="mb-2 block text-sm font-semibold text-slate-300">
                        Buscar cliente
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Nombre, código, teléfono o correo..."
                        class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">
                </div>

                <div class="flex items-end gap-2">

                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500">
                        🔍 Buscar
                    </button>

                    <a href="{{ route('customers.index') }}"
                        class="rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 font-semibold text-slate-300 transition hover:bg-slate-700">
                        Limpiar
                    </a>

                </div>

            </form>

        </section>

        <!-- LISTADO DE CLIENTES -->
        <section>

            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                <h2 class="text-xl font-bold">
                    Clientes registrados
                </h2>

                <span class="text-sm text-slate-400">
                    Resultados: {{ $customers->total() }}
                </span>

            </div>

            <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900">

                <div class="overflow-x-auto">

                   
<table class="w-full min-w-[1150px] text-left text-sm">

    <thead class="border-b border-slate-700 bg-slate-800 text-xs uppercase text-slate-400">
        <tr>
            <th class="px-5 py-4">Código</th>
            <th class="px-5 py-4">Cliente</th>
            <th class="px-5 py-4">Teléfono</th>
            <th class="px-5 py-4">Correo</th>
            <th class="px-5 py-4">Cuenta portal</th>
            <th class="px-5 py-4">Membresía</th>
            <th class="px-5 py-4">Vencimiento</th>
            <th class="px-5 py-4">Estado cliente</th>
            <th class="px-5 py-4">Registro</th>
        </tr>
    </thead>

    <tbody class="divide-y divide-slate-800">

        @forelse($customers as $customer)

            @php
                $account = $customer->accounts;
                $membership = $customer->memberships->first();

                $membershipValid = $membership
                    && $membership->status === 'active'
                    && $membership->end_date
                    && $membership->end_date->toDateString() >= now()->toDateString();
            @endphp

            <tr class="transition hover:bg-slate-800/60">

                {{-- CÓDIGO --}}
                <td class="px-5 py-4 font-bold text-cyan-400">
                    {{ $customer->customer_code }}
                </td>

                {{-- CLIENTE --}}
                <td class="px-5 py-4 font-semibold text-white">
                    {{ $customer->full_name }}
                </td>

                {{-- TELÉFONO --}}
                <td class="px-5 py-4 text-slate-300">
                    {{ $customer->phone ?: 'No registrado' }}
                </td>

                {{-- CORREO --}}
                <td class="px-5 py-4 text-slate-300">
                    {{ $customer->email ?: 'No registrado' }}
                </td>

                {{-- CUENTA DEL PORTAL --}}
                <td class="px-5 py-4">

                    @if(!$account)
                        <span class="text-slate-500">Sin cuenta</span>

                    @elseif($account->active)
                        <span class="rounded-full bg-emerald-500/15 px-3 py-2 text-xs font-bold text-emerald-400">
                            ACTIVA
                        </span>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $account->username }}
                        </p>

                    @else
                        <span class="rounded-full bg-rose-500/15 px-3 py-2 text-xs font-bold text-rose-400">
                            INACTIVA
                        </span>
                    @endif

                </td>

                {{-- MEMBRESÍA --}}
                <td class="px-5 py-4">

                    @if(!$membership)
                        <span class="text-slate-400">
                            Sin membresía
                        </span>

                    @elseif($membershipValid)
                        <span class="font-semibold text-cyan-400">
                            {{ $membership->plan->name ?? 'Plan registrado' }}
                        </span>
                        <p class="mt-1 text-xs text-emerald-400">
                            Vigente
                        </p>

                    @elseif($membership->status === 'active')
                        <span class="font-semibold text-slate-300">
                            {{ $membership->plan->name ?? 'Plan registrado' }}
                        </span>
                        <p class="mt-1 text-xs text-amber-400">
                            Vencida
                        </p>

                    @else
                        <span class="text-slate-400">
                            {{ $membership->plan->name ?? 'Plan registrado' }}
                        </span>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $membership->status }}
                        </p>
                    @endif

                </td>

                {{-- VENCIMIENTO --}}
                <td class="px-5 py-4 text-slate-300">

                    @if($membership && $membership->end_date)
                        {{ $membership->end_date->format('d/m/Y') }}
                    @else
                        —
                    @endif

                </td>

                {{-- ESTADO DEL CLIENTE --}}
                <td class="px-5 py-4">

                    @if($customer->active)
                        <span class="rounded-full bg-emerald-500/15 px-3 py-2 text-xs font-bold text-emerald-400">
                            ACTIVO
                        </span>
                    @else
                        <span class="rounded-full bg-rose-500/15 px-3 py-2 text-xs font-bold text-rose-400">
                            INACTIVO
                        </span>
                    @endif

                </td>

                {{-- FECHA DE REGISTRO --}}
                <td class="px-5 py-4 text-slate-400">
                    {{ $customer->created_at
                        ? \Carbon\Carbon::parse($customer->created_at)->format('d/m/Y')
                        : '—' }}
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="9" class="px-5 py-12 text-center">
                    <div class="mb-3 text-4xl">👥</div>

                    <h3 class="text-lg font-bold text-white">
                        No se encontraron clientes
                    </h3>

                    <p class="mt-2 text-sm text-slate-400">
                        Registra un cliente o modifica tu búsqueda.
                    </p>

                    <a href="{{ route('customers.create') }}"
                       class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">
                        + Registrar cliente
                    </a>
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

                </div>

                <!-- PAGINACIÓN -->
                @if ($customers->hasPages())

                    <div class="border-t border-slate-700 p-5">
                        {{ $customers->links() }}
                    </div>

                @endif

            </div>

        </section>

        <!-- PIE DE PÁGINA -->
        <footer class="mt-10 border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
            CLAN OF GAMERS · Administración de clientes
        </footer>

    </main>

</body>

</html>
