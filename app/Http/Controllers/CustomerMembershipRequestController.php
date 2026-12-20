<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\CustomerMembership;
use App\Models\MembershipRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerMembershipRequestController extends Controller
{
    // Obtener el cliente autenticado
    private function getCustomer()
    {
        $account = Auth::guard('customer_accounts')->user();

        abort_unless(
            $account && $account->active,
            403,
            'Tu cuenta no está activa.'
        );

        $customer = $account->customer;

        abort_unless(
            $customer && $customer->active,
            403,
            'Tu registro de cliente no está activo.'
        );

        return $customer;
    }

    // Mostrar planes y métodos de pago activos
    public function plans()
    {
        $this->getCustomer();

        $plans = MembershipPlan::where('active', 1)
            ->orderBy('price')
            ->get();

        $paymentMethods = PaymentMethod::active()->get();

        return view(
            'customer.memberships.plans',
            compact('plans', 'paymentMethods')
        );
    }

    // Registrar solicitud de membresía o renovación
    public function store(Request $request)
    {
        $customer = $this->getCustomer();

        $validated = $request->validate([
            'plan_id' => [
                'required',
                'integer',
                'exists:membership_plans,id',
            ],
            'payment_method_id' => [
                'required',
                'integer',
                'exists:payment_methods,id',
            ],
            'proof_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'payment_reference' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        // Verificar que el plan siga activo
        $plan = MembershipPlan::where('id', $validated['plan_id'])
            ->where('active', 1)
            ->firstOrFail();

        // Verificar que el método de pago siga activo
        $paymentMethod = PaymentMethod::where(
            'id',
            $validated['payment_method_id']
        )
            ->where('active', true)
            ->first();

        if (!$paymentMethod) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_method_id' =>
                        'El método de pago seleccionado ya no está disponible. Selecciona otro.',
                ]);
        }

        // Evitar solicitudes pendientes duplicadas
        $pendingRequest = MembershipRequest::where(
            'customer_id',
            $customer->id
        )
            ->where('status', 'pending')
            ->exists();

        if ($pendingRequest) {
            return back()
                ->withInput()
                ->withErrors([
                    'membership' =>
                        'Ya tienes una solicitud pendiente. Espera la revisión del administrador.',
                ]);
        }

        // Determinar si es una nueva membresía o renovación
        $previousMembership = CustomerMembership::where(
            'customer_id',
            $customer->id
        )
            ->whereIn('status', ['active', 'expired'])
            ->orderByDesc('end_date')
            ->first();

        $requestType = $previousMembership ? 'renewal' : 'new';

        $proofPath = null;
        $qrSnapshotPath = null;

        try {
            // Guardar comprobante en almacenamiento privado
            $proofPath = $request->file('proof_image')
                ->store('membership-proofs', 'local');

            // Crear copia privada del QR utilizado
            if (
                $paymentMethod->qr_image &&
                Storage::disk('public')->exists($paymentMethod->qr_image)
            ) {
                $qrSnapshotPath = 'membership-payment-qr/' .
                    uniqid('qr_', true) . '.' .
                    pathinfo(
                        $paymentMethod->qr_image,
                        PATHINFO_EXTENSION
                    );

                Storage::disk('local')->put(
                    $qrSnapshotPath,
                    Storage::disk('public')->get(
                        $paymentMethod->qr_image
                    )
                );
            }

            // Registrar solicitud con copia de los datos de pago
            MembershipRequest::create([
                'customer_id' => $customer->id,
                'plan_id' => $plan->id,
                'request_type' => $requestType,
                'amount' => $plan->price,

                // Compatibilidad con el campo anterior
                'payment_method' => Str::slug(
                    Str::substr($paymentMethod->name, 0, 50)
                ),

                'payment_reference' =>
                    $validated['payment_reference'] ?? null,

                'proof_image' => $proofPath,

                'status' => 'pending',
                'requested_at' => now(),

                'notes' =>
                    'Comprobante enviado por el cliente. Pendiente de verificación.',

                // Datos históricos del método seleccionado
                'payment_method_id' => $paymentMethod->id,
                'payment_method_name' => $paymentMethod->name,
                'payment_account_holder' =>
                    $paymentMethod->account_holder,
                'payment_account_number' =>
                    $paymentMethod->account_number,
                'payment_qr_snapshot' => $qrSnapshotPath,
            ]);

        } catch (\Throwable $exception) {

            // Limpiar archivos si no se pudo registrar la solicitud
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            if ($qrSnapshotPath) {
                Storage::disk('local')->delete($qrSnapshotPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('customer.membership-requests')
            ->with(
                'success',
                'Comprobante enviado correctamente. Tu solicitud está pendiente de verificación.'
            );
    }

    // Consultar únicamente las solicitudes del cliente autenticado
    public function requests()
    {
        $customer = $this->getCustomer();

        $requests = MembershipRequest::with('plan')
            ->where('customer_id', $customer->id)
            ->orderByDesc('requested_at')
            ->paginate(10);

        return view(
            'customer.memberships.requests',
            compact('requests')
        );
    }


    // Consultar únicamente las membresías del cliente autenticado
    public function memberships()
    {
        $customer = $this->getCustomer();

        $memberships = CustomerMembership::with('plan')
            ->where('customer_id', $customer->id)
            ->orderByDesc('end_date')
            ->paginate(10);

        return view(
            'customer.memberships.index',
            compact('memberships')
        );
    }

}
