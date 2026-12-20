@extends('layouts.app')

@section('title', 'Editar asesor | CLAN OF GAMERS')

@section('content')

<div class="mx-auto max-w-3xl space-y-7 text-white">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">✏️ Editar asesor</h1>
            <p class="mt-2 text-sm text-slate-400">
                Actualiza los datos de acceso del asesor.
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="rounded-xl border border-slate-700 px-5 py-3 text-slate-300 hover:bg-slate-800">
            ← Volver
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="rounded-2xl border border-slate-700 bg-slate-900 p-6 md:p-8">

        <form action="{{ route('users.update', $user->id) }}"
              method="POST"
              class="space-y-6">

            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre completo
                </label>

                <input type="text"
                       name="full_name"
                       value="{{ old('full_name', $user->full_name) }}"
                       maxlength="120"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre de usuario
                </label>

                <input type="text"
                       name="username"
                       value="{{ old('username', $user->username) }}"
                       maxlength="60"
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">
            </div>

            <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4">
                <p class="font-semibold text-amber-400">
                    Cambio de contraseña
                </p>
                <p class="mt-1 text-sm text-slate-400">
                    La contraseña actual se conservará si dejas estos campos vacíos.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nueva contraseña
                </label>

                <input type="password"
                       name="password"
                       minlength="8"
                       autocomplete="new-password"
                       placeholder="Dejar vacío para conservar la actual"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Confirmar nueva contraseña
                </label>

                <input type="password"
                       name="password_confirmation"
                       minlength="8"
                       autocomplete="new-password"
                       placeholder="Repetir nueva contraseña"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-700 pt-6">

                <a href="{{ route('users.index') }}"
                   class="rounded-xl border border-slate-700 px-5 py-3 text-slate-300 hover:bg-slate-800">
                    Cancelar
                </a>

                <button type="submit"
                        class="rounded-xl bg-cyan-600 px-6 py-3 font-semibold text-white transition hover:bg-cyan-500">
                    Guardar cambios
                </button>

            </div>

        </form>
    </div>
</div>

@endsection
