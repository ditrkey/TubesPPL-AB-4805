<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiagaKampus — Sistem Mitigasi Banjir Tel-U')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 flex min-h-screen">

    <!-- Sidebar Navigasi Web Portal -->
    <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col justify-between shrink-0">
        <div>
            <div class="p-5 border-b border-slate-800">
                <div class="flex items-center gap-2.5">
                    <span class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="font-extrabold text-lg text-white tracking-tight">SiagaKampus</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Web Portal Mitigasi Tel-U</p>
            </div>

            <nav class="p-3 space-y-1 text-sm">
                <p class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                    <span>📊</span> Dashboard & Peta Spasial
                </a>
                <a href="{{ route('edukasi.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('edukasi.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                    <span>📘</span> Edukasi & SOP Mitigasi
                </a>

                @if(auth()->user()?->hasAnyRole(['admin', 'superadmin']))
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Operasional Admin</p>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.reports.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                        <span>📋</span> Verifikasi Laporan (PBI-05)
                    </a>
                    <a href="{{ route('admin.assignments.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.assignments.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                        <span>🚑</span> Penugasan Lapangan
                    </a>
                    <a href="{{ route('admin.zones.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.zones.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                        <span>🗺️</span> Editor Zona Rawan
                    </a>
                    <a href="{{ route('admin.inventories.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.inventories.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                        <span>🧰</span> Inventaris Alat Bencana
                    </a>
                    <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.audit-logs.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                        <span>🛡️</span> System Audit Log (PBI-10)
                    </a>
                @endif

                @if(auth()->user()?->hasRole('superadmin'))
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Superadmin</p>
                    <a href="{{ route('superadmin.users.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('superadmin.users.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                        <span>🔐</span> Manajemen Role (PBI-03)
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800 text-xs">
            <p class="font-bold text-white truncate">{{ Auth::user()->name }}</p>
            <p class="text-slate-400 uppercase text-[10px] mt-0.5">Role: {{ Auth::user()->role }}</p>
            <div class="flex gap-3 mt-3">
                <a href="{{ route('profile.edit') }}" class="text-sky-400 hover:underline">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-rose-400 hover:underline">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
            <h1 class="font-bold text-lg text-slate-800">@yield('header', 'Dashboard')</h1>
            <span class="text-xs text-slate-500">Telkom University Bandung • {{ now()->format('d M Y') }}</span>
        </header>

        <main class="p-6 flex-1 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl text-sm shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl text-sm shadow-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('sos_sent'))
                <div class="bg-rose-600 text-white p-4 rounded-xl text-sm font-bold shadow-lg">
                    🚨 {{ session('sos_sent') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>