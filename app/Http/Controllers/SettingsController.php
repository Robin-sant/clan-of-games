<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Mostrar el panel principal de configuración.
     */
    public function index()
    {
        // Acceso exclusivo para administradores.
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Acceso exclusivo para administradores.'
        );

        return view('settings.index');
    }
}
