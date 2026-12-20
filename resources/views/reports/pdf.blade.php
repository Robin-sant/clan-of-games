<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte CLAN OF GAMERS</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 10px; }
        h1 { color: #0f172a; font-size: 20px; margin: 0 0 5px; }
        h2 { color: #0f766e; font-size: 13px; margin: 20px 0 8px; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; }
        .muted { color: #64748b; }
        .meta { margin-bottom: 18px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: #e2e8f0; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; }
        .number { text-align: right; }
        .cards td { width: 25%; }
        .value { font-size: 14px; font-weight: bold; color: #0f766e; }
        .footer { margin-top: 22px; color: #64748b; font-size: 8px; text-align: center; }
    </style>
</head>
<body>
    <h1>CLAN OF GAMERS</h1>
    <div class="meta muted">
        Reporte de gestión y estadísticas<br>
        Período: {{ ['day' => 'Diario', 'week' => 'Semanal', 'month' => 'Mensual', 'custom' => 'Personalizado'][$period] ?? 'Diario' }}<br>
        Desde: {{ $startDateValue }} &nbsp; | &nbsp; Hasta: {{ $endDateValue }}<br>
        Generado por: {{ $user->name ?? 'Usuario' }}
    </div>

    <h2>Resumen financiero</h2>
    <table class="cards">
        <tr>
            <td>Ingresos totales<br><span class="value">S/ {{ number_format($totalIncome, 2) }}</span></td>
            <td>Efectivo<br><span class="value">S/ {{ number_format($cashIncome, 2) }}</span></td>
            <td>Yape<br><span class="value">S/ {{ number_format($yapeIncome, 2) }}</span></td>
            <td>Plin<br><span class="value">S/ {{ number_format($plinIncome, 2) }}</span></td>
        </tr>
    </table>

    @if ($isAdmin)
        <table class="cards">
            <tr>
                <td>Gastos del negocio<br><span class="value">S/ {{ number_format($totalExpenses, 2) }}</span></td>
                <td>Balance neto<br><span class="value">S/ {{ number_format($netTotal, 2) }}</span></td>
            </tr>
        </table>
    @endif

    <h2>Comparación de ingresos</h2>
    <table>
        <tr><th>Período actual</th><th>Período anterior</th><th>Variación</th><th>Variación %</th></tr>
        <tr>
            <td>S/ {{ number_format($totalIncome, 2) }}</td>
            <td>S/ {{ number_format($previousTotalIncome, 2) }}</td>
            <td>S/ {{ number_format($incomeDifference, 2) }}</td>
            <td>{{ $incomePercentage === null ? 'Sin referencia' : number_format($incomePercentage, 2) . '%' }}</td>
        </tr>
    </table>

    <h2>Estadísticas de sesiones</h2>
    <table>
        <tr><th>Sesiones finalizadas</th><th>Horas utilizadas</th><th>Sesiones prolongadas</th></tr>
        <tr><td>{{ number_format($totalSessions) }}</td><td>{{ number_format($totalUsedHours, 2) }} h</td><td>{{ number_format($prolongedSessionsCount) }}</td></tr>
    </table>

    <h2>Rendimiento de máquinas</h2>
    <table>
        <tr><th>Máquina</th><th>Tipo</th><th>Sesiones</th><th>Horas utilizadas</th></tr>
        @forelse ($machineRanking as $machine)
            <tr><td>{{ $machine->name }}</td><td>{{ $machine->machine_type }}</td><td>{{ $machine->total_sessions }}</td><td>{{ number_format($machine->used_hours, 2) }}</td></tr>
        @empty
            <tr><td colspan="4">No hay sesiones finalizadas en este período.</td></tr>
        @endforelse
    </table>

    <h2>Ingresos generados por máquina</h2>
    <table>
        <tr><th>Máquina</th><th>Tipo</th><th>Sesiones pagadas</th><th>Ingresos</th><th>Promedio</th><th>Horas</th><th>Ingreso/hora</th></tr>
        @forelse ($machineRevenue as $machine)
            <tr>
                <td>{{ $machine->name }}</td><td>{{ $machine->machine_type }}</td>
                <td>{{ $machine->paid_sessions }}</td><td>S/ {{ number_format($machine->total_revenue, 2) }}</td>
                <td>S/ {{ number_format($machine->average_per_session, 2) }}</td>
                <td>{{ number_format($machine->paid_session_hours, 2) }}</td>
                <td>S/ {{ number_format($machine->revenue_per_hour ?? 0, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="7">No hay ingresos por máquina en este período.</td></tr>
        @endforelse
    </table>

    <h2>Tendencia de ingresos</h2>
    <table>
        <tr><th>Fecha / Hora</th><th>Ingresos</th></tr>
        @forelse ($incomeTrend as $item)
            <tr><td>{{ $item['label'] ?? $item['date'] }}</td><td>S/ {{ number_format($item['total'], 2) }}</td></tr>
        @empty
            <tr><td colspan="2">No hay ingresos registrados en este período.</td></tr>
        @endforelse
    </table>

    <h2>Horarios de mayor demanda</h2>
    <table>
        <tr><th>Horario</th><th>Sesiones</th></tr>
        @forelse ($peakHours as $item)
            <tr><td>{{ sprintf('%02d:00 - %02d:00', $item->hour, ($item->hour + 1) % 24) }}</td><td>{{ $item->total_sessions }}</td></tr>
        @empty
            <tr><td colspan="2">No hay actividad registrada.</td></tr>
        @endforelse
    </table>

    @if ($isAdmin)
        <h2>Gastos por categoría</h2>
        <table>
            <tr><th>Categoría</th><th>Importe</th></tr>
            @forelse ($expensesByCategory as $expense)
                <tr><td>{{ $expense->category }}</td><td>S/ {{ number_format($expense->total, 2) }}</td></tr>
            @empty
                <tr><td colspan="2">No hay gastos por categoría.</td></tr>
            @endforelse
        </table>

        <h2>Gastos por método de pago</h2>
        <table>
            <tr><th>Método</th><th>Importe</th></tr>
            @forelse ($expensesByMethod as $expense)
                <tr><td>{{ ['cash' => 'Efectivo', 'yape' => 'Yape', 'plin' => 'Plin'][$expense->payment_method] ?? ucfirst($expense->payment_method) }}</td><td>S/ {{ number_format($expense->total, 2) }}</td></tr>
            @empty
                <tr><td colspan="2">No hay gastos por método.</td></tr>
            @endforelse
        </table>
    @endif

    <h2>Sesiones prolongadas</h2>
    <table>
        <tr><th>ID</th><th>Máquina</th><th>Asesor</th><th>Inicio</th><th>Fin</th><th>Duración</th></tr>
        @forelse ($prolongedSessions as $session)
            <tr>
                <td>{{ $session->id }}</td><td>{{ $session->machine_name ?? 'Máquina eliminada' }}</td>
                <td>{{ $session->advisor_name ?? 'No disponible' }}</td><td>{{ $session->start_time }}</td>
                <td>{{ $session->end_time }}</td><td>{{ number_format($session->effective_minutes / 60, 2) }} h</td>
            </tr>
        @empty
            <tr><td colspan="6">No hay sesiones prolongadas en este período.</td></tr>
        @endforelse
    </table>

    <div class="footer">CLAN OF GAMERS · Sistema de reportes y estadísticas</div>
</body>
</html>
