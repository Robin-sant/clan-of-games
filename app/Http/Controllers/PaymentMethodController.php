<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentMethodController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'No tienes permiso para administrar los métodos de pago.'
        );
    }

    public function index()
    {
        $this->authorizeAdmin();

        $paymentMethods = PaymentMethod::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        return view('payment-methods.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|string|max:50',
            'account_holder' => 'nullable|string|max:150',
            'account_number' => 'nullable|string|max:100',
            'qr_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'instructions' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('qr_image')) {
            $validated['qr_image'] = $request->file('qr_image')
                ->store('payment-methods', 'public');
        }

        $validated['active'] = $request->boolean('active');

        PaymentMethod::create($validated);

        return redirect()
            ->route('admin.payment-methods.index')
            ->with('success', 'Método de pago registrado correctamente.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        $this->authorizeAdmin();

        return view('payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|string|max:50',
            'account_holder' => 'nullable|string|max:150',
            'account_number' => 'nullable|string|max:100',
            'qr_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'instructions' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('qr_image')) {
            if ($paymentMethod->qr_image) {
                Storage::disk('public')->delete($paymentMethod->qr_image);
            }

            $validated['qr_image'] = $request->file('qr_image')
                ->store('payment-methods', 'public');
        }

        $validated['active'] = $request->boolean('active');

        $paymentMethod->update($validated);

        return redirect()
            ->route('admin.payment-methods.index')
            ->with('success', 'Método de pago actualizado correctamente.');
    }

    public function toggleStatus(PaymentMethod $paymentMethod)
    {
        $this->authorizeAdmin();

        $paymentMethod->update([
            'active' => !$paymentMethod->active,
        ]);

        return redirect()
            ->route('admin.payment-methods.index')
            ->with('success', 'Estado del método de pago actualizado.');
    }
}
