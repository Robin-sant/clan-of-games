<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Máquinas | CLAN OF GAMERS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 p-5 md:p-8">

        <!-- ENCABEZADO -->
        <header class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-2xl font-bold md:text-3xl">
                    🖥️ Gestión de máquinas
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Administración de equipos de CLAN OF GAMERS
                </p>
            </div>

            <div class="flex flex-col items-start gap-3">

                <a href="{{ route('dashboard') }}"
                    class="rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 font-semibold text-cyan-400 transition hover:bg-slate-700">
                    ← Volver al dashboard
                </a>

                <a href="{{ route('machines.create') }}"
                    class="rounded-lg bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500">
                    + Crear nuevo equipo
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
        <section class="mb-9 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-cyan-500">
                <p class="text-sm text-slate-400">Total de máquinas</p>
                <h2 class="mt-4 text-4xl font-bold text-cyan-400">
                    {{ $total }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-emerald-500">
                <p class="text-sm text-slate-400">Disponibles</p>
                <h2 class="mt-4 text-4xl font-bold text-emerald-400">
                    {{ $available }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-amber-500">
                <p class="text-sm text-slate-400">Ocupadas</p>
                <h2 class="mt-4 text-4xl font-bold text-amber-400">
                    {{ $occupied }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition hover:border-rose-500">
                <p class="text-sm text-slate-400">En mantenimiento</p>
                <h2 class="mt-4 text-4xl font-bold text-rose-400">
                    {{ $maintenance }}
                </h2>
            </div>

        </section>

        <!-- LISTADO -->
        <section>

            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                <h2 class="text-xl font-bold">
                    Listado de máquinas
                </h2>

                <span class="text-sm text-slate-400">
                    Equipos registrados: {{ $total }}
                </span>

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                @forelse($machines as $machine)

                    <article class="rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-lg transition duration-300 hover:-translate-y-1 hover:border-cyan-500 hover:shadow-blue-950/50">

                        <!-- NOMBRE Y ESTADO -->
                        <div class="mb-5 flex flex-col gap-4">

                            <div class="flex items-center justify-between gap-3">

                                <h3 class="text-xl font-bold text-white">
                                    🎮 {{ $machine->name }}
                                </h3>

                                @switch($machine->status)

                                    @case('available')
                                        <span class="rounded-full bg-emerald-500/15 px-3 py-2 text-xs font-bold text-emerald-400">
                                            DISPONIBLE
                                        </span>
                                        @break

                                    @case('occupied')
                                        <span class="rounded-full bg-amber-500/15 px-3 py-2 text-xs font-bold text-amber-400">
                                            OCUPADA
                                        </span>
                                        @break

                                    @case('maintenance')
                                        <span class="rounded-full bg-rose-500/15 px-3 py-2 text-xs font-bold text-rose-400">
                                            MANTENIMIENTO
                                        </span>
                                        @break

                                @endswitch

                            </div>

                            <!-- EDITAR -->
                            @if ($machine->status !== 'occupied')

                                <a href="{{ route('machines.edit', $machine) }}"
                                    class="inline-flex w-fit items-center gap-2 rounded-lg border border-blue-500/30 bg-blue-600/10 px-4 py-2 text-sm font-semibold text-cyan-400 transition hover:bg-blue-600 hover:text-white">
                                    ✏️ Editar máquina
                                </a>

                            @else

                                <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-700 bg-slate-800 px-4 py-2 text-xs font-medium text-slate-500">
                                    🔒 Máquina en uso
                                </span>

                            @endif

                            <!-- ENVIAR A MANTENIMIENTO -->
                            @if ($machine->status === 'available')

                                <form action="{{ route('machines.maintenance', $machine) }}"
                                    method="POST"
                                    data-confirm="¿Estás seguro de que deseas enviar esta máquina a mantenimiento?">

                                    @csrf

                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-2 text-sm font-semibold text-rose-400 transition hover:bg-rose-600 hover:text-white">
                                        🔧 Enviar a mantenimiento
                                    </button>

                                </form>

                            @elseif ($machine->status === 'maintenance')

                                <form action="{{ route('machines.available', $machine) }}"
                                    method="POST"
                                    data-confirm="¿Confirmas que esta máquina ya fue reparada y está lista para utilizarse?">

                                    @csrf

                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-2 text-sm font-semibold text-emerald-400 transition hover:bg-emerald-600 hover:text-white">
                                        ✓ Marcar como disponible
                                    </button>

                                </form>

                            @endif

                        </div>

                        <!-- INFORMACIÓN -->
                        <div class="space-y-3 text-sm">

                            <p class="text-slate-400">
                                Tipo:

                                <span class="font-semibold text-slate-200">
                                    {{ $machine->machine_type }}
                                </span>
                            </p>

                            <p class="text-slate-400">
                                Tarifa:

                                <span class="font-bold text-cyan-400">
                                    S/ {{ number_format($machine->hourly_rate, 2) }}
                                </span>

                                <span class="text-slate-500">
                                    por hora
                                </span>
                            </p>

                            @if ($machine->notes)

                                <div class="rounded-lg border border-slate-700 bg-slate-800 p-3">

                                    <p class="text-xs font-semibold text-slate-400">
                                        NOTAS
                                    </p>

                                    <p class="mt-1 text-slate-200">
                                        {{ $machine->notes }}
                                    </p>

                                </div>

                            @endif

                        </div>

                    </article>

                @empty

                    <div class="col-span-full rounded-xl border border-slate-700 bg-slate-900 p-10 text-center">

                        <div class="mb-3 text-4xl">
                            🎮
                        </div>

                        <h3 class="text-lg font-bold text-white">
                            No hay máquinas registradas
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            Todavía no hay equipos disponibles en el sistema.
                        </p>

                        <a href="{{ route('machines.create') }}"
                            class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">
                            + Registrar primera máquina
                        </a>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- PIE DE PÁGINA -->
        <footer class="mt-10 border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
            CLAN OF GAMERS · Administración de equipos
        </footer>

    </main>

    <!-- VENTANA DE CONFIRMACIÓN PERSONALIZADA -->
    <dialog id="confirmationModal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-700 bg-slate-900 p-0 text-white shadow-2xl backdrop:bg-slate-950/80">

        <div class="p-6 sm:p-8">

            <div class="mb-5 flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-600/20 text-3xl">
                    🎮
                </div>

                <div>
                    <h2 class="text-xl font-bold text-white">
                        CLAN OF GAMERS
                    </h2>

                    <p class="text-sm text-cyan-400">
                        Confirmación de acción
                    </p>
                </div>

            </div>

            <div class="mb-7">

                <h3 class="mb-2 text-lg font-bold text-white">
                    ¿Estás seguro?
                </h3>

                <p id="confirmationMessage" class="text-sm leading-relaxed text-slate-400">
                    Confirma si deseas continuar con esta operación.
                </p>

            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">

                <button type="button"
                    id="cancelConfirmation"
                    class="flex-1 rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 font-semibold text-slate-300 transition hover:bg-slate-700">
                    Cancelar
                </button>

                <button type="button"
                    id="acceptConfirmation"
                    class="flex-1 rounded-lg bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500">
                    ✓ Confirmar
                </button>

            </div>

        </div>

    </dialog>

    <!-- JAVASCRIPT DE CONFIRMACIÓN -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modal = document.getElementById('confirmationModal');
            const message = document.getElementById('confirmationMessage');
            const cancelButton = document.getElementById('cancelConfirmation');
            const acceptButton = document.getElementById('acceptConfirmation');

            let pendingForm = null;

            // Interceptar formularios que necesitan confirmación
            document.querySelectorAll('form[data-confirm]').forEach(form => {

                form.addEventListener('submit', function (event) {

                    if (form.dataset.confirmed === 'true') {
                        delete form.dataset.confirmed;
                        return;
                    }

                    event.preventDefault();

                    pendingForm = form;

                    message.textContent = form.dataset.confirm;

                    modal.showModal();

                });

            });

            // Cancelar operación
            cancelButton.addEventListener('click', function () {

                pendingForm = null;
                modal.close();

            });

            // Confirmar operación
            acceptButton.addEventListener('click', function () {

                if (pendingForm) {

                    const form = pendingForm;

                    pendingForm = null;

                    modal.close();

                    form.dataset.confirmed = 'true';

                    form.requestSubmit();

                }

            });

            // Cerrar al pulsar fuera de la ventana
            modal.addEventListener('click', function (event) {

                if (event.target === modal) {
                    pendingForm = null;
                    modal.close();
                }

            });

        });
    </script>

</body>

</html>
