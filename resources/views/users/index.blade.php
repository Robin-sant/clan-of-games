@extends('layouts.app')

@section('title', 'Usuarios y permisos | CLAN OF GAMERS')

@section('content')

<div class="w-full space-y-7">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold">👥 Usuarios y permisos</h1>
            <p class="mt-2 text-sm text-slate-400">
                Administra las cuentas de los asesores del negocio.
            </p>
        </div>

        <a href="{{ route('settings.users.create') }}"
           class="rounded-lg bg-cyan-600 px-5 py-3 text-center font-semibold text-white transition hover:bg-cyan-500">
            + Nuevo asesor
        </a>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="rounded-lg border border-emerald-700 bg-emerald-900/30 p-4 text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-700 bg-red-900/30 p-4 text-red-400">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- RESUMEN --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Usuarios registrados</p>
            <p class="mt-3 text-3xl font-bold text-cyan-400">
                {{ $users->count() }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Asesores activos</p>
            <p class="mt-3 text-3xl font-bold text-emerald-400">
                {{ $users->where('role', 'asesor')->where('active', 1)->count() }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-700 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Asesores inactivos</p>
            <p class="mt-3 text-3xl font-bold text-rose-400">
                {{ $users->where('role', 'asesor')->where('active', 0)->count() }}
            </p>
        </div>

    </div>

    {{-- TABLA DE USUARIOS --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900">

        <div class="border-b border-slate-700 p-5">
            <h2 class="text-lg font-semibold">Listado de usuarios</h2>
            <p class="mt-1 text-sm text-slate-400">
                Las cuentas de administrador están protegidas.
            </p>

            <input
                type="text"
                id="searchUsers"
                placeholder="Buscar por nombre o usuario..."
                class="mt-4 w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-800 text-slate-300">
                    <tr>
                        <th class="p-4">Usuario</th>
                        <th class="p-4">Nombre completo</th>
                        <th class="p-4">Rol</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>

                <tbody id="usersTable" class="divide-y divide-slate-800">

                    @forelse($users as $user)
                        <tr class="user-row hover:bg-slate-800/70">

                            <td class="p-4 font-medium text-cyan-400">
                                {{ $user->username }}
                            </td>

                            <td class="p-4">
                                {{ $user->full_name }}
                            </td>

                            <td class="p-4">
                                @if($user->role === 'admin')
                                    <span class="rounded-full bg-purple-900/40 px-3 py-1 text-purple-300">
                                        Administrador
                                    </span>
                                @else
                                    <span class="rounded-full bg-blue-900/40 px-3 py-1 text-blue-300">
                                        Asesor
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                @if($user->active)
                                    <span class="rounded-full bg-emerald-900/40 px-3 py-1 text-emerald-400">
                                        Activo
                                    </span>
                                @else
                                    <span class="rounded-full bg-rose-900/40 px-3 py-1 text-rose-400">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                @if($user->role === 'asesor')

                                    <div class="flex flex-wrap gap-2">

                                        <a href="{{ route('settings.users.edit', $user->id) }}"
                                           class="rounded-md bg-blue-900/50 px-3 py-2 text-blue-300 hover:bg-blue-800">
                                            Editar
                                        </a>

                                        <form action="{{ route('settings.users.toggle-status', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Confirmas cambiar el estado de este asesor?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="rounded-md px-3 py-2 {{ $user->active ? 'bg-rose-900/50 text-rose-300 hover:bg-rose-800' : 'bg-emerald-900/50 text-emerald-300 hover:bg-emerald-800' }}">
                                                {{ $user->active ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>

                                    </div>

                                @else
                                    <span class="text-xs text-slate-500">
                                        Cuenta protegida
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    document.getElementById('searchUsers').addEventListener('input', function () {
        const search = this.value.toLowerCase();

        document.querySelectorAll('.user-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search)
                ? ''
                : 'none';
        });
    });
</script>

@endsection
