<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Solicitudes de membresía | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-white">

    <main class="min-h-screen bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950 p-4 md:p-8">

        <!-- ENCABEZADO -->
        <header class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold md:text-3xl">
                    📋 Solicitudes de membresía
                </h1>
                <p class="mt-2 text-sm text-slate-400">
                    Revisión y administración de solicitudes de clientes
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 text-center font-semibold text-cyan-400 hover:bg-slate-700">
                ← Dashboard
            </a>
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

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-rose-500/30 bg-rose-500/10 p-4 text-rose-400">
                <p class="mb-2 font-bold">No se pudo completar la operación:</p>
                <ul class="list-inside list-disc space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ESTADÍSTICAS -->
        <section class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Total de solicitudes</p>
                <h2 class="mt-3 text-4xl font-bold text-cyan-400">
                    {{ $total }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Pendientes</p>
                <h2 class="mt-3 text-4xl font-bold text-amber-400">
                    {{ $pending }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Aprobadas</p>
                <h2 class="mt-3 text-4xl font-bold text-emerald-400">
                    {{ $approved }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                <p class="text-sm text-slate-400">Rechazadas</p>
                <h2 class="mt-3 text-4xl font-bold text-rose-400">
                    {{ $rejected }}
                </h2>
            </div>

        </section>

        <!-- FILTROS -->
        <section class="mb-8 rounded-xl border border-slate-700 bg-slate-900 p-5">

            <form action="{{ route('membership-requests.index') }}" method="GET"
                class="grid grid-cols-1 gap-3 md:grid-cols-3">

                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Buscar cliente o código..."
                    class="rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none placeholder:text-slate-500 focus:border-cyan-400">

                <select name="status"
                    class="rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">

                    <option value="">Todos los estados</option>
                    <option value="pending" @selected($status === 'pending')>Pendientes</option>
                    <option value="approved" @selected($status === 'approved')>Aprobadas</option>
                    <option value="rejected" @selected($status === 'rejected')>Rechazadas</option>

                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-blue-600 px-5 py-3 font-bold hover:bg-blue-500">
                        🔍 Filtrar
                    </button>

                    <a href="{{ route('membership-requests.index') }}"
                        class="rounded-lg border border-slate-700 bg-slate-800 px-5 py-3 text-center font-semibold text-slate-300 hover:bg-slate-700">
                        Limpiar
                    </a>
                </div>

            </form>

        </section>

        <!-- LISTADO DE SOLICITUDES -->
        <section>

            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <h2 class="text-xl font-bold">
                    Registro de solicitudes
                </h2>

                <span class="text-sm text-slate-400">
                    Resultados: {{ $requests->total() }}
                </span>
            </div>

            <div class="space-y-5">

                @forelse ($requests as $item)
                    <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5 shadow-xl md:p-6">

                        <!-- CLIENTE Y ESTADO -->
                        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                            <div>
                                <h3 class="text-lg font-bold text-white">
                                    {{ $item->customer?->full_name ?? 'Cliente no disponible' }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    Código:
                                    {{ $item->customer?->customer_code ?? 'No disponible' }}
                                    · Solicitud #{{ $item->id }}
                                </p>
                            </div>

                            @if ($item->status === 'pending')
                                <span
                                    class="w-fit rounded-full bg-amber-500/15 px-4 py-2 text-xs font-bold text-amber-400">
                                    PENDIENTE
                                </span>
                            @elseif ($item->status === 'approved')
                                <span
                                    class="w-fit rounded-full bg-emerald-500/15 px-4 py-2 text-xs font-bold text-emerald-400">
                                    APROBADA
                                </span>
                            @else
                                <span
                                    class="w-fit rounded-full bg-rose-500/15 px-4 py-2 text-xs font-bold text-rose-400">
                                    RECHAZADA
                                </span>
                            @endif

                        </div>


                        <!-- ACCIONES EXCLUSIVAS DEL ADMINISTRADOR -->
                        @if ($item->status === 'pending' && auth()->user()?->role === 'admin')
                            <div class="mb-5 rounded-xl border border-cyan-500/20 bg-slate-950 p-5">

                                <h3 class="mb-2 font-bold text-cyan-400">
                                    🔐 Verificación administrativa del pago
                                </h3>

                                <p class="mb-5 text-sm text-slate-400">
                                    Comprueba que hayas recibido el importe antes de aprobar y activar la membresía.
                                </p>

                                <!-- APROBAR -->
                                <form action="{{ route('membership-requests.approve', $item->id) }}" method="POST"
                                    data-confirm-type="approve" data-confirm-title="¿Aprobar membresía?"
                                    data-confirm-message="Se registrará el pago y se activará la membresía del cliente. Verifica que hayas recibido el importe.">

                                    @csrf
                                    @method('PATCH')

                                    <label class="mb-2 block text-sm font-semibold text-slate-300">
                                        Seleccionar método de pago recibido
                                    </label>

                                    <select name="payment_method" required
                                        class="mb-4 w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400">

                                        <option value="">Selecciona el método de pago</option>
                                        <option value="cash">💵 Efectivo</option>
                                        <option value="yape">📱 Yape</option>
                                        <option value="plin">📲 Plin</option>
                                        <option value="canje">🎟️ Canje</option>

                                    </select>

                                    <button type="submit"
                                        class="w-full rounded-lg bg-emerald-600 px-5 py-3 font-bold text-white transition hover:bg-emerald-500">
                                        ✓ Verificar pago y activar membresía
                                    </button>

                                </form>

                                <!-- RECHAZAR -->
                                <div class="mt-5 border-t border-slate-800 pt-5">

                                    <form action="{{ route('membership-requests.reject', $item->id) }}" method="POST"
                                        data-confirm-type="reject" data-confirm-title="¿Rechazar solicitud?"
                                        data-confirm-message="La solicitud será rechazada. Asegúrate de que el motivo esté correctamente indicado.">

                                        @csrf
                                        @method('PATCH')

                                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                                            Motivo del rechazo
                                        </label>

                                        <textarea name="rejection_reason" rows="2" required maxlength="1000"
                                            placeholder="Escribe el motivo del rechazo..."
                                            class="mb-3 w-full rounded-lg border border-slate-700 bg-slate-900 p-3 text-white outline-none placeholder:text-slate-500 focus:border-rose-400"></textarea>

                                        <button type="submit"
                                            class="w-full rounded-lg bg-rose-600 px-5 py-3 font-bold text-white transition hover:bg-rose-500">
                                            ✕ Rechazar solicitud
                                        </button>

                                    </form>

                                </div>

                            </div>
                        @elseif ($item->status === 'pending')
                            <div
                                class="mb-5 rounded-lg border border-amber-500/20 bg-amber-500/10 p-4 text-sm text-amber-300">
                                Solicitud pendiente de verificación por el administrador.
                            </div>
                        @endif


                        <!-- INFORMACIÓN DE LA SOLICITUD -->
                        <div
                            class="grid grid-cols-1 gap-4 border-t border-slate-700 pt-5 sm:grid-cols-2 xl:grid-cols-4">

                            <div>
                                <p class="text-xs text-slate-400">Plan solicitado</p>
                                <p class="mt-1 font-semibold">
                                    {{ $item->plan?->name ?? 'Plan no disponible' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">Tipo de solicitud</p>
                                <p class="mt-1 font-semibold">
                                    {{ $item->request_type === 'renewal' ? 'Renovación' : 'Nueva membresía' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">Importe</p>
                                <p class="mt-1 font-bold text-cyan-400">
                                    S/ {{ number_format((float) $item->amount, 2) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">
                                    Método de pago solicitado
                                </p>
                                <p class="mt-1 font-semibold uppercase">
                                    {{ $item->payment_method ?: 'No especificado' }}
                                </p>
                            </div>

                        </div>

                        <!-- REFERENCIA Y FECHA -->
                        <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-700 pt-5 sm:grid-cols-2">

                            <div>
                                <p class="text-xs text-slate-400">Referencia de pago</p>
                                <p class="mt-1 text-sm text-slate-300">
                                    {{ $item->payment_reference ?: 'Sin referencia' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">Fecha de solicitud</p>
                                <p class="mt-1 text-sm text-slate-300">
                                    {{ $item->requested_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                                </p>
                            </div>

                        </div>

                        {{-- DATOS HISTÓRICOS DEL MÉTODO DE PAGO --}}
                        <div class="mt-5 rounded-xl border border-slate-700 bg-slate-950 p-5">

                            <h3 class="mb-4 font-bold text-cyan-400">
                                💳 Datos del pago declarado
                            </h3>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                <div>
                                    <p class="text-xs text-slate-500">Método</p>
                                    <p class="font-semibold text-white">
                                        {{ $item->payment_method_name ?? ($item->payment_method ?? 'No especificado') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">Titular</p>
                                    <p class="font-semibold text-white">
                                        {{ $item->payment_account_holder ?? 'No disponible' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">Número o cuenta utilizada</p>
                                    <p class="font-semibold text-white">
                                        {{ $item->payment_account_number ?? 'No disponible' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">Referencia de operación</p>
                                    <p class="font-semibold text-white">
                                        {{ $item->payment_reference ?: 'Sin referencia' }}
                                    </p>
                                </div>

                            </div>

                            @if ($item->payment_qr_snapshot)
                                <div class="mt-5 border-t border-slate-800 pt-4">

                                    <p class="mb-3 text-sm font-semibold text-slate-300">
                                        QR utilizado al realizar el pago
                                    </p>

                                    <a href="{{ route('membership-requests.payment-qr', $item->id) }}"
                                        target="_blank" rel="noopener noreferrer">

                                        <span class="text-sm font-semibold text-cyan-400">
                                            Ver QR histórico
                                        </span>

                                    </a>
                                </div>
                            @endif

                        </div>

                        {{-- COMPROBANTE PRIVADO --}}
                        <div class="mt-5 rounded-xl border border-slate-700 bg-slate-950 p-5">

                            <h3 class="mb-3 font-bold text-white">
                                📎 Comprobante de pago
                            </h3>

                            @if ($item->proof_image)
                                <a href="{{ route('membership-requests.proof', $item->id) }}" target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 rounded-lg bg-cyan-600 px-4 py-3 font-semibold text-white hover:bg-cyan-500">

                                    <span>Ver comprobante privado</span>

                                </a>
                            @else
                                <p class="text-sm text-amber-400">
                                    Esta solicitud no tiene comprobante adjunto.
                                </p>
                            @endif

                        </div>


                        <!-- OBSERVACIONES -->
                        @if ($item->notes)
                            <div class="mt-5 rounded-lg bg-slate-950 p-4">
                                <p class="text-xs font-semibold text-slate-400">
                                    Observaciones
                                </p>

                                <p class="mt-2 whitespace-pre-line text-sm text-slate-300">
                                    {{ $item->notes }}
                                </p>
                            </div>
                        @endif

                        <!-- INFORMACIÓN DE REVISIÓN -->
                        @if ($item->status !== 'pending')
                            <div class="mt-5 border-t border-slate-700 pt-4 text-sm text-slate-400">

                                <p>
                                    Revisada por:
                                    <span class="font-semibold text-slate-300">
                                        {{ $item->reviewer?->full_name ?? 'No disponible' }}
                                    </span>
                                </p>

                                <p class="mt-1">
                                    Fecha de revisión:
                                    {{ $item->reviewed_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                                </p>

                            </div>
                        @endif

                    </article>

                @empty

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-12 text-center">

                        <div class="mb-3 text-4xl">📋</div>

                        <h3 class="text-lg font-bold">
                            No hay solicitudes
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            Todavía no existen solicitudes que coincidan con los filtros seleccionados.
                        </p>

                    </div>
                @endforelse

            </div>

            <!-- PAGINACIÓN -->
            @if ($requests->hasPages())
                <div class="mt-8 rounded-xl border border-slate-700 bg-slate-900 p-5">
                    {{ $requests->links() }}
                </div>
            @endif

        </section>

        <!-- PIE DE PÁGINA -->
        <footer class="mt-10 border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
            CLAN OF GAMERS · Gestión de membresías
        </footer>


<!-- MODAL PERSONALIZADO -->
<div id="requestConfirmModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/80 p-4 backdrop-blur-sm">

    <div class="w-full max-w-md rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">

        <div id="confirmIcon"
            class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500/10 text-3xl text-emerald-400">
            ✓
        </div>

        <h2 id="confirmTitle" class="text-xl font-bold text-white">
            Confirmar acción
        </h2>

        <p id="confirmMessage" class="mt-3 text-sm leading-6 text-slate-400">
            ¿Deseas continuar?
        </p>

        <div class="mt-6 grid grid-cols-2 gap-3">

            <button type="button" id="cancelConfirm"
                class="rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 font-semibold text-slate-300 hover:bg-slate-700">
                Cancelar
            </button>

            <button type="button" id="acceptConfirm"
                class="rounded-lg bg-emerald-600 px-4 py-3 font-bold text-white hover:bg-emerald-500">
                Confirmar
            </button>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('requestConfirmModal');
    const title = document.getElementById('confirmTitle');
    const message = document.getElementById('confirmMessage');
    const icon = document.getElementById('confirmIcon');
    const accept = document.getElementById('acceptConfirm');
    const cancel = document.getElementById('cancelConfirm');

    let selectedForm = null;

    document.querySelectorAll('form[data-confirm-type]').forEach(form => {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            selectedForm = form;

            const isReject = form.dataset.confirmType === 'reject';

            title.textContent = form.dataset.confirmTitle;
            message.textContent = form.dataset.confirmMessage;

            icon.textContent = isReject ? '✕' : '✓';

            icon.className = isReject
                ? 'mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-rose-500/10 text-3xl text-rose-400'
                : 'mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500/10 text-3xl text-emerald-400';

            accept.className = isReject
                ? 'rounded-lg bg-rose-600 px-4 py-3 font-bold text-white hover:bg-rose-500'
                : 'rounded-lg bg-emerald-600 px-4 py-3 font-bold text-white hover:bg-emerald-500';

            accept.textContent = isReject
                ? 'Sí, rechazar'
                : 'Sí, aprobar';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

    });

    function closeModal() {
        selectedForm = null;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    cancel.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    accept.addEventListener('click', function () {

        if (!selectedForm) return;

        const form = selectedForm;
        selectedForm = null;

        accept.disabled = true;
        accept.textContent = 'Procesando...';

        HTMLFormElement.prototype.submit.call(form);
    });

});
</script>


    </main>

</body>

</html>
