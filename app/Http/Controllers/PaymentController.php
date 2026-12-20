<?php

namespace App\Http\Controllers;

use App\Models\MembershipPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    //Verificar que el usuario sea administrador
    private function authorizeAdmin(): void
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, [
                'admin',
                'administrador',
                'administrator'
            ]),
            403,
            'No tienes permiso para consultar los pagos de membresías.'
        );
    }

    //Mostrar exclusivamente los pagos de membresías
    public function index(Request $request)
    {
        // Proteger el módulo.
        $this->authorizeAdmin();

        $query = MembershipPayment::with([
            'membership.customer',
            'membership.plan',
        ]);

        // Buscar por nombre o código del cliente.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->whereHas(
                'membership.customer',
                function ($customerQuery) use ($search) {
                    $customerQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('customer_code', 'like', "%{$search}%");
                }
            );
        }

        // Filtrar por método de pago.
        if (in_array($request->payment_method, ['cash', 'yape', 'plin'], true)) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query
            ->orderByDesc('payment_date')
            ->paginate(15)
            ->withQueryString();

        // Estadísticas exclusivamente de membresías.
        $totalPayments = MembershipPayment::count();

        $totalAmount = MembershipPayment::sum('amount');

        $todayAmount = MembershipPayment::whereDate(
            'payment_date',
            today()
        )->sum('amount');

        return view('payments.index', compact(
            'payments',
            'totalPayments',
            'totalAmount',
            'todayAmount'
        ));
    }
}
