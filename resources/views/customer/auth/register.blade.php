@extends('customer.auth.layout')

@section('title', 'Crear cuenta | CLAN OF GAMERS')

@section('content')

    <div class="rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Crear cuenta
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Regístrate para acceder a nuestros planes de membresía.
            </p>
        </div>

        <form action="{{ route('customer.register.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre completo
                </label>

                <input type="text" name="full_name" value="{{ old('full_name') }}" required maxlength="120"
                    autocomplete="name" placeholder="Ingresa tus nombres y apellidos"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Nombre de usuario
                </label>

                <input type="text" name="username" value="{{ old('username') }}" required maxlength="100"
                    autocomplete="username" placeholder="Ejemplo: gamer123"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">

                <p class="mt-1 text-xs text-slate-500">
                    Utiliza letras, números, guiones o guiones bajos.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Teléfono
                </label>

                <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="20" autocomplete="tel"
                    placeholder="Tu número de contacto"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Correo electrónico
                </label>

                <input type="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email"
                    placeholder="correo@ejemplo.com"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none transition focus:border-cyan-500">
            </div>


            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Contraseña
                </label>

                <div class="relative">
                    <input type="password" name="password" id="password" required minlength="8"
                        autocomplete="new-password" placeholder="Mínimo 8 caracteres"
                        class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 pr-14 text-white outline-none transition focus:border-cyan-500">

                    <button type="button" onclick="togglePassword('password', this)"
                        class="absolute inset-y-0 right-0 px-4 text-slate-400 hover:text-cyan-400"
                        aria-label="Mostrar contraseña">
                        <span>👁️</span>
                    </button>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Confirmar contraseña
                </label>

                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                        autocomplete="new-password" placeholder="Repite tu contraseña"
                        class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 pr-14 text-white outline-none transition focus:border-cyan-500">

                    <button type="button" onclick="togglePassword('password_confirmation', this)"
                        class="absolute inset-y-0 right-0 px-4 text-slate-400 hover:text-cyan-400"
                        aria-label="Mostrar contraseña">
                        <span>👁️</span>
                    </button>
                </div>
            </div>


            <button type="submit"
                class="w-full rounded-lg bg-cyan-600 px-4 py-3 font-bold text-white transition hover:bg-cyan-500">

                Crear mi cuenta

            </button>

        </form>

        <div class="mt-6 border-t border-slate-700 pt-5 text-center">

            <p class="text-sm text-slate-400">
                ¿Ya tienes una cuenta?
            </p>

            <a href="{{ route('customer.login') }}"
                class="mt-2 inline-block font-semibold text-cyan-400 hover:text-cyan-300">

                Iniciar sesión

            </a>

        </div>

    </div>

@endsection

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
