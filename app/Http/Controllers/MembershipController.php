<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerMembership;

class MembershipController extends Controller
{
    /**
     * Permitir el acceso únicamente a administradores y asesores.
     */
    private function authorizeAccess(): void
    {
        abort_unless(
            Auth::check() &&
            in_array(Auth::user()->role, ['admin', 'asesor'], true),
            403,
            'No tienes permiso para consultar las membresías.'
        );
    }

    /**
     * Consultar membresías.
     */
    public function index(Request $request)
    {
        $this->authorizeAccess();

        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');

        $query = CustomerMembership::with([
            'customer',
            'plan'
        ]);

        // Buscar por nombre o código del cliente.
        if ($search !== '') {
            $query->whereHas('customer', function ($customerQuery) use ($search) {
                $customerQuery->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('customer_code', 'like', "%{$search}%");
                });
            });
        }

        // Filtrar por estado.
        if ($status === 'active') {
            $query->where('status', 'active')
                  ->whereDate('end_date', '>=', today());
        } elseif ($status === 'expired') {
            $query->where(function ($q) {
                $q->where('status', 'expired')
                  ->orWhere(function ($subQuery) {
                      $subQuery->where('status', 'active')
                               ->whereDate('end_date', '<', today());
                  });
            });
        } elseif ($status === 'cancelled') {
            $query->where('status', 'cancelled');
        }

        $memberships = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('memberships.index', compact(
            'memberships',
            'search',
            'status'
        ));
    }
}
