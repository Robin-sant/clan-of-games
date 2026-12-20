<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    //Verificar que el usuario sea administrador
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'No tienes permiso para administrar usuarios.'
        );
    }

    //Mostrar usuarios registrados
    public function index()
    {
        $this->authorizeAdmin();

        $users = DB::table('users')
            ->orderByDesc('id')
            ->get();

        return view('users.index', compact('users'));
    }

    //Mostrar formulario para crear usuario
    public function create()
    {
        $this->authorizeAdmin();

        return view('users.create');
    }

    //Registrar un nuevo asesor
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
                'unique:users,username'
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::table('users')->insert([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'asesor',
            'active' => 1,
            'created_at' => now(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Asesor creado correctamente.');
    }

    //Mostrar formulario de edición
    public function edit(int $id)
    {
        $this->authorizeAdmin();

        $user = DB::table('users')->where('id', $id)->first();

        abort_unless($user, 404);

        return view('users.edit', compact('user'));
    }

    //Actualizar información del usuario
    public function update(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $user = DB::table('users')->where('id', $id)->first();

        abort_unless($user, 404);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'max:60',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($id, 'id'),
            ],
        ]);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'full_name' => $validated['full_name'],
                'username' => $validated['username'],
            ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    //Activar o desactivar un asesor
    public function toggleStatus(int $id)
    {
        $this->authorizeAdmin();

        $user = DB::table('users')->where('id', $id)->first();

        abort_unless($user, 404);

        if ($user->role !== 'asesor') {
            return back()->withErrors([
                'user' => 'Solo se pueden activar o desactivar cuentas de asesores.'
            ]);
        }

        DB::table('users')
            ->where('id', $id)
            ->update([
                'active' => $user->active ? 0 : 1,
            ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Estado del asesor actualizado correctamente.');
    }

    //Restablecer contraseña de un asesor
    public function resetPassword(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $user = DB::table('users')->where('id', $id)->first();

        abort_unless($user, 404);

        if ($user->role !== 'asesor') {
            return back()->withErrors([
                'user' => 'Solo se pueden restablecer contraseñas de asesores.'
            ]);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'password_hash' => Hash::make($validated['password']),
            ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Contraseña restablecida correctamente.');
    }
}
