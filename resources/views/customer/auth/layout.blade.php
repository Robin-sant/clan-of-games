<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CLAN OF GAMERS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <main class="flex min-h-screen items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <div class="mb-8 text-center">
                <div class="mb-3 text-5xl">🎮</div>

                <h1 class="text-3xl font-black tracking-wide text-cyan-400">
                    CLAN OF GAMERS
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Tu experiencia gamer comienza aquí
                </p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-lg border border-emerald-700 bg-emerald-950/50 p-3 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-700 bg-red-950/50 p-3 text-sm text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <p class="mt-8 text-center text-xs text-slate-500">
                © {{ date('Y') }} CLAN OF GAMERS. Todos los derechos reservados.
            </p>

        </div>

    </main>

</body>
</html>
