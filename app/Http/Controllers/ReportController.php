<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ReportsExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        abort_unless($user, 403);

        $isAdmin = $this->isAdmin($user);

        // FILTROS
        $validated = $request->validate([
            'period' => ['nullable', 'in:day,week,month,custom'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'export' => ['nullable', 'in:excel,pdf'],
        ]);

        $period = $validated['period'] ?? 'day';

        $anchor = Carbon::parse(
            $validated['start_date'] ?? now()->toDateString()
        );

        // DEFINIR PERÍODO
        switch ($period) {
            case 'week':
                $startDate = $anchor->copy()->startOfWeek(Carbon::MONDAY);
                $endDate = $anchor->copy()->endOfWeek(Carbon::SUNDAY);
                break;

            case 'month':
                $startDate = $anchor->copy()->startOfMonth();
                $endDate = $anchor->copy()->endOfMonth();
                break;

            case 'custom':
                $startDate = Carbon::parse(
                    $validated['start_date'] ?? now()->toDateString()
                );

                $endDate = Carbon::parse(
                    $validated['end_date'] ?? $startDate->toDateString()
                );
                break;

            default:
                $startDate = $anchor->copy();
                $endDate = $anchor->copy();
                break;
        }

        $startAt = $startDate->copy()->startOfDay();
        $endAt = $endDate->copy()->endOfDay();

        $startDateValue = $startDate->toDateString();
        $endDateValue = $endDate->toDateString();

        $maxSessionSeconds = 8 * 60 * 60;

        // =====================================================
        // INGRESOS DE SESIONES
        // =====================================================

        $sessionPaymentsQuery = DB::table('session_payments')
            ->whereBetween('created_at', [$startAt, $endAt])
            ->whereIn('payment_method', ['cash', 'yape', 'plin']);

        if (!$isAdmin) {
            $sessionPaymentsQuery->where('registered_by', $user->id);
        }

        $sessionPayments = $sessionPaymentsQuery
            ->select(
                'payment_method',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $cashIncome = (float) ($sessionPayments['cash'] ?? 0);
        $yapeIncome = (float) ($sessionPayments['yape'] ?? 0);
        $plinIncome = (float) ($sessionPayments['plin'] ?? 0);

        // =====================================================
        // INGRESOS DE MEMBRESÍAS
        // SOLO ADMINISTRADOR
        // =====================================================

        $membershipPayments = collect();

        if ($isAdmin) {
            $membershipPayments = DB::table('membership_payments')
                ->whereBetween('payment_date', [$startAt, $endAt])
                ->whereIn('payment_method', ['cash', 'yape', 'plin'])
                ->select(
                    'payment_method',
                    DB::raw('SUM(amount) as total')
                )
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method');
        }

        $cashIncome += (float) ($membershipPayments['cash'] ?? 0);
        $yapeIncome += (float) ($membershipPayments['yape'] ?? 0);
        $plinIncome += (float) ($membershipPayments['plin'] ?? 0);

        $totalIncome = $cashIncome + $yapeIncome + $plinIncome;

        // =====================================================
        // COMPARACIÓN CON EL PERÍODO ANTERIOR
        // =====================================================

        switch ($period) {
            case 'day':
                $previousStartDate = $startDate->copy()->subDay();
                $previousEndDate = $endDate->copy()->subDay();
                break;

            case 'week':
                $previousStartDate = $startDate->copy()->subWeek();
                $previousEndDate = $endDate->copy()->subWeek();
                break;

            case 'month':
                $previousStartDate = $startDate->copy()->subMonth();
                $previousEndDate = $endDate->copy()->subMonth();
                break;

            case 'custom':
                $days = $startDate->diffInDays($endDate) + 1;

                $previousEndDate = $startDate->copy()->subDay();
                $previousStartDate = $previousEndDate->copy()->subDays($days - 1);
                break;

            default:
                $previousStartDate = $startDate->copy()->subDay();
                $previousEndDate = $endDate->copy()->subDay();
                break;
        }

        $previousStartAt = $previousStartDate->copy()->startOfDay();
        $previousEndAt = $previousEndDate->copy()->endOfDay();

        $previousSessionIncomeQuery = DB::table('session_payments')
            ->whereBetween('created_at', [$previousStartAt, $previousEndAt])
            ->whereIn('payment_method', ['cash', 'yape', 'plin']);

        if (!$isAdmin) {
            $previousSessionIncomeQuery->where('registered_by', $user->id);
        }

        $previousSessionIncome = (float) $previousSessionIncomeQuery->sum('amount');

        $previousMembershipIncome = 0;

        if ($isAdmin) {
            $previousMembershipIncome = (float) DB::table('membership_payments')
                ->whereBetween('payment_date', [$previousStartAt, $previousEndAt])
                ->whereIn('payment_method', ['cash', 'yape', 'plin'])
                ->sum('amount');
        }

        $previousTotalIncome = $previousSessionIncome + $previousMembershipIncome;

        $incomeDifference = $totalIncome - $previousTotalIncome;

        $incomePercentage = $previousTotalIncome > 0
            ? round(($incomeDifference / $previousTotalIncome) * 100, 2)
            : null;

        // =====================================================
        // GASTOS DEL NEGOCIO
        // SOLO ADMINISTRADOR
        // =====================================================

        $cashExpenses = 0;
        $yapeExpenses = 0;
        $plinExpenses = 0;

        $totalExpenses = 0;

        $expensesByCategory = collect();
        $expensesByMethod = collect();

        if ($isAdmin) {

            // Se utiliza expense_date para filtrar por fecha real del gasto.
            // cash_source = daily excluye los gastos del fondo compartido.

            $expensePaymentsQuery = DB::table('expense_payments as ep')
                ->join('expenses as e', 'e.id', '=', 'ep.expense_id')
                ->whereBetween('e.expense_date', [
                    $startDateValue,
                    $endDateValue
                ])
                ->where('ep.cash_source', 'daily')
                ->whereIn('ep.payment_method', ['cash', 'yape', 'plin']);

            // GASTOS POR MÉTODO DE PAGO
            $expenses = (clone $expensePaymentsQuery)
                ->select(
                    'ep.payment_method',
                    DB::raw('SUM(ep.amount) as total')
                )
                ->groupBy('ep.payment_method')
                ->pluck('total', 'payment_method');

            $cashExpenses = (float) ($expenses['cash'] ?? 0);
            $yapeExpenses = (float) ($expenses['yape'] ?? 0);
            $plinExpenses = (float) ($expenses['plin'] ?? 0);

            $totalExpenses = $cashExpenses + $yapeExpenses + $plinExpenses;

            // GASTOS POR CATEGORÍA
            $expensesByCategory = (clone $expensePaymentsQuery)
                ->select(
                    'e.category',
                    DB::raw('SUM(ep.amount) as total')
                )
                ->groupBy('e.category')
                ->orderByDesc('total')
                ->get();

            // GASTOS POR MÉTODO DE PAGO
            $expensesByMethod = (clone $expensePaymentsQuery)
                ->select(
                    'ep.payment_method',
                    DB::raw('SUM(ep.amount) as total')
                )
                ->groupBy('ep.payment_method')
                ->orderByDesc('total')
                ->get();
        }

        $netTotal = $totalIncome - $totalExpenses;

        // =====================================================
        // ESTADÍSTICAS DE SESIONES
        // =====================================================

        $sessionsQuery = DB::table('sessions')
            ->where('sessions.status', 'finished')
            ->whereNotNull('sessions.end_time')
            ->whereBetween('sessions.start_time', [$startAt, $endAt]);

        if (!$isAdmin) {
            $sessionsQuery->where('sessions.started_by', $user->id);
        }

        $totalSessions = (clone $sessionsQuery)->count();

        $totalUsedSeconds = (int) (clone $sessionsQuery)
            ->selectRaw("
                COALESCE(
                    SUM(
                        GREATEST(
                            TIMESTAMPDIFF(
                                SECOND,
                                sessions.start_time,
                                sessions.end_time
                            ) - COALESCE(sessions.paused_seconds, 0),
                            0
                        )
                    ),
                    0
                ) as used_seconds
            ")
            ->value('used_seconds');

        $totalUsedHours = round($totalUsedSeconds / 3600, 2);

        // =====================================================
        // RANKING DE MÁQUINAS
        // =====================================================

        $machineRanking = (clone $sessionsQuery)
            ->join('machines', 'machines.id', '=', 'sessions.machine_id')
            ->select(
                'machines.id',
                'machines.name',
                'machines.machine_type',
                DB::raw('COUNT(sessions.id) as total_sessions')
            )
            ->selectRaw("
                ROUND(
                    SUM(
                        GREATEST(
                            TIMESTAMPDIFF(
                                SECOND,
                                sessions.start_time,
                                sessions.end_time
                            ) - COALESCE(sessions.paused_seconds, 0),
                            0
                        )
                    ) / 3600,
                    2
                ) as used_hours
            ")
            ->groupBy(
                'machines.id',
                'machines.name',
                'machines.machine_type'
            )
            ->orderByDesc('used_hours')
            ->get();

        $mostUsedMachine = $machineRanking->first();

        $leastUsedMachine = $machineRanking
            ->sortBy('used_hours')
            ->first();

        // =====================================================
        // INGRESOS GENERADOS POR MÁQUINA
        // =====================================================

        $paymentsBySessionQuery = DB::table('session_payments')
            ->select('session_id')
            ->selectRaw('SUM(amount) as session_revenue')
            ->whereBetween('created_at', [$startAt, $endAt])
            ->whereIn('payment_method', ['cash', 'yape', 'plin']);

        if (!$isAdmin) {
            $paymentsBySessionQuery->where('registered_by', $user->id);
        }

        $paymentsBySession = $paymentsBySessionQuery
            ->groupBy('session_id');

        $machineRevenue = DB::table('sessions')
            ->joinSub(
                $paymentsBySession,
                'payments_by_session',
                function ($join) {
                    $join->on(
                        'payments_by_session.session_id',
                        '=',
                        'sessions.id'
                    );
                }
            )
            ->join('machines', 'machines.id', '=', 'sessions.machine_id')
            ->whereIn('sessions.status', ['active', 'finished'])
            ->select(
                'machines.id',
                'machines.name',
                'machines.machine_type'
            )
            ->selectRaw('SUM(payments_by_session.session_revenue) as total_revenue')
            ->selectRaw('COUNT(*) as paid_sessions')
            ->selectRaw("
                ROUND(
                    SUM(payments_by_session.session_revenue) /
                    NULLIF(COUNT(*), 0),
                    2
                ) as average_per_session
            ")
            ->selectRaw("
                ROUND(
                    SUM(
                        GREATEST(
                            TIMESTAMPDIFF(
                                SECOND,
                                sessions.start_time,
                                COALESCE(sessions.end_time, NOW())
                            ) - COALESCE(sessions.paused_seconds, 0),
                            0
                        )
                    ) / 3600,
                    2
                ) as paid_session_hours
            ")
            ->selectRaw("
                ROUND(
                    SUM(payments_by_session.session_revenue) /
                    NULLIF(
                        SUM(
                            GREATEST(
                                TIMESTAMPDIFF(
                                    SECOND,
                                    sessions.start_time,
                                    COALESCE(sessions.end_time, NOW())
                                ) - COALESCE(sessions.paused_seconds, 0),
                                0
                            )
                        ) / 3600,
                        0
                    ),
                    2
                ) as revenue_per_hour
            ")
            ->groupBy(
                'machines.id',
                'machines.name',
                'machines.machine_type'
            )
            ->orderByDesc('total_revenue')
            ->get();

        // =====================================================
        // HORARIOS DE MAYOR DEMANDA
        // =====================================================

        $peakHours = (clone $sessionsQuery)
            ->selectRaw('HOUR(sessions.start_time) as hour')
            ->selectRaw('COUNT(*) as total_sessions')
            ->groupByRaw('HOUR(sessions.start_time)')
            ->orderByDesc('total_sessions')
            ->get();

        // =====================================================
        // SESIONES PROLONGADAS
        // =====================================================

        $prolongedSessionsQuery = DB::table('sessions')
            ->leftJoin(
                'machines',
                'machines.id',
                '=',
                'sessions.machine_id'
            )
            ->leftJoin(
                'users as advisors',
                'advisors.id',
                '=',
                'sessions.started_by'
            )
            ->where('sessions.status', 'finished')
            ->whereNotNull('sessions.end_time')
            ->whereBetween('sessions.end_time', [$startAt, $endAt])
            ->whereRaw("
                GREATEST(
                    TIMESTAMPDIFF(
                        SECOND,
                        sessions.start_time,
                        sessions.end_time
                    ) - COALESCE(sessions.paused_seconds, 0),
                    0
                ) > ?
            ", [$maxSessionSeconds]);

        if (!$isAdmin) {
            $prolongedSessionsQuery->where(
                'sessions.started_by',
                $user->id
            );
        }

        $prolongedSessions = $prolongedSessionsQuery
            ->select(
                'sessions.id',
                'sessions.machine_id',
                'sessions.started_by',
                'sessions.start_time',
                'sessions.end_time',
                'sessions.paused_seconds',
                'sessions.total_minutes',
                'machines.name as machine_name',
                'advisors.full_name as advisor_name'
            )
            ->selectRaw("
                ROUND(
                    GREATEST(
                        TIMESTAMPDIFF(
                            SECOND,
                            sessions.start_time,
                            sessions.end_time
                        ) - COALESCE(sessions.paused_seconds, 0),
                        0
                    ) / 60,
                    0
                ) as effective_minutes
            ")
            ->orderByDesc('sessions.end_time')
            ->get();

        $prolongedSessionsCount = $prolongedSessions->count();

        // =====================================================
        // TENDENCIA DE INGRESOS
        // =====================================================

        $isHourlyTrend = $period === 'day';

        $sessionTrendQuery = DB::table('session_payments')
            ->whereBetween('created_at', [$startAt, $endAt])
            ->whereIn('payment_method', ['cash', 'yape', 'plin']);

        if (!$isAdmin) {
            $sessionTrendQuery->where('registered_by', $user->id);
        }

        if ($isHourlyTrend) {
            $sessionTrend = $sessionTrendQuery
                ->selectRaw('HOUR(created_at) as bucket_key')
                ->selectRaw('SUM(amount) as total')
                ->groupByRaw('HOUR(created_at)')
                ->get();
        } else {
            $sessionTrend = $sessionTrendQuery
                ->selectRaw('DATE(created_at) as bucket_key')
                ->selectRaw('SUM(amount) as total')
                ->groupByRaw('DATE(created_at)')
                ->get();
        }

        // TENDENCIA DE MEMBRESÍAS
        $membershipTrend = collect();

        if ($isAdmin) {
            $membershipTrendQuery = DB::table('membership_payments')
                ->whereBetween('payment_date', [$startAt, $endAt])
                ->whereIn('payment_method', ['cash', 'yape', 'plin']);

            if ($isHourlyTrend) {
                $membershipTrend = $membershipTrendQuery
                    ->selectRaw('HOUR(payment_date) as bucket_key')
                    ->selectRaw('SUM(amount) as total')
                    ->groupByRaw('HOUR(payment_date)')
                    ->get();
            } else {
                $membershipTrend = $membershipTrendQuery
                    ->selectRaw('DATE(payment_date) as bucket_key')
                    ->selectRaw('SUM(amount) as total')
                    ->groupByRaw('DATE(payment_date)')
                    ->get();
            }
        }

        // COMBINAR INGRESOS
        $trendTotals = [];

        foreach ($sessionTrend as $item) {
            $key = (string) $item->bucket_key;

            $trendTotals[$key] = ($trendTotals[$key] ?? 0)
                + (float) $item->total;
        }

        foreach ($membershipTrend as $item) {
            $key = (string) $item->bucket_key;

            $trendTotals[$key] = ($trendTotals[$key] ?? 0)
                + (float) $item->total;
        }

        ksort($trendTotals);

        $incomeTrend = collect($trendTotals)->map(
            function ($amount, $key) use ($isHourlyTrend) {

                if ($isHourlyTrend) {
                    $hour = (int) $key;

                    $label = sprintf(
                        '%02d:00 - %02d:00',
                        $hour,
                        ($hour + 1) % 24
                    );
                } else {
                    $label = Carbon::parse($key)->format('d/m/Y');
                }

                return [
                    'date' => $key,
                    'label' => $label,
                    'total' => round($amount, 2),
                ];
            }
        )->values();

        // =====================================================
        // PREPARAR DATOS DEL REPORTE
        // =====================================================

        $reportData = compact(
            'user',
            'isAdmin',
            'period',
            'startDateValue',
            'endDateValue',
            'cashIncome',
            'yapeIncome',
            'plinIncome',
            'totalIncome',
            'cashExpenses',
            'yapeExpenses',
            'plinExpenses',
            'totalExpenses',
            'expensesByCategory',
            'expensesByMethod',
            'netTotal',
            'totalSessions',
            'totalUsedHours',
            'machineRanking',
            'mostUsedMachine',
            'peakHours',
            'incomeTrend',
            'prolongedSessions',
            'prolongedSessionsCount',
            'previousTotalIncome',
            'incomeDifference',
            'incomePercentage',
            'previousStartDate',
            'leastUsedMachine',
            'machineRevenue'
        );

        // =====================================================
        // DESCARGAR REPORTE EN EXCEL
        // =====================================================

        if ($request->input('export') === 'excel') {
            return Excel::download(
                new ReportsExport($reportData),
                'reporte-clan-of-gamers-' . $startDateValue . '-' . $endDateValue . '.xlsx'
            );
        }

        // =====================================================
        // DESCARGAR REPORTE EN PDF
        // =====================================================

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf', $reportData)
                ->setPaper('a4', 'portrait')
                ->download(
                    'reporte-clan-of-gamers-' . $startDateValue . '-' . $endDateValue . '.pdf'
                );
        }

        // =====================================================
        // MOSTRAR REPORTE NORMAL
        // =====================================================

        return view('reports.index', $reportData);
    }

    // =====================================================
    // COMPROBAR ROL ADMINISTRADOR
    // =====================================================

    private function isAdmin($user): bool
    {
        return in_array(
            strtolower((string) $user->role),
            ['admin', 'administrador', 'administrator'],
            true
        );
    }
}
