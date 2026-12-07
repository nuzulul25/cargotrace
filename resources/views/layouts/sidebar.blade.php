
<style>
.menu-active {
    background: linear-gradient(110deg, #3478f6, #7650f5);
    color: white;
    box-shadow: 0 5px 14px rgba(83, 99, 245, .22);
}

.menu-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 12px;
    transition: all .25s ease;
}

.menu-link:not(.menu-active):hover {
    background: linear-gradient(110deg, #eff6ff, #f5f3ff);
    color: #3478f6;
    transform: translateX(3px);
}

.menu-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 17px;
    transition: all .25s ease;
}

.menu-active .menu-icon {
    background: rgba(255, 255, 255, .20);
    box-shadow: 0 2px 7px rgba(255, 255, 255, .12);
}

.menu-icon-blue { background: #eff6ff; }
.menu-icon-violet { background: #f3e8ff; }
.menu-icon-cyan { background: #ecfeff; }
.menu-icon-orange { background: #fff7ed; }
.menu-icon-green { background: #ecfdf5; }

.menu-link:not(.menu-active):hover .menu-icon {
    transform: scale(1.08);
}

.notification-badge {
    margin-left: auto;
    min-width: 21px;
    height: 21px;
    padding: 0 6px;
    border-radius: 999px;
    background: #ef4444;
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 800;
}
</style>

<aside class="w-64 shrink-0 bg-white border-r border-slate-100 flex flex-col justify-between min-h-screen hidden md:flex">

    <div>
        <div class="px-6 py-7 flex items-center gap-3 border-b border-slate-100">
            <div class="w-11 h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-blue-200">
                📦
            </div>

            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900">
                    Cargo<span class="text-blue-600">Trace</span>
                </h1>

                <p class="text-[10px] text-slate-400 tracking-widest uppercase">
                    Sistem Manajemen Logistik
                </p>
            </div>
        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="menu-link {{ request()->routeIs('dashboard') ? 'menu-active' : 'text-slate-600' }} text-sm font-semibold">
                <span class="menu-icon menu-icon-blue">🏠</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('shipments.index') }}"
               class="menu-link {{ request()->routeIs('shipments.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">
                <span class="menu-icon menu-icon-blue">📦</span>
                <span>Shipments</span>
            </a>

            <a href="{{ route('tracking.index') }}"
               class="menu-link {{ request()->routeIs('tracking.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">
                <span class="menu-icon menu-icon-cyan">📍</span>
                <span>Tracking</span>
            </a>

            <a href="{{ route('exceptions.index') }}"
               class="menu-link {{ request()->routeIs('exceptions.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">
                <span class="menu-icon menu-icon-orange">⚠️</span>
                <span>Shipment Issues</span>
            </a>

            {{-- NOTIFICATIONS: SEMUA ROLE --}}
            <a href="{{ route('notifications.index') }}"
               class="menu-link {{ request()->routeIs('notifications.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                <span class="menu-icon menu-icon-violet">🔔</span>

                <span>Notifications</span>

                @php
                    $unreadNotificationsCount = auth()->user()
                        ->cargoNotifications()
                        ->whereNull('read_at')
                        ->count();
                @endphp

                @if($unreadNotificationsCount > 0)
                    <span class="notification-badge">
                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                    </span>
                @endif

            </a>

            {{-- MENU KHUSUS ADMIN --}}
            @if(auth()->user()->hasRole('admin'))

                <a href="{{ route('carriers.index') }}"
                   class="menu-link {{ request()->routeIs('carriers.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">
                    <span class="menu-icon menu-icon-green">🚚</span>
                    <span>Couriers</span>
                </a>

                <a href="{{ route('reports.index') }}"
                   class="menu-link {{ request()->routeIs('reports.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">
                    <span class="menu-icon menu-icon-violet">📊</span>
                    <span>Reports</span>
                </a>

                <a href="{{ route('audit-logs.index') }}"
                   class="menu-link {{ request()->routeIs('audit-logs.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">
                    <span class="menu-icon menu-icon-violet">📋</span>
                    <span>Audit Logs</span>
                </a>

            @endif

        </nav>
    </div>

    {{-- USER PROFILE DAN LOGOUT --}}
    <div class="p-4 border-t border-slate-100">

        <div class="flex items-center gap-3 px-2 py-3 mb-2">

            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-violet-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-100">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-sm font-bold text-slate-800 truncate">
                    {{ auth()->user()->name ?? 'Pengguna' }}
                </p>

                <p class="text-xs text-violet-500 font-semibold">
                    {{ ucfirst(auth()->user()->role ?? 'Pengguna') }}
                </p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition">
                🚪 <span>Logout</span>
            </button>
        </form>

    </div>
</aside>
