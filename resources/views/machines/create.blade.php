<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar máquina | CLAN OF GAMERS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 px-4 py-8 md:px-6">

        <div class="mx-auto max-w-2xl">

            <!-- ENCABEZADO -->
            <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-white md:text-3xl">
                        🎮 Registrar máquina
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Agregar un nuevo equipo al sistema.
                    </p>
                </div>

                <a href="{{ route('machines.index') }}"
                   class="w-fit rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 font-semibold text-cyan-400 transition hover:bg-slate-700">
                    ← Volver
                </a>

            </header>

            <!-- FORMULARIO -->
            <section class="rounded-2xl border border-slate-700 bg-slate-900 p-5 shadow-2xl shadow-blue-950/40 md:p-8">

                <div class="mb-7 border-b border-slate-700 pb-5">
                    <h2 class="text-lg font-bold text-cyan-400">
                        Información del equipo
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Completa los datos para registrar una nueva máquina.
                    </p>
                </div>

                <form action="{{ route('machines.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- NOMBRE -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">
                            Nombre de la máquina
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Ejemplo: PC-08"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TIPO -->
                    <div>
                        <label for="machine_type" class="mb-2 block text-sm font-semibold text-slate-200">
                            Tipo de máquina
                        </label>

                        <select
                            id="machine_type"
                            name="machine_type"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"
                        >
                            <option value="">Seleccionar tipo</option>

                            @foreach(['PS5', 'PlayStation', 'Xbox', 'Nintendo', 'Otro'] as $type)
                                <option value="{{ $type }}" @selected(old('machine_type') == $type)>
                                    {{ $type }}
                                </option>
                            @endforeach

                        </select>

                        @error('machine_type')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TARIFA -->
                    <div>
                        <label for="hourly_rate" class="mb-2 block text-sm font-semibold text-slate-200">
                            Tarifa por hora (S/)
                        </label>

                        <input
                            type="number"
                            id="hourly_rate"
                            name="hourly_rate"
                            value="{{ old('hourly_rate', '5.00') }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"
                        >

                        @error('hourly_rate')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ESTADO -->
                    <div>
                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-200">
                            Estado inicial
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"
                        >
                            <option value="available" @selected(old('status', 'available') == 'available')>
                                Disponible
                            </option>

                            <option value="maintenance" @selected(old('status') == 'maintenance')>
                                Mantenimiento
                            </option>
                        </select>
                    </div>

                    <!-- OBSERVACIONES -->
                    <div>
                        <label for="notes" class="mb-2 block text-sm font-semibold text-slate-200">
                            Observaciones
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            placeholder="Detalles adicionales del equipo..."
                            class="w-full resize-y rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- BOTONES -->
                    <div class="flex flex-col gap-3 border-t border-slate-700 pt-6 sm:flex-row">

                        <button
                            type="submit"
                            class="flex-1 rounded-lg bg-blue-600 px-6 py-3 font-bold text-white transition hover:bg-blue-500 focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-slate-900"
                        >
                            ✓ Guardar máquina
                        </button>

                        <a
                            href="{{ route('machines.index') }}"
                            class="flex-1 rounded-lg border border-slate-600 bg-slate-800 px-6 py-3 text-center font-bold text-slate-200 transition hover:bg-slate-700"
                        >
                            Cancelar
                        </a>

                    </div>

                </form>

            </section>

            <!-- PIE DE PÁGINA -->
            <p class="mt-5 text-center text-xs text-slate-500">
                CLAN OF GAMERS · Administración de equipos
            </p>

        </div>

    </main>

</body>
</html>
