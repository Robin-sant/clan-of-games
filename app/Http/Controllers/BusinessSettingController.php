<?php

namespace App\Http\Controllers;

use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BusinessSettingController extends Controller
{
    /**
     * Verificar acceso exclusivo del administrador.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'No tienes permiso para acceder a esta sección.'
        );
    }

    /**
     * Mostrar configuración del negocio.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $business = BusinessSetting::first();

        return view('settings.business.index', compact('business'));
    }

    /**
     * Guardar o actualizar los datos del negocio.
     */
    public function update(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'business_name' => [
                'required',
                'string',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $business = BusinessSetting::first();

        if (!$business) {
            $business = new BusinessSetting();
        }

        $business->business_name = $validated['business_name'];
        $business->phone = $validated['phone'] ?? null;
        $business->address = $validated['address'] ?? null;

        if ($request->hasFile('logo')) {

            $oldLogo = $business->logo_path;

            $business->logo_path = $request->file('logo')
                ->store('business', 'public');

            $business->save();

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

        } else {
            $business->save();
        }

        return redirect()
            ->route('business-settings.index')
            ->with('success', 'Los datos del negocio se actualizaron correctamente.');
    }
}
