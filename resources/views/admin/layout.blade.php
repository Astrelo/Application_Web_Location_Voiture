<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#C8A97E', 'gold-lt': '#E8D5B5',
                        dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE',
                    },
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans:  ['Jost', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #1A1A18; }
        ::-webkit-scrollbar-thumb { background: #C8A97E40; border-radius: 4px; }
        .nav-item { transition: all 0.2s ease; }
        .nav-item:hover, .nav-item.active { background: rgba(200,169,126,0.12); color: #C8A97E; }
        .widget-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 20px; transition: all 0.2s; }
        .widget-card:hover { background: rgba(255,255,255,0.06); border-color: rgba(200,169,126,0.2); }

        /* Light mode */
        body.light { background: #f3f4f6; color: #111827; }
        body.light .admin-sidebar { background: #1a1a18; }
        body.light .admin-topbar { background: rgba(255,255,255,0.9); border-color: rgba(0,0,0,0.08); }
        body.light .admin-main { background: #f3f4f6; }
        body.light .widget-card { background: rgba(255,255,255,0.9); border-color: rgba(0,0,0,0.08); color: #111827; }
        body.light .widget-card:hover { border-color: rgba(200,169,126,0.4); }
        body.light .text-cream { color: #111827; }
        body.light .text-cream\/40, body.light .text-cream\/50, body.light .text-cream\/30 { color: #6b7280; }
        body.light .border-white\/5, body.light .border-white\/10 { border-color: rgba(0,0,0,0.08); }
        body.light .bg-white\/5 { background: rgba(0,0,0,0.04); }
        body.light .notif-panel, body.light .profile-panel, body.light .search-modal-box { background: #fff; border-color: rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-dark font-sans min-h-screen flex transition-colors duration-300" id="adminBody">

    {{-- ══ SIDEBAR ══ --}}
    <aside class="admin-sidebar w-[64px] min-h-screen bg-[#111110] flex flex-col items-center py-5 gap-6 fixed left-0 top-0 z-50 border-r border-white/5">
        <div class="w-10 h-10 rounded-xl bg-gold/20 flex items-center justify-center mb-2">
            <span class="font-serif text-gold text-sm font-semibold">R</span>
        </div>
        <nav class="flex flex-col gap-2 flex-1">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               title="Dashboard">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="14" y="3" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="3" y="14" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-width="1.5"/></svg>
            </a>
            <a href="{{ route('admin.cars.index') }}"
               class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}"
               title="Vehicles">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 1h6l2-1zM3 10h10M13 7l4 1 3 4v4h-4"/></svg>
            </a>
            <a href="{{ route('admin.rentals.index') }}"
               class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.rentals.*') ? 'active' : '' }}"
               title="Rentals">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 12h6M9 16h4"/></svg>
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               title="Users">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </a>

            <a href="{{ route('admin.promo-codes.index') }}"
   class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.promo-codes.*') ? 'active' : '' }}"
   title="Promo Codes">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
    </svg>
</a>
<a href="{{ route('admin.stats.index') }}"
   class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.stats.*') ? 'active' : '' }}"
   title="Statistics">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
    </svg>
</a>
<a href="{{ route('admin.logs.index') }}"
   class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/40 {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}"
   title="Logs">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-item w-10 h-10 rounded-xl flex items-center justify-center text-cream/30 hover:text-red-400" title="Logout">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </button>
        </form>
    </aside>

    {{-- ══ MAIN ══ --}}
    <div class="admin-main flex-1 ml-[64px] flex flex-col min-h-screen overflow-y-auto">

        {{-- TOPBAR --}}
        <header class="admin-topbar h-[62px] bg-dark2/80 backdrop-blur sticky top-0 z-40 border-b border-white/5 flex items-center justify-between px-6">
            <div class="flex items-center gap-4">
                {{-- Search trigger --}}
                <div class="flex items-center gap-2 bg-white/5 rounded-full px-4 py-2 border border-white/10 cursor-pointer hover:border-gold/30 transition-colors"
                     onclick="openAdminSearch()">
                    <svg class="w-3.5 h-3.5 text-cream/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="text-cream/30 text-xs">Search cars, rentals, users...</span>
                    <span class="hidden sm:inline text-cream/20 text-[10px] ml-2 border border-white/10 rounded px-1.5 py-0.5">⌘K</span>
                </div>
                <nav class="hidden sm:flex items-center gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-cream/50 text-xs hover:text-gold transition-colors">Control panel</a>
                    <a href="{{ route('admin.cars.create') }}" class="text-cream/50 text-xs hover:text-gold transition-colors">Add vehicle</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                {{-- Light/Dark --}}
                <div class="flex items-center gap-1 bg-white/5 rounded-full px-1 py-1 border border-white/10">
                    <button onclick="setAdminTheme('light')" id="adminBtnLight"
                            class="px-3 py-1 rounded-full text-xs text-cream/40 transition-all">Light</button>
                    <button onclick="setAdminTheme('dark')"  id="adminBtnDark"
                            class="px-3 py-1 rounded-full bg-white/10 text-xs text-cream transition-all">Dark</button>
                </div>

                {{-- Notifications --}}
                <div class="relative">
                    <button onclick="toggleAdminNotif()" id="adminNotifBtn"
                            class="relative w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:border-gold/40 transition-colors">
                        <svg class="w-4 h-4 text-cream/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @php $pendingCount = \App\Models\Rental::where('status','pending')->count(); @endphp
                        @if($pendingCount > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-gold rounded-full flex items-center justify-center text-[9px] text-dark font-bold">{{ $pendingCount }}</span>
                        @endif
                    </button>
                    <div id="adminNotifPanel" class="notif-panel hidden absolute right-0 top-11 w-80 bg-dark2 border border-white/10 rounded-2xl shadow-2xl z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                            <p class="text-cream text-xs font-medium">Notifications</p>
                            @if($pendingCount > 0)
                            <span class="px-2 py-0.5 rounded-full bg-gold/20 text-gold text-[10px]">{{ $pendingCount }} pending</span>
                            @endif
                        </div>
                        @php $latestRentals = \App\Models\Rental::with(['user','car'])->latest()->take(5)->get(); @endphp
                        @forelse($latestRentals as $nr)
                        <a href="{{ route('admin.rentals.show', $nr) }}"
                           class="flex items-center gap-3 px-4 py-3 border-b border-white/5 hover:bg-white/5 transition-colors">
                            <img src="{{ $nr->car->image }}" class="w-9 h-6 rounded-md object-cover shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-cream text-xs truncate">{{ $nr->user->name }} → {{ $nr->car->full_name }}</p>
                                <p class="text-cream/40 text-[10px]">{{ ucfirst($nr->status) }} · {{ $nr->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="w-2 h-2 rounded-full shrink-0
                                {{ $nr->status === 'pending' ? 'bg-yellow-400' : '' }}
                                {{ $nr->status === 'confirmed' ? 'bg-green-400' : '' }}
                                {{ $nr->status === 'cancelled' ? 'bg-red-400' : '' }}
                                {{ $nr->status === 'completed' ? 'bg-white/30' : '' }}
                                {{ $nr->status === 'active' ? 'bg-blue-400' : '' }}">
                            </span>
                        </a>
                        @empty
                        <div class="px-4 py-6 text-center text-cream/30 text-xs">No recent activity</div>
                        @endforelse
                        <a href="{{ route('admin.rentals.index') }}"
                           class="block px-4 py-3 text-center text-gold text-xs hover:bg-white/5 transition-colors">
                            View all rentals →
                        </a>
                    </div>
                </div>

                {{-- Profile --}}
                <div class="relative">
                    <button onclick="toggleAdminProfile()" id="adminProfileBtn"
                            class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                        <div class="w-9 h-9 rounded-full bg-gold/20 border border-gold/30 flex items-center justify-center">
                            <span class="text-gold text-sm font-medium">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-cream text-xs">{{ Auth::user()->name }}</p>
                            <p class="text-cream/40 text-[10px]">{{ ucfirst(Auth::user()->role) }} · {{ now()->format('d M') }}</p>
                        </div>
                    </button>
                    <div id="adminProfilePanel" class="profile-panel hidden absolute right-0 top-11 w-52 bg-dark2 border border-white/10 rounded-2xl shadow-2xl z-50 overflow-hidden">
                        {{-- Profile header --}}
                        <div class="px-4 py-3 border-b border-white/10 bg-white/5">
                            <p class="text-cream text-xs font-medium">{{ Auth::user()->name }}</p>
                            <p class="text-cream/40 text-[10px] truncate">{{ Auth::user()->email }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-gold/20 text-gold text-[9px] uppercase tracking-wider">{{ Auth::user()->role }}</span>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-cream/70 text-xs hover:bg-white/5 hover:text-gold transition-colors border-b border-white/5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="14" y="3" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="3" y="14" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-width="1.5"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-cream/70 text-xs hover:bg-white/5 hover:text-gold transition-colors border-b border-white/5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Manage Users
                        </a>
                        <a href="{{ route('home') }}" class="flex items-center gap-2 px-4 py-2.5 text-cream/70 text-xs hover:bg-white/5 hover:text-gold transition-colors border-b border-white/5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            View Site
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full flex items-center gap-2 px-4 py-2.5 text-red-400/70 text-xs hover:bg-red-500/10 hover:text-red-400 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- SEARCH MODAL --}}
        <div id="adminSearchModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur z-[100] flex items-start justify-center pt-20">
            <div class="search-modal-box w-full max-w-xl mx-4 bg-dark2 rounded-2xl border border-white/10 overflow-hidden shadow-2xl">
                <div class="flex items-center gap-3 px-5 py-4 border-b border-white/10">
                    <svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="adminSearchInput"
                           placeholder="Search cars, rentals, users..."
                           class="flex-1 bg-transparent text-cream text-sm outline-none placeholder-cream/30">
                    <button onclick="closeAdminSearch()" class="text-cream/30 hover:text-cream text-xs border border-white/10 rounded px-1.5 py-0.5">ESC</button>
                </div>
                <div id="adminSearchResults" class="max-h-80 overflow-y-auto p-2">
                    <div class="px-3 py-2">
                        <p class="text-cream/30 text-[10px] tracking-widest uppercase mb-2">Quick Links</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.cars.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors text-cream/70 text-xs">
                                <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                                Add new vehicle
                            </a>
                            <a href="{{ route('admin.rentals.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors text-cream/70 text-xs">
                                <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                                View all rentals
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors text-cream/70 text-xs">
                                <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7"/></svg>
                                Manage users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <main class="flex-1 p-6">
            @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-5 flex items-center gap-3">
                <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <p class="text-green-400 text-sm">{{ session('success') }}</p>
            </div>
            @endif
            @if(session('info'))
            <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl p-4 mb-5 text-blue-400 text-sm">{{ session('info') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
    @php
    $searchCars = \App\Models\Car::all([
        'id',
        'brand',
        'model',
        'image',
        'price_per_day',
        'category'
    ]);

    $searchUsers = \App\Models\User::where('role', 'client')
        ->get([
            'id',
            'name',
            'email'
        ]);

    $searchRentals = \App\Models\Rental::with([
            'car:id,brand,model',
            'user:id,name'
        ])
        ->latest()
        ->take(20)
        ->get();
@endphp

    <script>
    // ══ THEME ══
    function setAdminTheme(t) {
        localStorage.setItem('adminTheme', t);
        const body = document.getElementById('adminBody');
        body.className = body.className.replace(/\blight\b/, '').trim();
        if (t === 'light') body.classList.add('light');

        const btnL = document.getElementById('adminBtnLight');
        const btnD = document.getElementById('adminBtnDark');
        if (t === 'light') {
            btnL.className = 'px-3 py-1 rounded-full bg-white/10 text-xs text-dark transition-all';
            btnD.className = 'px-3 py-1 rounded-full text-xs text-cream/40 transition-all';
        } else {
            btnD.className = 'px-3 py-1 rounded-full bg-white/10 text-xs text-cream transition-all';
            btnL.className = 'px-3 py-1 rounded-full text-xs text-cream/40 transition-all';
        }
    }
    // Apply saved theme on load
    const savedTheme = localStorage.getItem('adminTheme') || 'dark';
    setAdminTheme(savedTheme);

    // ══ DROPDOWNS ══
    function toggleAdminNotif() {
        document.getElementById('adminNotifPanel').classList.toggle('hidden');
        document.getElementById('adminProfilePanel').classList.add('hidden');
    }
    function toggleAdminProfile() {
        document.getElementById('adminProfilePanel').classList.toggle('hidden');
        document.getElementById('adminNotifPanel').classList.add('hidden');
    }
    document.addEventListener('click', e => {
        if (!e.target.closest('#adminNotifPanel') && !e.target.closest('#adminNotifBtn'))
            document.getElementById('adminNotifPanel').classList.add('hidden');
        if (!e.target.closest('#adminProfilePanel') && !e.target.closest('#adminProfileBtn'))
            document.getElementById('adminProfilePanel').classList.add('hidden');
        if (!e.target.closest('#adminSearchModal') && !e.target.closest('[onclick="openAdminSearch()"]'))
            document.getElementById('adminSearchModal').classList.add('hidden');
    });

    // ══ SEARCH ══
    function openAdminSearch() {
        document.getElementById('adminSearchModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('adminSearchInput').focus(), 50);
    }
    function closeAdminSearch() {
        document.getElementById('adminSearchModal').classList.add('hidden');
        document.getElementById('adminSearchInput').value = '';
        resetSearchResults();
    }
    function resetSearchResults() {
        document.getElementById('adminSearchResults').innerHTML = `
            <div class="px-3 py-2">
                <p class="text-cream/30 text-[10px] tracking-widest uppercase mb-2">Quick Links</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.cars.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors text-cream/70 text-xs">
                        <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                        Add new vehicle
                    </a>
                </div>
            </div>`;
    }

    // Keyboard shortcut
    document.addEventListener('keydown', e => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') { e.preventDefault(); openAdminSearch(); }
        if (e.key === 'Escape') closeAdminSearch();
    });

    // Live search
    document.getElementById('adminSearchInput').addEventListener('input', async function() {
        const q = this.value.trim();
        const resultsEl = document.getElementById('adminSearchResults');
        if (!q || q.length < 2) { resetSearchResults(); return; }

        resultsEl.innerHTML = '<div class="px-5 py-4 text-center text-cream/30 text-xs">Searching...</div>';

        // Search dans les données injectées depuis PHP
        const cars = @json($searchCars);
        const users = @json($searchUsers);
        const rentals = @json($searchRentals);

        const ql = q.toLowerCase();
        const filteredCars    = cars.filter(c => (c.brand + ' ' + c.model).toLowerCase().includes(ql));
        const filteredUsers   = users.filter(u => (u.name + ' ' + u.email).toLowerCase().includes(ql));
        const filteredRentals = rentals.filter(r => r.car && (r.car.brand + ' ' + r.car.model + ' ' + (r.user?.name || '')).toLowerCase().includes(ql));

        let html = '';

        if (filteredCars.length) {
            html += `<div class="px-3 pt-3 pb-1"><p class="text-cream/30 text-[10px] tracking-widest uppercase mb-1">Vehicles</p></div>`;
            html += filteredCars.slice(0,4).map(c => `
                <a href="/admin/cars/${c.id}/edit" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors mx-2">
                    <img src="${c.image}" class="w-10 h-7 rounded-md object-cover shrink-0">
                    <div>
                        <p class="text-cream text-xs">${c.brand} ${c.model}</p>
                        <p class="text-gold text-[10px]">$${c.price_per_day}/day · ${c.category}</p>
                    </div>
                </a>`).join('');
        }

        if (filteredUsers.length) {
            html += `<div class="px-3 pt-3 pb-1"><p class="text-cream/30 text-[10px] tracking-widest uppercase mb-1">Users</p></div>`;
            html += filteredUsers.slice(0,3).map(u => `
                <a href="/admin/users" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors mx-2">
                    <div class="w-7 h-7 rounded-full bg-gold/20 flex items-center justify-center shrink-0">
                        <span class="text-gold text-[10px]">${u.name[0].toUpperCase()}</span>
                    </div>
                    <div>
                        <p class="text-cream text-xs">${u.name}</p>
                        <p class="text-cream/40 text-[10px]">${u.email}</p>
                    </div>
                </a>`).join('');
        }

        if (filteredRentals.length) {
            html += `<div class="px-3 pt-3 pb-1"><p class="text-cream/30 text-[10px] tracking-widest uppercase mb-1">Rentals</p></div>`;
            html += filteredRentals.slice(0,3).map(r => `
                <a href="/admin/rentals/${r.id}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition-colors mx-2">
                    <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center shrink-0 text-cream/50 text-xs">#${r.id}</div>
                    <div>
                        <p class="text-cream text-xs">${r.user?.name || ''} → ${r.car?.brand || ''} ${r.car?.model || ''}</p>
                        <p class="text-cream/40 text-[10px]">${r.status} · $${r.total_price}</p>
                    </div>
                </a>`).join('');
        }

        if (!html) {
            html = '<div class="px-5 py-8 text-center text-cream/30 text-sm">No results for "' + q + '"</div>';
        }

        resultsEl.innerHTML = `<div class="pb-2">${html}</div>`;
    });
    </script>
</body>
</html>