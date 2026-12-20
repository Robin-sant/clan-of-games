<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MembershipRequest;
use App\Models\CustomerMembership;
use App\Models\MembershipPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class MembershipRequestController extends Controller
{
    //Verificar que el usuario sea administrador  
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->isAdmin(),
            403,
            'No tienes permiso para realizar esta operación.'
        );
    }

    /**
     * //Listar solicitudes.
     * Solamente el administrador puede consultar este módulo.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $search = $request->input('search');
        $status = $request->input('status');

        $query = MembershipRequest::with([
            'customer',
            'plan',
            'reviewer',
            'paymentMethod',
        ]);

        if ($search) {
            $query->whereHas('customer', function ($customerQuery) use ($search) {
                $customerQuery->where('full_name', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $requests = $query
            ->orderByDesc('requested_at')
            ->paginate(10)
            ->withQueryString();

        $total = MembershipRequest::count();
        $pending = MembershipRequest::where('status', 'pending')->count();
        $approved = MembershipRequest::where('status', 'approved')->count();
        $rejected = MembershipRequest::where('status', 'rejected')->count();

        return view('membership-requests.index', compact(
            'requests',
            'total',
            'pending',
            'approved',
            'rejected',
            'search',
            'status'
        ));
    }


    /**
     * Mostrar comprobante privado de una solicitud.
     * Solo el administrador puede acceder.
     */
    public function showProof(MembershipRequest $membershipRequest)
    {
        $this->authorizeAdmin();

        abort_if(
            !$membershipRequest->proof_image,
            404,
            'Esta solicitud no tiene comprobante.'
        );

        abort_unless(
            Storage::disk('local')->exists($membershipRequest->proof_image),
            404,
            'El archivo del comprobante no está disponible.'
        );

        return Storage::disk('local')->response(
            $membershipRequest->proof_image
        );
    }

    /**
     * Mostrar copia privada del QR utilizado en la solicitud.
     */
    public function showPaymentQr(MembershipRequest $membershipRequest)
    {
        $this->authorizeAdmin();

        abort_if(
            !$membershipRequest->payment_qr_snapshot,
            404,
            'Esta solicitud no tiene una copia del QR.'
        );

        abort_unless(
            Storage::disk('local')->exists(
                $membershipRequest->payment_qr_snapshot
            ),
            404,
            'La imagen QR no está disponible.'
        );

        return Storage::disk('local')->response(
            $membershipRequest->payment_qr_snapshot
        );
    }


    /**
     * Aprobar solicitud, registrar pago y activar membresía.
     */
    public function approve(
        Request $httpRequest,
        MembershipRequest $membershipRequest
    ) {
        $this->authorizeAdmin();

        $validated = $httpRequest->validate([
            'payment_method' => [
                'required',
                'in:cash,yape,plin,canje'
            ],
        ]);

        $userId = Auth::id();

        DB::transaction(function () use (
            $membershipRequest,
            $userId,
            $validated
        ) {
            // Bloquear solicitud para evitar doble aprobación.
            $item = MembershipRequest::whereKey($membershipRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'Esta solicitud ya fue revisada.'
                ]);
            }

            if (!in_array($item->request_type, ['new', 'renewal'], true)) {
                throw ValidationException::withMessages([
                    'request' => 'El tipo de solicitud no es válido.'
                ]);
            }

            if ((float) $item->amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'El importe de la solicitud no es válido.'
                ]);
            }

            // Bloquear el plan.
            $plan = DB::table('membership_plans')
                ->where('id', $item->plan_id)
                ->lockForUpdate()
                ->first();

            if (!$plan || !$plan->active) {
                throw ValidationException::withMessages([
                    'plan' => 'El plan no existe o está desactivado.'
                ]);
            }

            if ((int) $plan->duration_days < 1) {
                throw ValidationException::withMessages([
                    'plan' => 'La duración del plan no es válida.'
                ]);
            }

            // Bloquear el cliente.
            $customer = DB::table('customers')
                ->where('id', $item->customer_id)
                ->lockForUpdate()
                ->first();

            if (!$customer || !$customer->active) {
                throw ValidationException::withMessages([
                    'customer' => 'El cliente no existe o está inactivo.'
                ]);
            }

            $today = now()->startOfDay();
            $todayString = $today->toDateString();

            /*
             * Buscar una membresía que esté vigente hoy.
             */
            $currentMembership = CustomerMembership::where(
                'customer_id',
                $item->customer_id
            )
                ->where('status', 'active')
                ->whereDate('start_date', '<=', $todayString)
                ->whereDate('end_date', '>=', $todayString)
                ->orderByDesc('end_date')
                ->lockForUpdate()
                ->first();

            /*
             * Buscar una membresía anterior vencida.
             * Se utiliza para permitir renovaciones después del vencimiento.
             */
            $previousMembership = CustomerMembership::where(
                'customer_id',
                $item->customer_id
            )
                ->whereIn('status', ['active', 'expired'])
                ->whereDate('end_date', '<', $todayString)
                ->orderByDesc('end_date')
                ->lockForUpdate()
                ->first();

            if ($item->request_type === 'new' && $currentMembership) {
                throw ValidationException::withMessages([
                    'membership' => 'El cliente ya tiene una membresía vigente. Debe solicitar una renovación.'
                ]);
            }

            if (
                $item->request_type === 'renewal'
                && !$currentMembership
                && !$previousMembership
            ) {
                throw ValidationException::withMessages([
                    'membership' => 'No existe una membresía anterior para renovar.'
                ]);
            }

            /*
             * Calcular inicio de membresía.
             *
             * Nueva membresía: comienza hoy.
             * Renovación vigente: comienza después del vencimiento actual.
             * Renovación vencida: comienza hoy.
             */
            $startDate = $today->copy();

            if ($item->request_type === 'renewal' && $currentMembership) {
                $startDate = $currentMembership->end_date
                    ->copy()
                    ->startOfDay()
                    ->addDay();
            }

            /*
             * Calcular vencimiento inclusivo.
             *
             * Ejemplo:
             * Inicio: 07/12/2026
             * Duración: 30 días
             * Vencimiento: 05/01/2027
             */
            $endDate = $startDate->copy()->addDays(
                (int) $plan->duration_days - 1
            );

            /*
             * Marcar como vencidas las membresías anteriores
             * cuyo vencimiento ya pasó.
             */
            CustomerMembership::where('customer_id', $item->customer_id)
                ->where('status', 'active')
                ->whereDate('end_date', '<', $todayString)
                ->update([
                    'status' => 'expired'
                ]);

            // Crear la nueva membresía.
            $membership = CustomerMembership::create([
                'customer_id' => $item->customer_id,
                'plan_id' => $item->plan_id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'active',
                'bonus_minutes_remaining' => (int) $plan->bonus_minutes,
            ]);

            // Registrar el pago verificado por el administrador.
            MembershipPayment::create([
                'membership_id' => $membership->id,
                'amount' => $item->amount,
                'payment_method' => $validated['payment_method'],
                'payment_date' => now(),
                'registered_by' => $userId,
                'notes' => 'Pago verificado por administrador. Solicitud #' . $item->id,
            ]);

            // Aprobar la solicitud.
            $item->update([
                'payment_method' => $validated['payment_method'],
                'status' => 'approved',
                'reviewed_at' => now(),
                'reviewed_by' => $userId,
            ]);
        });

        return redirect()
            ->route('membership-requests.index')
            ->with(
                'success',
                'Pago verificado. La membresía fue activada y el pago quedó registrado.'
            );
    }

    /**
     * Rechazar solicitud.
     */
    public function reject(
        Request $request,
        MembershipRequest $membershipRequest
    ) {
        $this->authorizeAdmin();

        $userId = Auth::id();

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);

        DB::transaction(function () use (
            $membershipRequest,
            $userId,
            $validated
        ) {
            $item = MembershipRequest::whereKey($membershipRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'Esta solicitud ya fue revisada.'
                ]);
            }

            $item->update([
                'status' => 'rejected',
                'reviewed_at' => now(),
                'reviewed_by' => $userId,
                'notes' => trim(
                    ($item->notes ? $item->notes . "\n" : '') .
                        'Motivo del rechazo: ' .
                        $validated['rejection_reason']
                ),
            ]);
        });

        return redirect()
            ->route('membership-requests.index')
            ->with('success', 'Solicitud rechazada correctamente.');
    }
}
