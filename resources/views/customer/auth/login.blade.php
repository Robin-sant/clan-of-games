@extends('customer.auth.layout')

@section('title', 'Iniciar sesión | CLAN OF GAMERS')

@section('content')

    <div class="rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">

        <div class="mb-6 text-center">

            <div class="mb-3 text-4xl">👾</div>

            <h2 class="text-2xl font-bold text-white">
                Bienvenido de nuevo
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Ingresa a tu cuenta de jugador.
            </p>

        </div>

        <form action="{{ route('customer.login.store') }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre de usuario
                </label>

                <input type="text" name="username" value="{{ old('username') }}" required autocomplete="username"
                    placeholder="Ingresa tu usuario"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">
            </div>


            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Contraseña
                </label>

                <div class="relative">
                    <input type="password" name="password" id="login_password" required autocomplete="current-password"
                        placeholder="Ingresa tu contraseña"
                        class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 pr-14 text-white outline-none transition focus:border-cyan-500">

                    <button type="button" onclick="togglePassword('login_password', this)"
                        class="absolute inset-y-0 right-0 px-4 text-slate-400 hover:text-cyan-400"
                        aria-label="Mostrar contraseña">
                        <span>👁️</span>
                    </button>
                </div>
            </div>

            <script>
                function togglePassword(inputId, button) {
                    const input = document.getElementById(inputId);

                    if (input.type === 'password') {
                        input.type = 'text';
                        button.innerHTML = '<span>🙈</span>';
                        button.setAttribute('aria-label', 'Ocultar contraseña');
                    } else {
                        input.type = 'password';
                        button.innerHTML = '<span>👁️</span>';
                        button.setAttribute('aria-label', 'Mostrar contraseña');
                    }
                }
            </script>


            <button type="submit"
                class="w-full rounded-lg bg-cyan-600 px-4 py-3 font-bold text-white transition hover:bg-cyan-500">

                Iniciar sesión

            </button>

        </form>

        <div class="mt-6 border-t border-slate-700 pt-5 text-center">

            <p class="text-sm text-slate-400">
                ¿Todavía no tienes una cuenta?
            </p>

            <a href="{{ route('customer.register') }}"
                class="mt-2 inline-block font-semibold text-cyan-400 hover:text-cyan-300">

                Crear una cuenta gratis

            </a>

        </div>

    </div>

@endsection
