<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerAuthController extends Controller
{
    // Mostrar formulario de registro.
    public function showRegister()
    {
        if (Auth::guard('customer_accounts')->check()) {
            return redirect()->route('customer.dashboard');
        }

        return view('customer.auth.register');
    }

    // Registrar nuevo cliente.
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:customer_accounts,username'
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'unique:customers,phone'
            ],
            'email' => [
                'nullable',
                'email',
                'max:120',
                'unique:customers,email'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
        ]);

        $customer = DB::transaction(function () use ($validated) {

            // Generar código único del cliente.
            do {
                $customerCode = 'CG-' . random_int(10000000, 99999999);
            } while (
                Customer::where('customer_code', $customerCode)->exists()
            );

            // Crear información del cliente.
            $customer = Customer::create([
                'customer_code' => $customerCode,
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'active' => 1,
            ]);

            // Crear token QR único.
            do {
                $qrToken = hash('sha256', Str::random(64));
            } while (
                CustomerAccount::where('qr_token', $qrToken)->exists()
            );

            // Crear cuenta de acceso.
            CustomerAccount::create([
                'customer_id' => $customer->id,
                'username' => $validated['username'],
                'password_hash' => Hash::make($validated['password']),
                'qr_token' => $qrToken,
                'active' => 1,
            ]);

            return $customer;
        });

        return redirect()
            ->route('customer.login')
            ->with('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
    }

    // Mostrar formulario de inicio de sesión.
    public function showLogin()
    {
        if (Auth::guard('customer_accounts')->check()) {
            return redirect()->route('customer.dashboard');
        }

        return view('customer.auth.login');
    }

    // Iniciar sesión del cliente.
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $authenticated = Auth::guard('customer_accounts')->attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'active' => 1,
        ]);

        if ($authenticated) {
            $request->session()->regenerate();

            return redirect()->route('customer.dashboard');
        }

        return back()
            ->withErrors([
                'username' => 'Usuario o contraseña incorrectos, o cuenta inactiva.',
            ])
            ->onlyInput('username');
    }

    // Cerrar sesión del cliente.
    public function logout(Request $request)
    {
        Auth::guard('customer_accounts')->logout();

        $request->session()->regenerate();

        return redirect()
            ->route('customer.login')
            ->with('success', 'Sesión de cliente cerrada correctamente.');
    }
}
