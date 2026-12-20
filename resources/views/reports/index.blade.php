<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | CLAN OF GAMERS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <div class="min-h-screen md:flex">

        <!-- MENÚ LATERAL -->
        <aside
            class="w-full border-b border-slate-700 bg-slate-900 p-5 md:fixed md:inset-y-0 md:left-0 md:w-64 md:border-r">

            <h2 class="mb-8 text-xl font-bold text-cyan-400">
                🎮 CLAN OF GAMERS
            </h2>

            <nav class="grid grid-cols-2 gap-2 md:grid-cols-1">

                <a href="{{ route('dashboard') }}" class="rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    🏠 Dashboard
                </a>

                <a href="{{ route('machines.index') }}" class="rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    🖥️ Máquinas
                </a>

                <a href="{{ route('sessions.index') }}" class="rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    ⏱️ Sesiones
                </a>

                <a href="{{ route('cash-closing.index') }}"
                    class="rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    💰 Caja
                </a>

                <a href="{{ route('reports.index') }}"
                    class="rounded-lg bg-blue-950 px-4 py-3 font-semibold text-cyan-400">
                    📊 Reportes
                </a>

            </nav>
        </aside>

        <!-- CONTENIDO -->
        <main class="min-w-0 flex-1 p-5 md:ml-64 md:p-8">

            <!-- ENCABEZADO -->
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">

                <div>
                    <h1 class="text-3xl font-bold">
                        Reportes y estadísticas
                    </h1>

                    <p class="mt-2 text-slate-400">
                        Análisis del rendimiento de CLAN OF GAMERS
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-lg border border-cyan-800 bg-cyan-950 px-4 py-2 text-cyan-400">
                        📊 Panel de análisis
                    </span>

                    <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'excel'])) }}"
                        class="rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white transition hover:bg-emerald-600">
                        📗 Exportar Excel
                    </a>

                    <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'pdf'])) }}"
                        class="rounded-lg bg-rose-700 px-4 py-2 font-semibold text-white transition hover:bg-rose-600">
                        📄 Exportar PDF
                    </a>
                </div>

            </header>


            <!-- FILTROS -->
            <section class="mb-8 rounded-xl border border-slate-700 bg-slate-900 p-6">

                <h2 class="mb-5 text-lg font-semibold">
                    🔎 Consultar estadísticas
                </h2>

                <form method="GET" action="{{ route('reports.index') }}"
                    class="grid grid-cols-1 gap-4 md:grid-cols-4">

                    <div>
                        <label class="mb-2 block text-sm text-slate-400">
                            Período
                        </label>

                        <select name="period"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 p-3 text-white">

                            <option value="day" @selected(request('period', 'day') === 'day')>
                                Diario
                            </option>

                            <option value="week" @selected(request('period') === 'week')>
                                Semanal
                            </option>

                            <option value="month" @selected(request('period') === 'month')>
                                Mensual
                            </option>

                            <option value="custom" @selected(request('period') === 'custom')>
                                Personalizado
                            </option>

                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-slate-400">
                            Fecha inicial
                        </label>

                        <input type="date" name="start_date" value="{{ request('start_date', $startDateValue) }}"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 p-3 text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-slate-400">
                            Fecha final
                        </label>

                        <input type="date" name="end_date" value="{{ request('end_date', $endDateValue) }}"
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 p-3 text-white">
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full rounded-lg bg-cyan-600 p-3 font-semibold text-white hover:bg-cyan-500">
                            Consultar
                        </button>
                    </div>

                </form>

            </section>


            <!-- VARIABLES PARA LAS GRÁFICAS -->
            @php
                $maxIncome = max(1, (float) $incomeTrend->max('total'));
                $totalMachineHours = (float) $machineRanking->sum('used_hours');
                $maxMachineHours = max(0.01, (float) $machineRanking->max('used_hours'));
                $maxMachineSessions = max(1, (int) $machineRanking->max('total_sessions'));
            @endphp


            <!-- ESTADÍSTICAS FINANCIERAS -->
            <section class="mb-9">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                    <h2 class="text-xl font-semibold">
                        💰 Estadísticas financieras
                    </h2>

                    <span class="text-sm text-slate-400">
                        {{ $startDateValue }} — {{ $endDateValue }}
                    </span>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Ingresos totales</p>
                        <p class="mt-4 text-3xl font-bold text-emerald-400">
                            S/ {{ number_format($totalIncome, 2) }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Efectivo</p>
                        <p class="mt-4 text-3xl font-bold text-cyan-400">
                            S/ {{ number_format($cashIncome, 2) }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Yape</p>
                        <p class="mt-4 text-3xl font-bold text-purple-400">
                            S/ {{ number_format($yapeIncome, 2) }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Plin</p>
                        <p class="mt-4 text-3xl font-bold text-amber-400">
                            S/ {{ number_format($plinIncome, 2) }}
                        </p>
                    </div>

                    @if ($isAdmin)
                        <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                            <p class="text-sm text-slate-400">Gastos del negocio</p>
                            <p class="mt-4 text-3xl font-bold text-rose-400">
                                S/ {{ number_format($totalExpenses, 2) }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                            <p class="text-sm text-slate-400">Balance neto</p>
                            <p
                                class="mt-4 text-3xl font-bold {{ $netTotal >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                S/ {{ number_format($netTotal, 2) }}
                            </p>
                        </div>
                    @endif

                </div>

            </section>

            @if ($isAdmin)
                <!-- DESGLOSE DE GASTOS -->
                <section class="mb-9 grid grid-cols-1 gap-5 xl:grid-cols-2">
                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <h2 class="mb-5 text-xl font-semibold">🧾 Gastos por categoría</h2>

                        @if ($expensesByCategory->isNotEmpty())
                            <div class="space-y-4">
                                @foreach ($expensesByCategory as $expense)
                                    <div class="flex items-center justify-between gap-4 border-b border-slate-800 pb-3">
                                        <span class="text-slate-300">{{ $expense->category }}</span>
                                        <span class="font-semibold text-rose-400">
                                            S/ {{ number_format($expense->total, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="py-6 text-center text-slate-400">
                                No hay gastos registrados por categoría en este período.
                            </p>
                        @endif
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <h2 class="mb-5 text-xl font-semibold">💳 Gastos por método de pago</h2>

                        @if ($expensesByMethod->isNotEmpty())
                            <div class="space-y-4">
                                @foreach ($expensesByMethod as $expense)
                                    <div class="flex items-center justify-between gap-4 border-b border-slate-800 pb-3">
                                        <span class="text-slate-300">
                                            @switch($expense->payment_method)
                                                @case('cash') Efectivo @break
                                                @case('yape') Yape @break
                                                @case('plin') Plin @break
                                                @default {{ ucfirst($expense->payment_method) }}
                                            @endswitch
                                        </span>
                                        <span class="font-semibold text-rose-400">
                                            S/ {{ number_format($expense->total, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="py-6 text-center text-slate-400">
                                No hay gastos registrados por método de pago en este período.
                            </p>
                        @endif
                    </div>
                </section>
            @endif

            <!-- COMPARACIÓN DE INGRESOS -->
            <section class="mb-9 rounded-xl border border-slate-700 bg-slate-900 p-6">

                <h2 class="mb-5 text-xl font-semibold">
                    📊 Comparación de ingresos
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                    <div class="rounded-lg bg-slate-800 p-5">
                        <p class="text-sm text-slate-400">Período actual</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-400">
                            S/ {{ number_format($totalIncome, 2) }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-slate-800 p-5">
                        <p class="text-sm text-slate-400">Período anterior</p>
                        <p class="mt-2 text-2xl font-bold text-cyan-400">
                            S/ {{ number_format($previousTotalIncome, 2) }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-slate-800 p-5">
                        <p class="text-sm text-slate-400">Variación</p>

                        <p
                            class="mt-2 text-2xl font-bold
                            {{ $incomeDifference >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $incomeDifference >= 0 ? '+' : '-' }}S/
                            {{ number_format(abs($incomeDifference), 2) }}
                        </p>

                        <p class="mt-2 text-sm {{ $incomeDifference >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            @if ($incomePercentage !== null)
                                {{ $incomePercentage > 0 ? '+' : '' }}{{ number_format($incomePercentage, 2) }}%
                            @else
                                Sin período anterior con ingresos
                            @endif
                        </p>
                    </div>

                </div>

                @php
                    $comparisonMax = max(1, (float) $totalIncome, (float) $previousTotalIncome);

                    $currentWidth = ($totalIncome / $comparisonMax) * 100;
                    $previousWidth = ($previousTotalIncome / $comparisonMax) * 100;
                @endphp

                <div class="mt-7 border-t border-slate-700 pt-6">

                    <h3 class="mb-5 font-semibold text-slate-200">
                        📊 Comparación visual de períodos
                    </h3>

                    <div class="mb-6">
                        <div class="mb-2 flex justify-between gap-3 text-sm">
                            <span class="text-slate-300">Período actual</span>
                            <span class="font-bold text-emerald-400">
                                S/ {{ number_format($totalIncome, 2) }}
                            </span>
                        </div>

                        <div class="h-5 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $currentWidth }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between gap-3 text-sm">
                            <span class="text-slate-300">Período anterior</span>
                            <span class="font-bold text-cyan-400">
                                S/ {{ number_format($previousTotalIncome, 2) }}
                            </span>
                        </div>

                        <div class="h-5 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full rounded-full bg-cyan-500" style="width: {{ $previousWidth }}%">
                            </div>
                        </div>
                    </div>

                </div>


            </section>

            <!-- GRÁFICA DE INGRESOS -->
            <section class="mb-9 rounded-xl border border-slate-700 bg-slate-900 p-6">

                <div class="mb-6">
                    <h2 class="text-xl font-semibold">
                        📈 Evolución de ingresos
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        @if ($period === 'day')
                            Ingresos registrados por hora durante el día consultado.
                        @else
                            Ingresos registrados por día durante el período consultado.
                        @endif
                    </p>
                </div>

                @if ($incomeTrend->isNotEmpty())

                    <div class="space-y-5">

                        @foreach ($incomeTrend as $item)
                            @php
                                $barWidth = ($item['total'] / $maxIncome) * 100;
                            @endphp

                            <div>

                                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-sm text-slate-300">
                                        {{ $item['label'] ?? \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}
                                    </span>

                                    <span class="font-semibold text-emerald-400">
                                        S/ {{ number_format($item['total'], 2) }}
                                    </span>

                                </div>

                                <div class="h-4 overflow-hidden rounded-full bg-slate-800">

                                    <div class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                                        style="width: {{ $barWidth }}%">
                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>
                @else
                    <p class="py-8 text-center text-slate-400">
                        No hay ingresos registrados en este período.
                    </p>

                @endif

                <div class="mt-6 flex flex-wrap gap-5 border-t border-slate-800 pt-5 text-sm">

                    <span class="text-cyan-400">
                        ● Efectivo: S/ {{ number_format($cashIncome, 2) }}
                    </span>

                    <span class="text-purple-400">
                        ● Yape: S/ {{ number_format($yapeIncome, 2) }}
                    </span>

                    <span class="text-amber-400">
                        ● Plin: S/ {{ number_format($plinIncome, 2) }}
                    </span>

                </div>

            </section>


            <!-- RENDIMIENTO DE MÁQUINAS -->
            <section class="mb-9">

                <h2 class="mb-5 text-xl font-semibold">
                    🖥️ Rendimiento de máquinas
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Máquina más utilizada</p>

                        <p class="mt-4 text-xl font-bold text-cyan-400">
                            {{ $mostUsedMachine->name ?? 'Sin actividad' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Horas de utilización</p>

                        <p class="mt-4 text-3xl font-bold text-emerald-400">
                            {{ number_format($totalUsedHours, 2) }} h
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Sesiones finalizadas</p>

                        <p class="mt-4 text-3xl font-bold text-amber-400">
                            {{ number_format($totalSessions) }}
                        </p>
                    </div>


                    <div class="rounded-xl border border-slate-700 bg-slate-900 p-6">
                        <p class="text-sm text-slate-400">Máquina menos utilizada</p>

                        <p class="mt-4 text-xl font-bold text-amber-400">
                            {{ $leastUsedMachine->name ?? 'Sin actividad' }}
                        </p>

                        <p class="mt-2 text-sm text-slate-400">
                            @if ($leastUsedMachine)
                                {{ number_format($leastUsedMachine->used_hours, 2) }} horas utilizadas
                            @else
                                No hay sesiones registradas
                            @endif
                        </p>
                    </div>


                </div>

            </section>


            <!-- GRÁFICA DE UTILIZACIÓN DE MÁQUINAS -->
            <section class="mb-9 rounded-xl border border-slate-700 bg-slate-900 p-6">

                <div class="mb-6">
                    <h2 class="text-xl font-semibold">
                        🎮 Comparación de utilización de máquinas
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Horas registradas y participación de cada máquina en el total.
                    </p>
                </div>

                @if ($machineRanking->isNotEmpty())

                    <div class="space-y-6">

                        @foreach ($machineRanking as $index => $machine)
                            @php
                                $share = $totalMachineHours > 0 ? ($machine->used_hours / $totalMachineHours) * 100 : 0;

                                $barWidth = ($machine->used_hours / $maxMachineHours) * 100;
                                $sessionBarWidth = ($machine->total_sessions / $maxMachineSessions) * 100;
                            @endphp

                            <div>

                                <div class="mb-2 flex flex-wrap items-center justify-between gap-3">

                                    <div>
                                        <span class="mr-2 font-bold text-cyan-400">
                                            #{{ $index + 1 }}
                                        </span>

                                        <span class="font-semibold">
                                            {{ $machine->name }}
                                        </span>

                                        <span class="ml-2 text-xs text-slate-500">
                                            {{ $machine->machine_type }}
                                        </span>
                                    </div>

                                    <div class="text-right">

                                        <span class="font-semibold text-emerald-400">
                                            {{ number_format($machine->used_hours, 2) }} h
                                        </span>

                                        <span class="ml-2 text-sm text-slate-400">
                                            {{ number_format($share, 1) }}%
                                        </span>

                                    </div>

                                </div>

                                <div class="h-4 overflow-hidden rounded-full bg-slate-800">

                                    <div class="h-full rounded-full bg-cyan-500 transition-all duration-500"
                                        style="width: {{ $barWidth }}%">
                                    </div>

                                </div>


                                <div class="mt-3">
                                    <div class="mb-2 flex justify-between text-xs">
                                        <span class="text-slate-400">Cantidad de sesiones</span>
                                        <span class="font-semibold text-amber-400">
                                            {{ number_format($machine->total_sessions) }} sesiones
                                        </span>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-slate-800">
                                        <div class="h-full rounded-full bg-amber-500 transition-all duration-500"
                                            style="width: {{ $sessionBarWidth }}%">
                                        </div>
                                    </div>
                                </div>


                            </div>
                        @endforeach

                    </div>
                @else
                    <p class="py-8 text-center text-slate-400">
                        No hay sesiones finalizadas en este período.
                    </p>

                @endif

                <p class="mt-6 border-t border-slate-800 pt-4 text-xs text-slate-500">
                    El porcentaje representa la participación de cada máquina sobre
                    las horas totales registradas en el período.
                </p>

            </section>


            <!-- TABLA DETALLADA DE MÁQUINAS -->
            <section class="mb-9 overflow-hidden rounded-xl border border-slate-700 bg-slate-900">

                <div class="border-b border-slate-700 p-6">
                    <h2 class="text-xl font-semibold">
                        📋 Detalle estadístico de máquinas
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Resumen de sesiones y horas por equipo.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-800 text-slate-300">

                            <tr>
                                <th class="p-4">Posición</th>
                                <th class="p-4">Máquina</th>
                                <th class="p-4">Tipo</th>
                                <th class="p-4">Sesiones</th>
                                <th class="p-4">Horas utilizadas</th>
                                <th class="p-4">Participación</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @forelse ($machineRanking as $index => $machine)
                                @php
                                    $share =
                                        $totalMachineHours > 0 ? ($machine->used_hours / $totalMachineHours) * 100 : 0;
                                @endphp

                                <tr class="hover:bg-slate-800">

                                    <td class="p-4 font-bold text-cyan-400">
                                        #{{ $index + 1 }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ $machine->name }}
                                    </td>

                                    <td class="p-4 text-slate-300">
                                        {{ $machine->machine_type }}
                                    </td>

                                    <td class="p-4">
                                        {{ $machine->total_sessions }}
                                    </td>

                                    <td class="p-4 font-semibold text-emerald-400">
                                        {{ number_format($machine->used_hours, 2) }} h
                                    </td>

                                    <td class="p-4 text-cyan-400">
                                        {{ number_format($share, 1) }}%
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-6 text-center text-slate-400">
                                        No hay máquinas con sesiones finalizadas en este período.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>



            <!-- INGRESOS GENERADOS POR MÁQUINA -->
            <section class="mb-9 overflow-hidden rounded-xl border border-slate-700 bg-slate-900">

                <div class="border-b border-slate-700 p-6">
                    <h2 class="text-xl font-semibold text-white">
                        💰 Ingresos generados por máquina
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Ingresos, sesiones pagadas, horas utilizadas y rentabilidad por equipo.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-800 text-slate-300">
                            <tr>
                                <th class="p-4">Posición</th>
                                <th class="p-4">Máquina</th>
                                <th class="p-4">Tipo</th>
                                <th class="p-4">Sesiones pagadas</th>
                                <th class="p-4">Ingresos</th>
                                <th class="p-4">Promedio por sesión</th>
                                <th class="p-4">Horas asociadas</th>
                                <th class="p-4">Ingreso por hora</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @forelse ($machineRevenue as $index => $machine)
                                <tr class="transition hover:bg-slate-800">

                                    <td class="p-4 font-bold text-cyan-400">
                                        #{{ $index + 1 }}
                                    </td>

                                    <td class="p-4 font-semibold text-white">
                                        {{ $machine->name }}
                                    </td>

                                    <td class="p-4 text-slate-300">
                                        {{ $machine->machine_type }}
                                    </td>

                                    <td class="p-4">
                                        {{ number_format($machine->paid_sessions) }}
                                    </td>

                                    <td class="p-4 font-bold text-emerald-400">
                                        S/ {{ number_format($machine->total_revenue, 2) }}
                                    </td>

                                    <td class="p-4 text-cyan-400">
                                        S/ {{ number_format($machine->average_per_session, 2) }}
                                    </td>

                                    <td class="p-4 text-slate-300">
                                        {{ number_format($machine->paid_session_hours, 2) }} h
                                    </td>

                                    <td class="p-4 font-bold text-purple-400">
                                        S/
                                        {{ number_format($machine->revenue_per_hour ?? 0, 2) }}
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="p-6 text-center text-slate-400">
                                        No hay ingresos monetarios por máquina en este período.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>
            </section>



            <!-- SESIONES PROLONGADAS -->
            <section class="mb-9 rounded-xl border border-amber-800 bg-slate-900 p-6">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                    <div>
                        <h2 class="text-xl font-semibold text-amber-400">
                            ⚠️ Sesiones prolongadas
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Sesiones finalizadas con más de 8 horas de duración efectiva.
                        </p>
                    </div>

                    <span class="rounded-lg bg-amber-950 px-4 py-2 font-bold text-amber-400">
                        {{ $prolongedSessionsCount }} detectadas
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="border-b border-slate-700 text-slate-400">

                            <tr>
                                <th class="p-3">Sesión</th>
                                <th class="p-3">Máquina</th>
                                <th class="p-3">Asesor</th>
                                <th class="p-3">Inicio</th>
                                <th class="p-3">Finalización</th>
                                <th class="p-3">Duración efectiva</th>
                                <th class="p-3">Estado</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @forelse ($prolongedSessions as $session)
                                <tr class="hover:bg-slate-800">

                                    <td class="p-3">
                                        #{{ $session->id }}
                                    </td>

                                    <td class="p-3 font-semibold">
                                        {{ $session->machine_name ?? 'Máquina eliminada' }}
                                    </td>

                                    <td class="p-3">
                                        {{ $session->advisor_name ?? 'No disponible' }}
                                    </td>

                                    <td class="p-3 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($session->start_time)->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="p-3 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($session->end_time)->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="p-3 font-bold text-amber-400 whitespace-nowrap">
                                        {{ number_format($session->effective_minutes / 60, 2) }} horas
                                    </td>

                                    <td class="p-3">
                                        <span class="rounded-lg bg-amber-950 px-3 py-1 text-xs text-amber-400">
                                            Revisar
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="p-5 text-center text-slate-400">
                                        No hay sesiones prolongadas en este período.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- HORARIOS DE MAYOR DEMANDA -->
            <section class="mb-9 rounded-xl border border-slate-700 bg-slate-900 p-6">

                <h2 class="mb-5 text-xl font-semibold">
                    🕒 Horarios de mayor demanda
                </h2>

                @forelse ($peakHours as $item)
                    <div class="mb-4 flex items-center justify-between gap-4">

                        <div>
                            <p class="font-semibold text-cyan-400">
                                {{ sprintf('%02d:00 - %02d:00', $item->hour, ($item->hour + 1) % 24) }}
                            </p>

                            <p class="text-xs text-slate-400">
                                {{ $item->total_sessions }} sesiones
                            </p>
                        </div>

                        <span class="rounded-lg bg-slate-800 px-3 py-2 text-sm">
                            {{ $item->total_sessions }} usos
                        </span>

                    </div>

                @empty

                    <p class="text-sm text-slate-400">
                        Todavía no hay suficiente actividad para mostrar horarios populares.
                    </p>
                @endforelse

            </section>


            <!-- PIE DE PÁGINA -->
            <footer class="mt-10 border-t border-slate-800 pt-5 text-center text-xs text-slate-500">
                CLAN OF GAMERS · Sistema de reportes y estadísticas
            </footer>

        </main>

    </div>

</body>

</html>
