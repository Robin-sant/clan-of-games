<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class CashClosingController extends Controller
{
    // Mostrar resumen diario de caja.
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $date = $this->normalizeDate($request->input('date'));
        $isAdmin = $this->isAdmin($user);

        $summary = $this->getDailySummary($user, $date, $isAdmin);

        $closing = DB::table('cash_closings')
            ->where('closed_by', $user->id)
            ->whereDate('closing_date', $date)
            ->first();

        // Supervisión de cierres de todos los asesores.
        $advisorClosings = collect();

        if ($isAdmin) {
            $advisorClosings = DB::table('users')
                ->leftJoin('cash_closings', function ($join) use ($date) {
                    $join->on('cash_closings.closed_by', '=', 'users.id')
                        ->where('cash_closings.closing_date', '=', $date);
                })
                ->where('users.role', 'advisor')
                ->where('users.active', 1)
                ->select(
                    'users.id as advisor_id',
                    'users.full_name as advisor_name',
                    'cash_closings.*'
                )
                ->orderBy('users.full_name')
                ->get();
        }

        return view('cash-closing.index', array_merge(
            compact(
                'user',
                'date',
                'isAdmin',
                'closing',
                'advisorClosings'
            ),
            $summary
        ));
    }

    // Registrar el cierre definitivo.
    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $validated = $request->validate([
            'closing_date' => ['required', 'date'],
            'counted_cash' => ['required', 'numeric', 'min:0'],
            'daily_target' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],

            'adjustment_1_name' => ['nullable', 'string', 'max:100'],
            'adjustment_1_amount' => ['nullable', 'numeric'],
            'adjustment_2_name' => ['nullable', 'string', 'max:100'],
            'adjustment_2_amount' => ['nullable', 'numeric'],
            'adjustment_3_name' => ['nullable', 'string', 'max:100'],
            'adjustment_3_amount' => ['nullable', 'numeric'],
            'adjustment_4_name' => ['nullable', 'string', 'max:100'],
            'adjustment_4_amount' => ['nullable', 'numeric'],
        ]);

        $date = Carbon::parse($validated['closing_date'])->toDateString();
        $isAdmin = $this->isAdmin($user);

        DB::transaction(function () use (
            $user,
            $validated,
            $date,
            $isAdmin
        ) {
            $existing = DB::table('cash_closings')
                ->where('closed_by', $user->id)
                ->whereDate('closing_date', $date)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->status === 'closed') {
                throw ValidationException::withMessages([
                    'closing_date' => 'Esta caja ya está cerrada. Solicita al administrador que la reabra.',
                ]);
            }

            $summary = $this->getDailySummary($user, $date, $isAdmin);

            // Calcular el sobrante físico en el servidor.
            // Solo se registra cuando el efectivo contado supera el efectivo esperado.
            // No modifica los ingresos ni el total neto del día.
            $cashSurplus = round(
                max(
                    0,
                    (float) $validated['counted_cash'] -
                    (float) $summary['expectedCash']
                ),
                2
            );

            $data = [
                'closing_date' => $date,
                'closed_by' => $user->id,
                'counted_cash' => $validated['counted_cash'],
                'daily_target' => $validated['daily_target'] ?? 0,
                'notes' => $validated['notes'] ?? null,

                'cash_income_snapshot' => $summary['cashIncome'],
                'yape_income_snapshot' => $summary['yapeIncome'],
                'plin_income_snapshot' => $summary['plinIncome'],

                'cash_expenses_snapshot' => $summary['cashExpenses'],
                'yape_expenses_snapshot' => $summary['yapeExpenses'],
                'plin_expenses_snapshot' => $summary['plinExpenses'],

                'expected_cash_snapshot' => $summary['expectedCash'],
                'net_total_snapshot' => $summary['netTotal'],

                'opening_fund_amount' => $summary['openingFundAmount'],
                'opening_fund_spent_snapshot' => $summary['openingFundSpent'],
                'opening_fund_remaining_snapshot' => $summary['openingFundRemaining'],

                'adjustment_1_name' => $validated['adjustment_1_name'] ?? null,
                'adjustment_1_amount' => $validated['adjustment_1_amount'] ?? 0,

                'adjustment_2_name' => $validated['adjustment_2_name'] ?? null,
                'adjustment_2_amount' => $validated['adjustment_2_amount'] ?? 0,

                'adjustment_3_name' => $validated['adjustment_3_name'] ?? null,
                'adjustment_3_amount' => $validated['adjustment_3_amount'] ?? 0,

                // El ajuste 4 queda reservado para el sobrante físico automático.
                // No se confía en el importe enviado desde el navegador.
                'adjustment_4_name' => $cashSurplus > 0
                    ? 'Sobrante físico'
                    : null,
                'adjustment_4_amount' => $cashSurplus,

                'status' => 'closed',
                'closed_at' => now(),
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('cash_closings')
                    ->where('id', $existing->id)
                    ->update($data);

                $closingId = $existing->id;
            } else {
                $data['created_at'] = now();

                $closingId = DB::table('cash_closings')
                    ->insertGetId($data);
            }

            DB::table('cash_closing_audit')->insert([
                'closing_id' => $closingId,
                'action' => 'closed',
                'performed_by' => $user->id,
                'reason' => 'Cierre diario registrado.',
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('cash-closing.index', ['date' => $date])
            ->with('success', 'El cierre de caja se registró correctamente.');
    }

    // Abrir el fondo permanente con S/100.
    public function openFund(Request $request)
    {
        $user = Auth::user();

        abort_unless($user, 403);
        abort_unless($this->isAdmin($user), 403);

        DB::transaction(function () use ($user) {

            $exists = DB::table('opening_fund_movements')
                ->where('movement_type', 'initial')
                ->lockForUpdate()
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'amount' => 'El fondo permanente ya fue abierto. Utiliza la opción de recarga.',
                ]);
            }

            DB::table('opening_fund_movements')->insert([
                'movement_type' => 'initial',
                'amount' => 100.00,
                'description' => 'Apertura inicial del fondo permanente',
                'expense_payment_id' => null,
                'registered_by' => $user->id,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('cash-closing.index')
            ->with('success', 'Fondo permanente abierto con S/100.00 correctamente.');
    }

    // Recargar el fondo permanente.
    public function replenishFund(Request $request)
    {
        $user = Auth::user();

        abort_unless($user, 403);
        abort_unless($this->isAdmin($user), 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($user, $validated) {

            $initial = DB::table('opening_fund_movements')
                ->where('movement_type', 'initial')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (!$initial) {
                throw ValidationException::withMessages([
                    'amount' => 'Primero debes abrir el fondo permanente.',
                ]);
            }

            DB::table('opening_fund_movements')->insert([
                'movement_type' => 'replenishment',
                'amount' => $validated['amount'],
                'description' => $validated['description']
                    ?? 'Recarga del fondo permanente',
                'expense_payment_id' => null,
                'registered_by' => $user->id,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('cash-closing.index')
            ->with('success', 'Fondo recargado correctamente.');
    }

    // Reabrir un cierre. Exclusivo del administrador.
    public function reopen(Request $request, $id)
    {
        $user = Auth::user();
        abort_unless($user, 403);

        abort_unless($this->isAdmin($user), 403);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $date = DB::transaction(function () use ($id, $user, $validated) {

            $closing = DB::table('cash_closings')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($closing, 404);

            if ($closing->status !== 'closed') {
                throw ValidationException::withMessages([
                    'reason' => 'Este cierre ya se encuentra abierto.',
                ]);
            }

            DB::table('cash_closings')
                ->where('id', $id)
                ->update([
                    'status' => 'open',
                    'reopened_at' => now(),
                    'reopened_by' => $user->id,
                    'reopen_reason' => $validated['reason'],
                    'updated_at' => now(),
                ]);

            DB::table('cash_closing_audit')->insert([
                'closing_id' => $id,
                'action' => 'reopened',
                'performed_by' => $user->id,
                'reason' => $validated['reason'],
                'created_at' => now(),
            ]);

            return $closing->closing_date;
        });

        return redirect()
            ->route('cash-closing.index', ['date' => $date])
            ->with('success', 'El cierre fue reabierto correctamente.');
    }

    // Calcular ingresos, gastos, ventas de TIENDA y fondo permanente.
    private function getDailySummary($user, string $date, bool $isAdmin): array
    {
        // ==========================================
        // 1. PAGOS DE SESIONES Y GOLOSINAS (por método de pago)
        // ==========================================
        $sessionPayments = DB::table('session_payments')
            ->where('registered_by', $user->id)
            ->whereDate('created_at', $date)
            ->whereIn('payment_method', ['cash', 'yape', 'plin'])
            // Incluye concept=session y concept=consumption: ambos son ingresos de caja.
            ->select('payment_method', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $sessionCashIncome = (float) ($sessionPayments['cash'] ?? 0);
        $sessionYapeIncome = (float) ($sessionPayments['yape'] ?? 0);
        $sessionPlinIncome = (float) ($sessionPayments['plin'] ?? 0);

        // ==========================================
        // 2. PAGOS DE MEMBRESÍAS
        // ==========================================
        $membershipPayments = collect();

        if ($isAdmin) {
            $membershipPayments = DB::table('membership_payments')
                ->where('registered_by', $user->id)
                ->whereDate('payment_date', $date)
                ->whereIn('payment_method', ['cash', 'yape', 'plin'])
                ->select('payment_method', DB::raw('SUM(amount) as total'))
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method');
        }

        $membershipCashIncome = (float) ($membershipPayments['cash'] ?? 0);
        $membershipYapeIncome = (float) ($membershipPayments['yape'] ?? 0);
        $membershipPlinIncome = (float) ($membershipPayments['plin'] ?? 0);

        // ==========================================
        // 3. VENTAS NUEVAS DE TIENDA CON PAGOS
        // MIXTOS O INDIVIDUALES
        // ==========================================
        $storePayments = DB::table('tienda_venta_pagos as pagos')
            ->join('tienda_ventas as ventas', 'ventas.id', '=', 'pagos.venta_id')
            ->where('ventas.usuario_id', $user->id)
            ->whereDate('ventas.created_at', $date)
            ->where('ventas.estado', 'completada')
            ->select(
                'pagos.metodo_pago',
                DB::raw('SUM(pagos.importe) as total')
            )
            ->groupBy('pagos.metodo_pago')
            ->pluck('total', 'metodo_pago');

        // ==========================================
        // 4. VENTAS ANTIGUAS SIN DETALLE DE PAGOS
        // Se contabilizan desde tienda_ventas.
        // No se duplican las ventas que ya tienen pagos.
        // ==========================================
        $legacyStorePayments = DB::table('tienda_ventas as ventas')
            ->where('ventas.usuario_id', $user->id)
            ->whereDate('ventas.created_at', $date)
            ->where('ventas.estado', 'completada')
            ->whereIn('ventas.metodo_pago', [
                'efectivo',
                'yape',
                'plin',
                'tarjeta',
                'otros',
            ])
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('tienda_venta_pagos as pagos')
                    ->whereColumn('pagos.venta_id', 'ventas.id');
            })
            ->select(
                'ventas.metodo_pago',
                DB::raw('SUM(ventas.total) as total')
            )
            ->groupBy('ventas.metodo_pago')
            ->pluck('total', 'metodo_pago');

        // Unir los pagos nuevos y las ventas antiguas.
        // Los métodos antiguos se traducen a los nombres actuales.
        $storeCashIncome = (float) ($storePayments['efectivo'] ?? 0)
            + (float) ($legacyStorePayments['efectivo'] ?? 0);

        $storeYapeIncome = (float) ($storePayments['yape'] ?? 0)
            + (float) ($legacyStorePayments['yape'] ?? 0);

        $storePlinIncome = (float) ($storePayments['plin'] ?? 0)
            + (float) ($legacyStorePayments['plin'] ?? 0);

        $storeCardIncome = (float) ($storePayments['tarjeta'] ?? 0)
            + (float) ($legacyStorePayments['tarjeta'] ?? 0);

        $storeOtherIncome = (float) ($storePayments['otros'] ?? 0)
            + (float) ($legacyStorePayments['otros'] ?? 0);

        // ==========================================
        // 5. TOTALES GENERALES POR MÉTODO
        // ==========================================
        $cashIncome = round(
            $sessionCashIncome
            + $membershipCashIncome
            + $storeCashIncome,
            2
        );

        $yapeIncome = round(
            $sessionYapeIncome
            + $membershipYapeIncome
            + $storeYapeIncome,
            2
        );

        $plinIncome = round(
            $sessionPlinIncome
            + $membershipPlinIncome
            + $storePlinIncome,
            2
        );

        $cardIncome = round($storeCardIncome, 2);
        $otherIncome = round($storeOtherIncome, 2);

        // ==========================================
        // 6. GASTOS DIARIOS
        // ==========================================
        $expenses = DB::table('expense_payments')
            ->where('registered_by', $user->id)
            ->whereDate('created_at', $date)
            ->whereIn('payment_method', ['cash', 'yape', 'plin'])
            ->select(
                'payment_method',
                'cash_source',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('payment_method', 'cash_source')
            ->get();

        // Solo gastos diarios de efectivo reducen el efectivo esperado.
        $cashExpenses = (float) $expenses
            ->where('payment_method', 'cash')
            ->where('cash_source', 'daily')
            ->sum('total');

        $yapeExpenses = (float) $expenses
            ->where('payment_method', 'yape')
            ->sum('total');

        $plinExpenses = (float) $expenses
            ->where('payment_method', 'plin')
            ->sum('total');

        // ==========================================
        // 7. FONDO PERMANENTE COMPARTIDO
        // ==========================================
        $fundOpen = DB::table('opening_fund_movements')
            ->where('movement_type', 'initial')
            ->exists();

        $openingFundAmount = (float) DB::table('opening_fund_movements')
            ->whereIn('movement_type', ['initial', 'replenishment'])
            ->sum('amount');

        $openingFundSpent = (float) DB::table('opening_fund_movements')
            ->where('movement_type', 'expense')
            ->sum('amount');

        $openingFundRemaining = max(
            0,
            round($openingFundAmount - $openingFundSpent, 2)
        );

        // ==========================================
        // 8. TOTALES DEL CIERRE
        // ==========================================
        $expectedCash = round(
            $cashIncome - $cashExpenses,
            2
        );

        $netTotal = round(
            (
                $cashIncome
                + $yapeIncome
                + $plinIncome
                + $cardIncome
                + $otherIncome
            ) - (
                $cashExpenses
                + $yapeExpenses
                + $plinExpenses
            ),
            2
        );

        return compact(
            'cashIncome',
            'yapeIncome',
            'plinIncome',
            'cardIncome',
            'otherIncome',

            'sessionCashIncome',
            'sessionYapeIncome',
            'sessionPlinIncome',

            'membershipCashIncome',
            'membershipYapeIncome',
            'membershipPlinIncome',

            'storeCashIncome',
            'storeYapeIncome',
            'storePlinIncome',
            'storeCardIncome',
            'storeOtherIncome',

            'cashExpenses',
            'yapeExpenses',
            'plinExpenses',

            'expectedCash',
            'netTotal',

            'openingFundAmount',
            'openingFundSpent',
            'openingFundRemaining',
            'fundOpen'
        );
    }

    // Comprobar si el usuario es administrador.
    private function isAdmin($user): bool
    {
        return in_array(
            strtolower((string) $user->role),
            ['admin', 'administrador', 'administrator'],
            true
        );
    }

    // Normalizar la fecha recibida.
    private function normalizeDate($date): string
    {
        try {
            return Carbon::parse($date ?: now())->toDateString();
        } catch (\Throwable $e) {
            return now()->toDateString();
        }
    }
}
