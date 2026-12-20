<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar cliente | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 p-4 md:p-8">

        <div class="mx-auto max-w-3xl">

            <!-- ENCABEZADO -->
            <header class="mb-8">
                <a href="{{ route('customers.index') }}"
                    class="text-sm font-semibold text-cyan-400 hover:text-cyan-300">
                    ← Volver a clientes
                </a>

                <h1 class="mt-5 text-2xl font-bold md:text-3xl">
                    👥 Registrar nuevo cliente
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Completa los datos para registrar un cliente en CLAN OF GAMERS.
                </p>
            </header>

            <!-- FORMULARIO -->
            <section class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-xl md:p-8">

                <form action="{{ route('customers.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- NOMBRE -->
                    <div>
                        <label for="full_name" class="mb-2 block text-sm font-semibold text-slate-300">
                            Nombre completo *
                        </label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="{{ old('full_name') }}"
                            maxlength="120"
                            required
                            placeholder="Ingrese nombres y apellidos"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

                        @error('full_name')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TELÉFONO Y CORREO -->
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-300">
                                Teléfono
                            </label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                maxlength="20"
                                placeholder="Número de teléfono"
                                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

                            @error('phone')
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-300">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="120"
                                placeholder="correo@ejemplo.com"
                                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

                            @error('email')
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- FECHA DE NACIMIENTO -->
                    <div>
                        <label for="birth_date" class="mb-2 block text-sm font-semibold text-slate-300">
                            Fecha de nacimiento
                        </label>

                        <input
                            type="date"
                            id="birth_date"
                            name="birth_date"
                            value="{{ old('birth_date') }}"
                            max="{{ date('Y-m-d') }}"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                        @error('birth_date')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- OBSERVACIONES -->
                    <div>
                        <label for="notes" class="mb-2 block text-sm font-semibold text-slate-300">
                            Observaciones
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            placeholder="Información adicional del cliente..."
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="text-xs text-slate-500">
                        * Los campos marcados son obligatorios. El código del cliente se genera automáticamente.
                    </p>

                    <!-- BOTONES -->
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-700 pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('customers.index') }}"
                            class="rounded-lg border border-slate-700 bg-slate-800 px-6 py-3 text-center font-semibold text-slate-300 transition hover:bg-slate-700">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-6 py-3 font-bold text-white transition hover:bg-blue-500">
                            ✓ Guardar cliente
                        </button>

                    </div>

                </form>

            </section>

            <footer class="mt-8 text-center text-xs text-slate-500">
                CLAN OF GAMERS · Gestión de clientes
            </footer>

        </div>

    </main>

</body>
</html>
