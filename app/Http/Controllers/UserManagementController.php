<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Verificar que solamente el administrador pueda ingresar.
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
     * Mostrar asesores registrados.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $users = DB::table('users')
            ->where('role', 'asesor')
            ->orderBy('full_name')
            ->get();

        return view('users.index', compact('users'));
    }
    /**
     * Mostrar formulario para registrar un asesor.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('settings.users.create');
    }
    /**
     * Mostrar formulario para editar un asesor.
     */
    public function edit(int $id)
    {
        $this->authorizeAdmin();

        $advisor = DB::table('users')
            ->where('id', $id)
            ->where('role', 'asesor')
            ->first();

        abort_unless($advisor, 404, 'Asesor no encontrado.');

        return view('settings.users.edit', compact('advisor'));
    }

    /**
     * Registrar un nuevo asesor.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'max:60',
                'alpha_dash',
                'unique:users,username',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::table('users')->insert([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'asesor',
            'active' => 1,
        ]);

        return redirect()
            ->route('settings.users.index')
            ->with('success', 'Asesor registrado correctamente.');
    }

    /**
     * Actualizar los datos de un asesor.
     */
    public function update(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $advisor = DB::table('users')
            ->where('id', $id)
            ->where('role', 'asesor')
            ->first();

        abort_unless($advisor, 404, 'Asesor no encontrado.');

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'max:60',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = [
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
        ];

        if (!empty($validated['password'])) {
            $data['password_hash'] = Hash::make($validated['password']);
        }

        DB::table('users')
            ->where('id', $id)
            ->where('role', 'asesor')
            ->update($data);

        return redirect()
            ->route('settings.users.index')
            ->with('success', 'Datos del asesor actualizados correctamente.');
    }

    /**
     * Activar o desactivar un asesor.
     */
    public function toggleStatus(int $id)
    {
        $this->authorizeAdmin();

        $advisor = DB::table('users')
            ->where('id', $id)
            ->where('role', 'asesor')
            ->first();

        abort_unless($advisor, 404, 'Asesor no encontrado.');

        DB::table('users')
            ->where('id', $id)
            ->where('role', 'asesor')
            ->update([
                'active' => $advisor->active ? 0 : 1,
            ]);

        return redirect()
            ->route('settings.users.index')
            ->with(
                'success',
                $advisor->active
                    ? 'Asesor desactivado correctamente.'
                    : 'Asesor activado correctamente.'
            );
    }
}
