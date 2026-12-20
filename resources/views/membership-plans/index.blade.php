<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planes y membresías | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 p-4 md:p-8">

        <!-- ENCABEZADO -->
        <header class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-2xl font-bold md:text-3xl">
                    🎮 Planes y membresías
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Administración de planes de CLAN OF GAMERS
                </p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}"
                    class="rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 text-center font-semibold text-cyan-400 hover:bg-slate-700">
                    ← Dashboard
                </a>

                <a href="{{ route('membership-plans.create') }}"
                    class="rounded-lg bg-blue-600 px-5 py-3 text-center font-bold text-white transition hover:bg-blue-500">
                    + Crear nuevo plan
                </a>
            </div>
        </header>

        <!-- MENSAJES -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-rose-500/30 bg-rose-500/10 p-4 text-rose-400">
                {{ session('error') }}
            </div>
        @endif

        <!-- ESTADÍSTICAS -->
        <section class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Total de planes</p>
                <h2 class="mt-3 text-4xl font-bold text-cyan-400">
                    {{ $total }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Planes activos</p>
                <h2 class="mt-3 text-4xl font-bold text-emerald-400">
                    {{ $active }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Planes inactivos</p>
                <h2 class="mt-3 text-4xl font-bold text-rose-400">
                    {{ $inactive }}
                </h2>
            </div>

        </section>

        <!-- BUSCADOR -->
        <section class="mb-8 rounded-xl border border-slate-700 bg-slate-900 p-5">

            <form action="{{ route('membership-plans.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">

                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar plan por nombre..."
                    class="flex-1 rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

                <button type="submit" class="rounded-lg bg-blue-600 px-6 py-3 font-bold hover:bg-blue-500">
                    🔍 Buscar
                </button>

                <a href="{{ route('membership-plans.index') }}"
                    class="rounded-lg border border-slate-700 bg-slate-800 px-6 py-3 text-center font-semibold text-slate-300 hover:bg-slate-700">
                    Limpiar
                </a>

            </form>

        </section>

        <!-- TARJETAS DE PLANES -->
        <section>

            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">

                <h2 class="text-xl font-bold">
                    Planes disponibles
                </h2>

                <span class="text-sm text-slate-400">
                    Resultados: {{ $plans->total() }}
                </span>

            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">

                @forelse ($plans as $plan)
                    <article
                        class="relative flex flex-col rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-xl transition hover:border-cyan-500/50">

                        <!-- ESTADO -->
                        <div class="mb-5 flex items-center justify-between">

                            <span
                                class="rounded-full bg-cyan-500/10 px-3 py-2 text-xs font-bold uppercase text-cyan-400">
                                {{ $plan->name }}
                            </span>

                            @if ($plan->active)
                                <span
                                    class="rounded-full bg-emerald-500/15 px-3 py-2 text-xs font-bold text-emerald-400">
                                    ACTIVO
                                </span>
                            @else
                                <span class="rounded-full bg-rose-500/15 px-3 py-2 text-xs font-bold text-rose-400">
                                    INACTIVO
                                </span>
                            @endif

                        </div>

                        <!-- PRECIO -->
                        <div class="mb-5">
                            <p class="text-sm text-slate-400">Precio de membresía</p>

                            <h3 class="mt-2 text-4xl font-bold text-white">
                                S/ {{ number_format((float) $plan->price, 2) }}
                            </h3>
                        </div>

                        <!-- DESCRIPCIÓN -->
                        <p class="mb-5 min-h-12 text-sm text-slate-400">
                            {{ $plan->description ?: 'Membresía de CLAN OF GAMERS.' }}
                        </p>

                        <div class="mb-6 space-y-4 border-t border-slate-700 pt-5">

                            <div class="flex justify-between">
                                <span class="text-sm text-slate-400">Duración</span>
                                <span class="font-semibold">{{ $plan->duration_days }} días</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-sm text-slate-400">Descuento</span>
                                <span class="font-semibold text-cyan-400">
                                    {{ number_format((float) $plan->discount_percent, 2) }}%
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-sm text-slate-400">Minutos adicionales</span>
                                <span class="font-semibold text-emerald-400">
                                    {{ $plan->bonus_minutes }} min
                                </span>
                            </div>

                        </div>

                        <div class="mt-auto space-y-3">

                            <div
                                class="rounded-lg border border-slate-700 bg-slate-950 p-3 text-center text-xs text-slate-400">
                                Plan ID: {{ $plan->id }}
                            </div>

                            <a href="{{ route('membership-plans.edit', $plan->id) }}"
                                class="block w-full rounded-lg border border-blue-500/30 bg-blue-500/10 px-4 py-3 text-center font-semibold text-blue-400 transition hover:bg-blue-500/20">
                                ✏️ Editar plan
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full rounded-xl border border-slate-700 bg-slate-900 p-12 text-center">

                        <div class="mb-3 text-4xl">🎮</div>

                        <h3 class="text-lg font-bold">
                            No se encontraron planes
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            No hay planes que coincidan con tu búsqueda.
                        </p>

                    </div>
                @endforelse

            </div>

            <!-- PAGINACIÓN -->
            @if ($plans->hasPages())
                <div class="mt-8 rounded-xl border border-slate-700 bg-slate-900 p-5">
                    {{ $plans->links() }}
                </div>
            @endif

        </section>

        <footer class="mt-10 border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
            CLAN OF GAMERS · Administración de planes y membresías
        </footer>

    </main>

</body>

</html>
