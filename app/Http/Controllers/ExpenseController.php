<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpensePayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExpenseController extends Controller
{
    // Mostrar historial y saldo del fondo permanente compartido.
    public function index()
    {
        // Verificar si el fondo ya fue abierto.
        $fundOpen = DB::table('opening_fund_movements')
            ->where('movement_type', 'initial')
            ->exists();

        // Total aportado: apertura inicial + recargas.
        $openingFundAmount = (float) DB::table('opening_fund_movements')
            ->whereIn('movement_type', ['initial', 'replenishment'])
            ->sum('amount');

        // Total gastado desde el fondo.
        $openingFundSpent = (float) DB::table('opening_fund_movements')
            ->where('movement_type', 'expense')
            ->sum('amount');

        // Saldo global disponible.
        $openingFundRemaining = max(
            0,
            round($openingFundAmount - $openingFundSpent, 2)
        );

        // Historial de gastos.
        $expenses = Expense::with(['payments', 'createdBy'])
            ->orderByDesc('expense_date')
            ->paginate(15);

        return view('expenses.index', compact(
            'expenses',
            'openingFundAmount',
            'openingFundSpent',
            'openingFundRemaining',
            'fundOpen'
        ));
    }

    // Registrar un nuevo gasto.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,yape,plin'],
            'cash_source' => [
                'required_if:payment_method,cash',
                'nullable',
                'in:daily,opening_fund',
            ],
        ]);

        $userId = Auth::id();

        abort_unless($userId, 403, 'Debes iniciar sesión.');

        $amount = round((float) $validated['amount'], 2);

        // Solo los pagos en efectivo utilizan un origen de caja.
        $cashSource = $validated['payment_method'] === 'cash'
            ? $validated['cash_source']
            : null;

        DB::transaction(function () use (
            $validated,
            $userId,
            $cashSource,
            $amount
        ) {

            $usesSharedFund =
                $validated['payment_method'] === 'cash'
                && $cashSource === 'opening_fund';

            if ($usesSharedFund) {

                // Bloquear la apertura para evitar que dos asesores
                // descuenten simultáneamente el mismo saldo.
                $initial = DB::table('opening_fund_movements')
                    ->where('movement_type', 'initial')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$initial) {
                    throw ValidationException::withMessages([
                        'amount' => 'El fondo permanente todavía no ha sido abierto por el administrador.',
                    ]);
                }

                // Sumar apertura y recargas.
                $fundTotal = (float) DB::table('opening_fund_movements')
                    ->whereIn('movement_type', ['initial', 'replenishment'])
                    ->sum('amount');

                // Sumar gastos anteriores del fondo.
                $fundSpent = (float) DB::table('opening_fund_movements')
                    ->where('movement_type', 'expense')
                    ->sum('amount');

                $available = round($fundTotal - $fundSpent, 2);

                // Comprobar que exista saldo suficiente.
                if ($available <= 0 || $amount > $available) {
                    throw ValidationException::withMessages([
                        'amount' => 'Saldo insuficiente en el fondo compartido. Disponible: S/ '
                            . number_format(max(0, $available), 2),
                    ]);
                }
            }

            // Crear el registro principal del gasto.
            $expense = Expense::create([
                'category' => $validated['category'],
                'description' => $validated['description'],
                'amount' => $amount,
                'expense_date' => $validated['expense_date'],
                'created_by' => $userId,
                'created_at' => now(),
            ]);

            // Registrar el método y origen del pago.
            $payment = ExpensePayment::create([
                'expense_id' => $expense->id,
                'payment_method' => $validated['payment_method'],
                'cash_source' => $cashSource,
                'amount' => $amount,
                'registered_by' => $userId,
                'created_at' => now(),
            ]);

            // Descontar del fondo compartido únicamente
            // cuando el gasto se pagó con opening_fund.
            if ($usesSharedFund) {
                DB::table('opening_fund_movements')->insert([
                    'movement_type' => 'expense',
                    'amount' => $amount,
                    'description' => $validated['description'],
                    'expense_payment_id' => $payment->id,
                    'registered_by' => $userId,
                    'created_at' => now(),
                ]);
            }

            // Los gastos daily, Yape y Plin no modifican
            // el saldo del fondo permanente.
        });

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Gasto registrado correctamente.');
    }
}
