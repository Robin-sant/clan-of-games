<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo plan | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 p-4 md:p-8">

        <div class="mx-auto max-w-3xl">

            <header class="mb-8">
                <a href="{{ route('membership-plans.index') }}"
                    class="text-sm font-semibold text-cyan-400 hover:text-cyan-300">
                    ← Volver a planes
                </a>

                <h1 class="mt-5 text-2xl font-bold md:text-3xl">
                    🎮 Crear nuevo plan
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Configura los precios, duración y beneficios de la membresía.
                </p>
            </header>

            <section class="rounded-xl border border-slate-700 bg-slate-900 p-5 shadow-xl md:p-8">

                <form action="{{ route('membership-plans.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- NOMBRE -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-300">
                            Nombre del plan *
                        </label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name') }}" maxlength="100" required
                            placeholder="Ejemplo: Gamer Platinum"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

                        @error('name')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- DESCRIPCIÓN -->
                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-300">
                            Descripción
                        </label>

                        <textarea id="description" name="description" rows="3" maxlength="255"
                            placeholder="Describe los beneficios del plan..."
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PRECIO Y DURACIÓN -->
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label for="price" class="mb-2 block text-sm font-semibold text-slate-300">
                                Precio (S/) *
                            </label>

                            <input type="number" id="price" name="price"
                                value="{{ old('price') }}" min="0" step="0.01" required
                                placeholder="19.90"
                                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                            @error('price')
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="duration_days" class="mb-2 block text-sm font-semibold text-slate-300">
                                Duración (días) *
                            </label>

                            <input type="number" id="duration_days" name="duration_days"
                                value="{{ old('duration_days', 30) }}" min="1" required
                                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                            @error('duration_days')
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- DESCUENTO Y MINUTOS -->
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label for="discount_percent" class="mb-2 block text-sm font-semibold text-slate-300">
                                Descuento (%) *
                            </label>

                            <input type="number" id="discount_percent" name="discount_percent"
                                value="{{ old('discount_percent', 0) }}" min="0" max="100" step="0.01" required
                                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                            @error('discount_percent')
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bonus_minutes" class="mb-2 block text-sm font-semibold text-slate-300">
                                Minutos adicionales *
                            </label>

                            <input type="number" id="bonus_minutes" name="bonus_minutes"
                                value="{{ old('bonus_minutes', 0) }}" min="0" required
                                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                            @error('bonus_minutes')
                                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="rounded-lg border border-cyan-500/20 bg-cyan-500/5 p-4 text-sm text-slate-300">
                        <p class="font-semibold text-cyan-400">Información del plan</p>
                        <p class="mt-1">
                            El nuevo plan se registrará como activo y podrá ofrecerse a los clientes.
                        </p>
                    </div>

                    <!-- BOTONES -->
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-700 pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('membership-plans.index') }}"
                            class="rounded-lg border border-slate-700 bg-slate-800 px-6 py-3 text-center font-semibold text-slate-300 hover:bg-slate-700">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-6 py-3 font-bold text-white hover:bg-blue-500">
                            ✓ Guardar plan
                        </button>

                    </div>

                </form>

            </section>

        </div>

    </main>

</body>
</html>
