<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CLAN OF GAMERS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-x-hidden bg-slate-950 font-sans text-white">

    {{-- Control del menú responsive --}}
    <input
        type="checkbox"
        id="sidebar-toggle"
        class="peer sr-only"
        aria-label="Abrir o cerrar menú"
    >

    {{-- Encabezado móvil --}}
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-700 bg-slate-900 px-4 shadow-lg lg:hidden">

        <div class="flex min-w-0 items-center gap-3">
            <label
                for="sidebar-toggle"
                class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-slate-800 text-2xl text-cyan-400 hover:bg-slate-700"
                aria-label="Abrir menú">
                ☰
            </label>

            <span class="truncate text-base font-bold text-cyan-400">
                CLAN OF GAMERS
            </span>
        </div>

        <span class="text-xs text-slate-400">
            {{ auth()->user()->full_name ?? 'Usuario' }}
        </span>
    </header>

    {{-- Menú lateral --}}
    @include('layouts.sidebar')

    {{-- Fondo oscuro al abrir el menú en móvil/tablet --}}
    <label
        for="sidebar-toggle"
        class="fixed inset-0 z-40 hidden cursor-pointer bg-black/60 peer-checked:block lg:!hidden"
        aria-label="Cerrar menú">
    </label>

    {{-- Contenido principal --}}
    <main class="min-h-[calc(100vh-4rem)] min-w-0 p-3 sm:p-5 md:p-6 lg:ml-72 lg:p-8">

        <div class="mx-auto w-full max-w-[1800px]">
            @yield('content')
        </div>

    </main>

</body>
</html>
