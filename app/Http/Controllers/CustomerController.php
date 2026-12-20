<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests;
use App\Models\Customer;

class CustomerController extends Controller
{
    // LISTAR CLIENTES
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Customer::query()
            ->with([
                'accounts',
                'memberships' => function ($q) {
                    $q->with('plan')->orderByDesc('id');
                },
            ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $total = Customer::count();

        $active = Customer::where('active', 1)->count();

        $inactive = Customer::where('active', 0)->count();

        return view('customers.index', compact(
            'customers',
            'total',
            'active',
            'inactive',
            'search'
        ));
    }

    // FORMULARIO DE REGISTRO
    public function create()
    {
        return view('customers.create');
    }

    // GUARDAR CLIENTE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:customers,phone'],
            'email' => ['nullable', 'email', 'max:120', 'unique:customers,email'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ]);

        // Generar código único para el cliente
        do {
            $customerCode = 'CG-' . random_int(10000000, 99999999);
        } while (
            Customer::where('customer_code', $customerCode)->exists()
        );

        $validated['customer_code'] = $customerCode;
        $validated['active'] = 1;

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente registrado correctamente.');
    }
}
