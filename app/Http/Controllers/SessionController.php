<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\Machine;
use App\Models\Customer;
use App\Models\CustomerMembership;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Tienda\Producto;
use App\Models\SessionConsumption;

class SessionController extends Controller
{
    //Verificar si el usuario puede administrar una sesión
    private function authorizeSessionAccess(Session $session): void
    {
        $user = Auth::user();

        $isAdmin = in_array($user->role, [
            'admin',
            'administrador',
            'administrator'
        ]);

        abort_unless(
            $isAdmin || (int) $session->started_by === (int) $user->id,
            403,
            'No tienes permiso para administrar esta sesión.'
        );
    }

    //Mostrar máquinas y sesiones activas

    public function index()
    {
        $user = Auth::user();

        $isAdmin = in_array($user->role, [
            'admin',
            'administrador',
            'administrator'
        ]);

        $machines = Machine::orderBy('name')->get();

        $customers = Customer::where('active', true)
            ->orderBy('full_name')
            ->get();

        $sessionsQuery = Session::with([
            'machine',
            'customer',
            'payments',
            'customerMembership.plan',
            'consumos.producto'
        ])->where('status', 'active');

        if (!$isAdmin) {
            $sessionsQuery->where('started_by', $user->id);
        }

        $sessions = $sessionsQuery
            ->orderByDesc('start_time')
            ->get();

        // Productos disponibles para consumir durante las sesiones.
        $productosTienda = Producto::where('activo', true)
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('sessions.index', compact(
            'machines',
            'customers',
            'sessions',
            'productosTienda'
        ));
    }


    // Iniciar una sesión. Los minutos gratuitos NO se descuentan al iniciar.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => ['required', 'integer', 'exists:machines,id'],
            'session_mode' => ['required', 'in:prepaid,open'],
            'planned_minutes' => ['nullable', 'required_if:session_mode,prepaid', 'integer', 'min:1'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_membership_id' => ['nullable', 'integer', 'exists:customer_memberships,id'],
            // Se conserva por compatibilidad con la vista anterior, pero ya no se utiliza al iniciar.
            'use_bonus_minutes' => ['nullable', 'boolean'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'mandos' => ['nullable', 'integer', 'min:0'],
            'payment_status' => ['required', 'in:PAGADO,PENDIENTE,CANJE'],
            'payment_method' => ['nullable', 'required_if:payment_status,PAGADO', 'in:cash,yape,plin'],
        ]);

        $userId = Auth::id();
        abort_unless($userId, 403, 'Debes iniciar sesión.');

        DB::transaction(function () use ($validated, $userId) {
            $machine = Machine::whereKey($validated['machine_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($machine->status !== 'available') {
                throw ValidationException::withMessages([
                    'machine_id' => 'La máquina no está disponible.',
                ]);
            }

            $activeSession = Session::where('machine_id', $machine->id)
                ->where('status', 'active')
                ->exists();

            if ($activeSession) {
                throw ValidationException::withMessages([
                    'machine_id' => 'Esta máquina ya tiene una sesión activa.',
                ]);
            }

            $mode = $validated['session_mode'];
            $membership = null;

            if (!empty($validated['customer_membership_id'])) {
                $membership = CustomerMembership::with('plan')
                    ->whereKey($validated['customer_membership_id'])
                    ->where('customer_id', $validated['customer_id'] ?? 0)
                    ->where('status', 'active')
                    ->whereDate('start_date', '<=', today())
                    ->whereDate('end_date', '>=', today())
                    ->lockForUpdate()
                    ->first();

                if (!$membership || !$membership->plan || !$membership->plan->active) {
                    throw ValidationException::withMessages([
                        'customer_membership_id' => 'La membresía no está vigente o no pertenece al cliente.',
                    ]);
                }
            }

            // Se inicia siempre con cero minutos reservados. La decisión se toma al finalizar.
            $session = Session::create([
                'machine_id' => $machine->id,
                'started_by' => $userId,
                'customer_id' => $validated['customer_id'] ?? null,
                'customer_membership_id' => $membership?->id,
                'customer_name' => $validated['customer_name'] ?? null,
                'bonus_minutes_reserved' => 0,
                'start_time' => now(),
                'hourly_rate_snapshot' => $machine->hourly_rate,
                'status' => 'active',
                'session_mode' => $mode,
                'planned_minutes' => $mode === 'prepaid' ? (int) $validated['planned_minutes'] : null,
                'paused_seconds' => 0,
                'mandos' => $validated['mandos'] ?? 0,
                'extra_amount' => 0,
                'payment_status' => $validated['payment_status'],
            ]);

            // Registrar el pago inicial de una sesión de tiempo contratado.
            if ($mode === 'prepaid' && in_array($validated['payment_status'], ['PAGADO', 'CANJE'], true)) {
                $rawInitialAmount = ((int) $validated['planned_minutes'] / 60) * (float) $machine->hourly_rate;
                $grossInitialAmount = round(ceil(($rawInitialAmount - 0.000001) / 0.50) * 0.50, 2);

                // El descuento del plan se aplica automáticamente al tiempo contratado.
                // Los mandos y extras no reciben descuento.
                $planDiscountPercent = $membership
                    ? max(0, min(100, (float) ($membership->plan->discount_percent ?? 0)))
                    : 0;

                $initialDiscount = round($grossInitialAmount * ($planDiscountPercent / 100), 2);
                $initialAmount = max(0, round(ceil((($grossInitialAmount - $initialDiscount) - 0.000001) / 0.10) * 0.10, 2));

                DB::table('session_payments')->insert([
                    'session_id' => $session->id,
                    'payment_method' => $validated['payment_status'] === 'CANJE'
                        ? 'canje'
                        : $validated['payment_method'],
                    'amount' => $initialAmount,
                    'registered_by' => $userId,
                    'created_at' => now(),
                ]);
            }

            $machine->update(['status' => 'occupied']);
        });

        return redirect()
            ->route('sessions.index')
            ->with('success', 'La sesión se inició correctamente. Los minutos gratuitos se podrán elegir al finalizar.');
    }


    // Buscar suscriptor mediante su QR personal
    public function lookupSubscriber(Request $request)
    {
        $validated = $request->validate([
            'qr_token' => [
                'required',
                'string',
                'size:64',
            ],
        ]);

        // Buscar una cuenta activa mediante su token QR.
        $account = \App\Models\CustomerAccount::with('customer')
            ->where('qr_token', $validated['qr_token'])
            ->where('active', true)
            ->first();

        if (!$account || !$account->customer || !$account->customer->active) {
            return response()->json([
                'success' => false,
                'message' => 'QR inválido o cuenta de cliente inactiva.',
            ], 404);
        }

        $customer = $account->customer;

        // Buscar una membresía vigente.
        $membership = CustomerMembership::with('plan')
            ->where('customer_id', $customer->id)
            ->where('status', 'active')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->orderByDesc('end_date')
            ->first();

        if (
            !$membership ||
            !$membership->plan ||
            !$membership->plan->active
        ) {
            return response()->json([
                'success' => false,
                'message' => 'El cliente no tiene una membresía vigente.',
            ], 404);
        }

        return response()->json([
            'success' => true,

            'customer' => [
                'id' => $customer->id,
                'customer_code' => $customer->customer_code,
                'full_name' => $customer->full_name,
            ],

            'membership' => [
                'id' => $membership->id,
                'plan_name' => $membership->plan->name,
                'start_date' => $membership->start_date->format('Y-m-d'),
                'end_date' => $membership->end_date->format('Y-m-d'),
                'bonus_minutes_remaining' =>
                (int) $membership->bonus_minutes_remaining,
                'discount_percent' =>
                (float) $membership->plan->discount_percent,
            ],
        ]);
    }

    //Actualizar mandos y extra durante una sesión activa
    public function updateDetails(Request $request, $id)
    {
        $validated = $request->validate([
            'mandos' => [
                'required',
                'integer',
                'min:0',
                'max:100'
            ],
            'extra_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99'
            ],
        ]);

        DB::transaction(function () use ($validated, $id) {

            $session = Session::where('status', 'active')
                ->lockForUpdate()
                ->findOrFail($id);

            $this->authorizeSessionAccess($session);

            $session->update([
                'mandos' => (int) $validated['mandos'],

                'extra_amount' => round(
                    (float) $validated['extra_amount'],
                    2
                ),
            ]);
        });

        return redirect()
            ->route('sessions.index')
            ->with('success', 'Mandos y extra actualizados correctamente.');
    }

    //Cambiar una sesión a otra máquina disponible
    public function changeMachine(Request $request, $id)
    {
        $validated = $request->validate([
            'machine_id' => [
                'required',
                'integer',
                'exists:machines,id'
            ],
        ]);

        DB::transaction(function () use ($validated, $id) {

            $session = Session::where('status', 'active')
                ->lockForUpdate()
                ->findOrFail($id);

            $newMachineId = (int) $validated['machine_id'];
            $this->authorizeSessionAccess($session);

            if ((int) $session->machine_id === $newMachineId) {
                throw ValidationException::withMessages([
                    'machine_id' => 'La sesión ya está en esa máquina.'
                ]);
            }

            $machineIds = [
                (int) $session->machine_id,
                $newMachineId
            ];

            sort($machineIds);

            $machines = Machine::whereIn('id', $machineIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldMachine = $machines->get((int) $session->machine_id);
            $newMachine = $machines->get($newMachineId);

            if (!$oldMachine || !$newMachine) {
                throw ValidationException::withMessages([
                    'machine_id' => 'No se encontraron las máquinas.'
                ]);
            }

            if ($newMachine->status !== 'available') {
                throw ValidationException::withMessages([
                    'machine_id' => 'La nueva máquina no está disponible.'
                ]);
            }

            $anotherSession = Session::where('machine_id', $newMachineId)
                ->where('status', 'active')
                ->where('id', '<>', $session->id)
                ->exists();

            if ($anotherSession) {
                throw ValidationException::withMessages([
                    'machine_id' => 'La nueva máquina ya tiene una sesión activa.'
                ]);
            }

            $oldMachine->update([
                'status' => 'available',
            ]);

            $newMachine->update([
                'status' => 'occupied',
            ]);

            $session->update([
                'machine_id' => $newMachine->id,
                'hourly_rate_snapshot' => $newMachine->hourly_rate,
            ]);
        });

        return redirect()
            ->route('sessions.index')
            ->with('success', 'La sesión cambió de máquina. El tiempo se conservó.');
    }

    //Pausar una sesión
    public function pause($id)
    {
        $session = Session::where('status', 'active')
            ->findOrFail($id);

        $this->authorizeSessionAccess($session);

        if ($session->paused_at !== null) {
            return back()->withErrors([
                'session' => 'Esta sesión ya está pausada.',
            ]);
        }

        $session->update([
            'paused_at' => now(),
        ]);

        return redirect()
            ->route('sessions.index')
            ->with('success', 'Sesión pausada correctamente.');
    }

    //Reanudar una sesión
    public function resume($id)
    {
        $session = Session::where('status', 'active')
            ->findOrFail($id);

        $this->authorizeSessionAccess($session);

        if ($session->paused_at === null) {
            return back()->withErrors([
                'session' => 'Esta sesión no está pausada.',
            ]);
        }

        $secondsSincePause = max(
            0,
            now()->getTimestamp() - $session->paused_at->getTimestamp()
        );

        $session->update([
            'paused_at' => null,

            'paused_seconds' => (int) $session->paused_seconds
                + (int) $secondsSincePause,
        ]);

        return redirect()
            ->route('sessions.index')
            ->with('success', 'Sesión reanudada correctamente.');
    }

    // Finalizar sesión. Aplica automáticamente el descuento del plan y consume minutos solo si se seleccionan.
    public function finish(Request $request, $id)
    {
        $validated = $request->validate([
            // El modal de pagos mixtos envía un importe independiente por método.
            'payments' => ['nullable', 'array:cash,yape,plin,canje'],
            'payments.cash' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'payments.yape' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'payments.plin' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'payments.canje' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'winner_discount' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($id, $validated) {

            $session = Session::where('status', 'active')
                ->lockForUpdate()
                ->findOrFail($id);

            $this->authorizeSessionAccess($session);

            $now = now();

            if ($session->paused_at !== null) {
                $elapsedSeconds =
                    $session->paused_at->getTimestamp()
                    - $session->start_time->getTimestamp()
                    - (int) $session->paused_seconds;
            } else {
                $elapsedSeconds =
                    $now->getTimestamp()
                    - $session->start_time->getTimestamp()
                    - (int) $session->paused_seconds;
            }

            $elapsedSeconds = max(0, $elapsedSeconds);
            $totalMinutes = (int) ceil($elapsedSeconds / 60);

            $hourlyRate = (float) $session->hourly_rate_snapshot;
            $winnerDiscount = !empty($validated['winner_discount']);

            // Mandos sin descuento.
            $mandosAmount = (int) ($session->mandos ?? 0) * 1.00;

            $contractedAmount = 0;
            $baseTimeAmount = 0;
            $timeAmount = 0;
            $discountAmount = 0;

            if ($session->session_mode === 'prepaid') {

                $contractedSeconds = (int) $session->planned_minutes * 60;

                $chargeableSeconds = max(
                    0,
                    $elapsedSeconds - $contractedSeconds
                );

                $contractedRaw =
                    ((int) $session->planned_minutes / 60) * $hourlyRate;

                $contractedAmount = round(
                    ceil(($contractedRaw - 0.000001) / 0.50) * 0.50,
                    2
                );

                $overtimeRaw = ($chargeableSeconds / 3600) * $hourlyRate;

                $baseTimeAmount = round(
                    ceil(($overtimeRaw - 0.000001) / 0.50) * 0.50,
                    2
                );
            } else {

                $timeRaw = ($elapsedSeconds / 3600) * $hourlyRate;

                $baseTimeAmount = round(
                    ceil(($timeRaw - 0.000001) / 0.50) * 0.50,
                    2
                );
            }

            // Descuento únicamente sobre el tiempo de juego.
            if ($winnerDiscount) {
                $timeAmount = round($baseTimeAmount * 0.60, 2);
                $discountAmount = round(
                    $baseTimeAmount - $timeAmount,
                    2
                );
            } else {
                $timeAmount = $baseTimeAmount;
            }

            // Total de alquiler, tiempo contratado y mandos.
            $sessionTotal = round(
                $contractedAmount + $timeAmount + $mandosAmount,
                2
            );

            // Obtener los consumos pendientes y bloquearlos.
            $consumptions = DB::table('session_consumptions')
                ->where('session_id', $session->id)
                ->where('estado', 'pendiente')
                ->lockForUpdate()
                ->get();

            $consumptionTotal = round(
                (float) $consumptions->sum('subtotal'),
                2
            );

            // Consultar pagos anteriores por concepto.
            $alreadyPaidSession = (float) DB::table('session_payments')
                ->where('session_id', $session->id)
                ->where('concept', 'session')
                ->sum('amount');

            $alreadyPaidConsumption = (float) DB::table('session_payments')
                ->where('session_id', $session->id)
                ->where('concept', 'consumption')
                ->sum('amount');

            $sessionBalance = max(
                0,
                round($sessionTotal - $alreadyPaidSession, 2)
            );

            $consumptionBalance = max(
                0,
                round($consumptionTotal - $alreadyPaidConsumption, 2)
            );

            $totalDue = round(
                $sessionTotal + $consumptionTotal,
                2
            );

            $alreadyPaid = round(
                $alreadyPaidSession + $alreadyPaidConsumption,
                2
            );

            $balance = max(
                0,
                round($totalDue - $alreadyPaid, 2)
            );

            // Preparar los importes recibidos por cada método de pago.
            $payments = [
                'cash' => round((float) ($validated['payments']['cash'] ?? 0), 2),
                'yape' => round((float) ($validated['payments']['yape'] ?? 0), 2),
                'plin' => round((float) ($validated['payments']['plin'] ?? 0), 2),
                'canje' => round((float) ($validated['payments']['canje'] ?? 0), 2),
            ];

            $paymentAmount = round(array_sum($payments), 2);

            if ($paymentAmount > $balance + 0.009) {
                throw ValidationException::withMessages([
                    'payments' =>
                    'La suma de los pagos no puede superar el saldo pendiente de S/ '
                        . number_format($balance, 2, '.', '')
                ]);
            }

            // Canje representa una cobertura completa sin dinero.
            // Para evitar mezclar una exoneración con cobros reales, se registra por separado.
            $moneyPayments = $payments['cash'] + $payments['yape'] + $payments['plin'];

            if ($payments['canje'] > 0 && $moneyPayments > 0) {
                throw ValidationException::withMessages([
                    'payments.canje' =>
                    'El canje no se puede combinar con efectivo, Yape o Plin. Registra el canje por separado.'
                ]);
            }

            if ($paymentAmount > 0) {
                foreach (['cash', 'yape', 'plin', 'canje'] as $method) {
                    $methodAmount = $payments[$method];

                    if ($methodAmount <= 0) {
                        continue;
                    }

                    $remainingPayment = $methodAmount;

                    // Cada método cubre primero el saldo de la sesión.
                    $paymentForSession = min(
                        $remainingPayment,
                        $sessionBalance
                    );

                    if ($paymentForSession > 0) {
                        DB::table('session_payments')->insert([
                            'session_id' => $session->id,
                            'payment_method' => $method,
                            'concept' => 'session',
                            'amount' => $paymentForSession,
                            'registered_by' => Auth::id(),
                            'created_at' => $now,
                        ]);

                        $sessionBalance = round(
                            $sessionBalance - $paymentForSession,
                            2
                        );

                        $remainingPayment = round(
                            $remainingPayment - $paymentForSession,
                            2
                        );
                    }

                    // El excedente del método se asigna a las golosinas.
                    $paymentForConsumption = min(
                        $remainingPayment,
                        $consumptionBalance
                    );

                    if ($paymentForConsumption > 0) {
                        DB::table('session_payments')->insert([
                            'session_id' => $session->id,
                            'payment_method' => $method,
                            'concept' => 'consumption',
                            'amount' => $paymentForConsumption,
                            'registered_by' => Auth::id(),
                            'created_at' => $now,
                        ]);

                        $consumptionBalance = round(
                            $consumptionBalance - $paymentForConsumption,
                            2
                        );
                    }
                }
            }

            // Volver a calcular los pagos registrados.
            $totalPaid = (float) DB::table('session_payments')
                ->where('session_id', $session->id)
                ->sum('amount');

            $consumptionPaid = (float) DB::table('session_payments')
                ->where('session_id', $session->id)
                ->where('concept', 'consumption')
                ->sum('amount');

            // Marcar las golosinas pagadas solamente
            // cuando el importe completo esté cubierto.
            if (
                $consumptionTotal > 0 &&
                $consumptionPaid >= $consumptionTotal
            ) {
                DB::table('session_consumptions')
                    ->where('session_id', $session->id)
                    ->where('estado', 'pendiente')
                    ->update([
                        'estado' => 'pagado',
                        'updated_at' => $now,
                    ]);
            }

            // Estado general del pago.
            if ($totalPaid >= $totalDue) {

                $paymentStatus = 'PAGADO';

                $nonCanjePayments = DB::table('session_payments')
                    ->where('session_id', $session->id)
                    ->where('payment_method', '<>', 'canje')
                    ->sum('amount');

                if (
                    $totalDue > 0 &&
                    (float) $nonCanjePayments == 0
                ) {
                    $paymentStatus = 'CANJE';
                }
            } else {
                $paymentStatus = 'PENDIENTE';
            }

            // Finalizar sesión.
            $session->update([
                'end_time' => $now,
                'total_minutes' => $totalMinutes,

                // El total_amount conserva el importe
                // de alquiler y mandos, sin golosinas.
                'total_amount' => $sessionTotal,

                'winner_discount_amount' => $discountAmount,
                'status' => 'finished',
                'paused_at' => null,
                'payment_status' => $paymentStatus,
            ]);

            // Liberar máquina.
            Machine::whereKey($session->machine_id)->update([
                'status' => 'available',
            ]);
        });

        return redirect()
            ->route('sessions.index')
            ->with(
                'success',
                'Sesión finalizada. Se registraron los importes y se liberó la máquina.'
            );
    }



    //Mostrar historial de sesiones finalizadas
    public function history()
    {
        $user = Auth::user();

        $isAdmin = in_array($user->role, [
            'admin',
            'administrador',
            'administrator'
        ]);

        $sessionsQuery = Session::with([
            'machine',
            'customer',
            'payments'
        ])->where('status', 'finished');

        // El asesor solamente consulta las sesiones que inició.
        if (!$isAdmin) {
            $sessionsQuery->where('started_by', $user->id);
        }

        $sessions = $sessionsQuery
            ->orderByDesc('end_time')
            ->paginate(15);

        return view('sessions.history', compact('sessions'));
    }
}
