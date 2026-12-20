<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MembershipPlan;

class MembershipPlanController extends Controller
{
    /**
     * Verificar acceso exclusivo del administrador.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'No tienes permiso para administrar los planes de membresía.'
        );
    }

    // LISTAR PLANES
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $search = $request->input('search');

        $query = MembershipPlan::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $plans = $query
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $total = MembershipPlan::count();
        $active = MembershipPlan::where('active', 1)->count();
        $inactive = MembershipPlan::where('active', 0)->count();

        return view('membership-plans.index', compact(
            'plans',
            'total',
            'active',
            'inactive',
            'search'
        ));
    }

    // FORMULARIO PARA CREAR PLAN
    public function create()
    {
        $this->authorizeAdmin();

        return view('membership-plans.create');
    }

    // GUARDAR NUEVO PLAN
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:membership_plans,name'
            ],
            'description' => [
                'nullable',
                'string',
                'max:255'
            ],
            'price' => [
                'required',
                'numeric',
                'min:0'
            ],
            'duration_days' => [
                'required',
                'integer',
                'min:1'
            ],
            'discount_percent' => [
                'required',
                'numeric',
                'between:0,100'
            ],
            'bonus_minutes' => [
                'required',
                'integer',
                'min:0'
            ],
        ]);

        $validated['active'] = 1;

        MembershipPlan::create($validated);

        return redirect()
            ->route('membership-plans.index')
            ->with('success', 'Plan creado correctamente.');
    }

    // FORMULARIO PARA EDITAR PLAN
    public function edit(MembershipPlan $membershipPlan)
    {
        $this->authorizeAdmin();

        return view('membership-plans.edit', [
            'plan' => $membershipPlan
        ]);
    }

    // ACTUALIZAR PLAN
    public function update(
        Request $request,
        MembershipPlan $membershipPlan
    ) {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:membership_plans,name,' . $membershipPlan->id
            ],
            'description' => [
                'nullable',
                'string',
                'max:255'
            ],
            'price' => [
                'required',
                'numeric',
                'min:0'
            ],
            'duration_days' => [
                'required',
                'integer',
                'min:1'
            ],
            'discount_percent' => [
                'required',
                'numeric',
                'between:0,100'
            ],
            'bonus_minutes' => [
                'required',
                'integer',
                'min:0'
            ],
        ]);

        $membershipPlan->update($validated);

        return redirect()
            ->route('membership-plans.index')
            ->with('success', 'Plan actualizado correctamente.');
    }

    // ACTIVAR O DESACTIVAR PLAN
    public function toggleStatus(MembershipPlan $membershipPlan)
    {
        $this->authorizeAdmin();

        $membershipPlan->update([
            'active' => !$membershipPlan->active
        ]);

        return redirect()
            ->route('membership-plans.index')
            ->with(
                'success',
                $membershipPlan->active
                    ? 'Plan activado correctamente.'
                    : 'Plan desactivado correctamente.'
            );
    }
}
