@extends('layouts.app')

@section('title', 'Nuevo asesor | CLAN OF GAMERS')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">
                Nuevo asesor
            </h1>
            <p class="mt-2 text-slate-400">
                Registra una nueva cuenta para el personal del negocio.
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="rounded-xl border border-slate-700 px-5 py-3 text-slate-300 hover:bg-slate-800">
            ← Volver
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
            <p class="mb-2 font-semibold">Revisa los siguientes errores:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-700 bg-slate-900 p-6 md:p-8">

        <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre completo
                </label>
                <input
                    type="text"
                    name="full_name"
                    value="{{ old('full_name') }}"
                    required
                    maxlength="120"
                    placeholder="Ej. Juan Pérez"
                    class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre de usuario
                </label>
                <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    maxlength="60"
                    placeholder="Ej. juanperez"
                    class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500"
                >
                <p class="mt-2 text-xs text-slate-500">
                    Este usuario será utilizado para iniciar sesión.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Contraseña
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Mínimo 8 caracteres"
                    class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Confirmar contraseña
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Repite la contraseña"
                    class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500"
                >
            </div>

            <div class="rounded-xl border border-cyan-500/20 bg-cyan-500/5 p-4">
                <p class="font-semibold text-cyan-400">Permisos de la cuenta</p>
                <p class="mt-1 text-sm text-slate-400">
                    El usuario será registrado como asesor, con permisos limitados.
                    No tendrá acceso a la administración general.
                </p>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-700 pt-6">
                <a href="{{ route('users.index') }}"
                   class="rounded-xl border border-slate-700 px-5 py-3 text-slate-300 hover:bg-slate-800">
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-cyan-600 px-6 py-3 font-semibold text-white transition hover:bg-cyan-500">
                    + Registrar asesor
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
