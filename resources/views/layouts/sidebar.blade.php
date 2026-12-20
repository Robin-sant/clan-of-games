@php
    $user = auth()->user();

    $isAdmin = $user && in_array($user->role, [
        'admin',
        'administrador',
        'administrator'
    ]);

    $isAdvisor = $user && $user->role === 'asesor';

    // MENÚ DEL ADMINISTRADOR
    if ($isAdmin) {
        $menu = [
            ['route' => 'dashboard', 'label' => '🏠 Dashboard'],
            ['route' => 'machines.index', 'label' => '🖥️ Máquinas'],
            ['route' => 'customers.index', 'label' => '👥 Clientes'],
            ['route' => 'sessions.index', 'label' => '⏱️ Sesiones'],
            ['route' => 'memberships.index', 'label' => '🎟️ Consultar membresías'],
            ['route' => 'payments.index', 'label' => '💳 Pagos de membresías'],
            ['route' => 'membership-plans.index', 'label' => '📋 Planes de membresía'],
            ['route' => 'membership-requests.index', 'label' => '📝 Solicitudes'],
            ['route' => 'cash-closing.index', 'label' => '💰 Caja'],
            ['route' => 'expenses.index', 'label' => '💸 Gastos'],
            ['route' => 'reports.index', 'label' => '📊 Reportes'],
        ];
    }

    // MENÚ DEL ASESOR
    elseif ($isAdvisor) {
        $menu = [
            ['route' => 'dashboard', 'label' => '🏠 Mi panel'],
            ['route' => 'machines.index', 'label' => '🖥️ Máquinas'],
            ['route' => 'customers.index', 'label' => '👥 Clientes'],
            ['route' => 'sessions.index', 'label' => '⏱️ Mis sesiones'],
            ['route' => 'memberships.index', 'label' => '🎟️ Consultar membresías'],
            ['route' => 'cash-closing.index', 'label' => '💰 Mi caja'],
        ];
    } else {
        $menu = [];
    }

    $business = \App\Models\BusinessSetting::first();
@endphp

<aside class="
    fixed inset-y-0 left-0 z-50
    flex h-screen w-72 max-w-[85vw] flex-col
    border-r border-slate-700 bg-slate-900
    shadow-2xl
    -translate-x-full transition-transform duration-300 ease-in-out
    peer-checked:translate-x-0
    lg:translate-x-0
">

    {{-- Identidad del negocio --}}
    <div class="flex shrink-0 items-center justify-between border-b border-slate-700 p-5">

        <div class="flex min-w-0 items-center gap-3">
            @if ($business && $business->logo_path)
                <img
                    src="{{ asset('storage/' . $business->logo_path) }}"
                    alt="Logo del negocio"
                    class="h-12 w-12 shrink-0 rounded-xl object-contain"
                >
            @else
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-2xl">
                    🎮
                </div>
            @endif

            <span class="truncate text-lg font-bold text-cyan-400">
                {{ $business->business_name ?? 'CLAN OF GAMERS' }}
            </span>
        </div>

        {{-- Cerrar menú en móvil/tablet --}}
        <label
            for="sidebar-toggle"
            class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg text-xl text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
            aria-label="Cerrar menú">
            ✕
        </label>
    </div>

    {{-- Navegación --}}
    <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-3 pb-4">

        @foreach ($menu as $item)
            @if (Route::has($item['route']))
                <a
                    href="{{ route($item['route']) }}"
                    class="block rounded-lg px-4 py-3 text-sm transition
                    {{ request()->routeIs($item['route'])
                        ? 'bg-blue-950 font-semibold text-cyan-400'
                        : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach

        {{-- Configuración --}}
        @if ($isAdmin && Route::has('settings.index'))
            <a
                href="{{ route('settings.index') }}"
                class="block rounded-lg px-4 py-3 text-sm transition
                {{ request()->routeIs('settings.*', 'users.*')
                    ? 'bg-blue-950 font-semibold text-cyan-400'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}"
            >
                ⚙️ Configuración
            </a>
        @endif

        {{-- TIENDA --}}
        @if (Route::has('tienda.dashboard'))
            <a
                href="{{ route('tienda.dashboard') }}"
                class="block rounded-lg px-4 py-3 text-sm transition
                {{ request()->routeIs('tienda.*')
                    ? 'bg-blue-950 font-semibold text-cyan-400'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-cyan-400' }}"
            >
                🛒 TIENDA
            </a>
        @endif

    </nav>

</aside>
