<!DOCTYPE html>
<html lang="en" id="clientDashboard">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } }
        }
    </script>
    <style>
        .widget { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 20px; transition: all 0.2s; }
        .widget:hover { background: rgba(255,255,255,0.06); border-color: rgba(200,169,126,0.2); }
        .light .widget { background: rgba(0,0,0,0.03); border-color: rgba(0,0,0,0.08); }
        .light .widget:hover { border-color: rgba(200,169,126,0.4); }
        ::-webkit-scrollbar { width: 4px; } ::-webkit-scrollbar-thumb { background: #C8A97E40; border-radius: 4px; }
    </style>
</head>
<body class="bg-[#0D0D0D] text-[#F5F2EE] font-sans min-h-screen transition-colors duration-300" id="bodyEl">

    {{-- TOPBAR --}}
    <header class="h-[62px] bg-[#1A1A18]/80 backdrop-blur sticky top-0 z-40 border-b border-white/5 flex items-center justify-between px-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('home') }}" class="font-serif font-light text-xl tracking-[.2em] uppercase text-[#F5F2EE]">renc</a>
            <div class="hidden sm:flex items-center gap-1 bg-white/5 rounded-full px-3 py-1.5 border border-white/10 cursor-pointer" onclick="document.getElementById('searchModal').classList.remove('hidden')">
                <svg class="w-3.5 h-3.5 text-[#F5F2EE]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="text-[#F5F2EE]/30 text-xs ml-1">Search cars...</span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            {{-- Light/Dark --}}
            <div class="flex items-center gap-1 bg-white/5 rounded-full px-1 py-1 border border-white/10">
                <button onclick="setTheme('light')" id="btnLight" class="px-3 py-1 rounded-full text-xs text-[#F5F2EE]/40 transition-all">Light</button>
                <button onclick="setTheme('dark')"  id="btnDark"  class="px-3 py-1 rounded-full bg-white/10 text-xs text-[#F5F2EE] transition-all">Dark</button>
            </div>
            {{-- Notifications --}}
            <div class="relative">
                <button onclick="toggleNotif()" class="relative w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:border-[#C8A97E]/40 transition-colors">
                    <svg class="w-4 h-4 text-[#F5F2EE]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if(auth()->user()->rentals()->where('status','pending')->count() > 0)
                    <span class="absolute top-1 right-1 w-2 h-2 bg-[#C8A97E] rounded-full"></span>
                    @endif
                </button>
                <div id="notifDropdown" class="hidden absolute right-0 top-11 w-72 bg-[#1A1A18] border border-white/10 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-white/10">
                        <p class="text-[#F5F2EE] text-xs font-medium">Notifications</p>
                    </div>
                    @forelse(auth()->user()->rentals()->latest()->take(4)->get() as $notifRental)
                    <div class="px-4 py-3 border-b border-white/5 hover:bg-white/5 transition-colors">
                        <p class="text-[#F5F2EE] text-xs">{{ $notifRental->car->full_name }}</p>
                        <p class="text-[#F5F2EE]/40 text-[10px] mt-0.5">
                            {{ ucfirst($notifRental->status) }} ·
                            {{ $notifRental->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @empty
                    <div class="px-4 py-6 text-center text-[#F5F2EE]/30 text-xs">No notifications</div>
                    @endforelse
                </div>
            </div>
            {{-- Profile --}}
            <div class="relative">
                <button onclick="toggleProfile()" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                    <div class="w-9 h-9 rounded-full bg-[#C8A97E]/20 border border-[#C8A97E]/30 flex items-center justify-center">
                        <span class="text-[#C8A97E] text-sm font-medium">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-[#F5F2EE] text-xs">{{ Auth::user()->name }}</p>
                        <p class="text-[#F5F2EE]/40 text-[10px]">{{ now()->format('d M Y') }}</p>
                    </div>
                </button>
                <div id="profileDropdown" class="hidden absolute right-0 top-11 w-44 bg-[#1A1A18] border border-white/10 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <a href="{{ route('client.rentals.index') }}" class="flex items-center gap-2 px-4 py-3 text-[#F5F2EE]/70 text-xs hover:bg-white/5 hover:text-[#C8A97E] transition-colors border-b border-white/5">My Rentals</a>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 px-4 py-3 text-[#F5F2EE]/70 text-xs hover:bg-white/5 hover:text-[#C8A97E] transition-colors border-b border-white/5">Home</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-3 text-red-400/70 text-xs hover:bg-red-500/10 hover:text-red-400 transition-colors">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- SEARCH MODAL --}}
    <div id="searchModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur z-50 flex items-start justify-center pt-24">
        <div class="w-full max-w-lg mx-4 bg-[#1A1A18] rounded-2xl border border-white/10 overflow-hidden shadow-2xl">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-white/10">
                <svg class="w-4 h-4 text-[#C8A97E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="searchModalInput" placeholder="Search a car (Ferrari, BMW...)"
                       class="flex-1 bg-transparent text-[#F5F2EE] text-sm outline-none placeholder-[#F5F2EE]/30">
                <button onclick="document.getElementById('searchModal').classList.add('hidden')" class="text-[#F5F2EE]/30 hover:text-[#F5F2EE] text-xs">ESC</button>
            </div>
            <div id="searchResults" class="max-h-64 overflow-y-auto p-2">
                <p class="text-[#F5F2EE]/30 text-xs text-center py-6">Type to search...</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Welcome --}}
        <div class="mb-6">
            <h1 class="font-serif text-3xl text-[#F5F2EE]">Welcome back, <span class="text-[#C8A97E]">{{ Auth::user()->name }}</span></h1>
            <p class="text-[#F5F2EE]/40 text-sm mt-1">{{ now()->format('l, d F Y') }}</p>
        </div>

        {{-- Flash --}}
        @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-5 flex items-center gap-3">
            <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p class="text-green-400 text-sm">{{ session('success') }}</p>
        </div>
        @endif

        {{-- ROW 1 --}}
        <div class="grid grid-cols-12 gap-4 mb-4">

            {{-- Stats (4 cols) --}}
            <div class="col-span-12 lg:col-span-4 grid grid-cols-2 gap-4">
                <div class="widget p-5">
                    <p class="text-[#F5F2EE]/40 text-[10px] tracking-widest uppercase mb-3">My Rentals</p>
                    <p class="font-serif text-4xl text-[#C8A97E] mb-1">{{ $totalRentals }}</p>
                    <p class="text-[#F5F2EE]/30 text-xs">total bookings</p>
                </div>
                <div class="widget p-5">
                    <p class="text-[#F5F2EE]/40 text-[10px] tracking-widest uppercase mb-3">Active</p>
                    <p class="font-serif text-4xl text-[#F5F2EE] mb-1">{{ $activeRentals->count() }}</p>
                    <p class="text-green-400 text-xs">in progress</p>
                </div>
                <div class="widget p-5">
                    <p class="text-[#F5F2EE]/40 text-[10px] tracking-widest uppercase mb-3">Pending</p>
                    <p class="font-serif text-4xl text-[#F5F2EE] mb-1">{{ $pendingRentals }}</p>
                    <p class="text-yellow-400 text-xs">awaiting</p>
                </div>
                <div class="widget p-5">
                    <p class="text-[#F5F2EE]/40 text-[10px] tracking-widest uppercase mb-3">Spent</p>
                    <p class="font-serif text-3xl text-[#C8A97E] mb-1">${{ number_format($totalSpent, 0) }}</p>
                    <p class="text-[#F5F2EE]/30 text-xs">total</p>
                </div>
            </div>

            {{-- Current rental car (4 cols) --}}
            <div class="col-span-12 lg:col-span-4 widget overflow-hidden relative" style="min-height:220px">
                @if($currentRental)
                <div class="absolute inset-0 bg-gradient-to-t from-[#0D0D0D] via-[#0D0D0D]/60 to-transparent z-10"></div>
                <img src="{{ $currentRental->car->image }}" class="w-full h-full object-cover absolute inset-0">
                <div class="relative z-20 p-5 h-full flex flex-col justify-between" style="min-height:220px">
                    <div class="flex justify-between items-start">
                        <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-[10px] tracking-widest uppercase border border-green-500/20">Active Rental</span>
                    </div>
                    <div>
                        <p class="text-[#F5F2EE]/50 text-xs mb-1">Current vehicle</p>
                        <h3 class="font-serif text-2xl text-[#F5F2EE] mb-1">{{ $currentRental->car->full_name }}</h3>
                        <p class="text-[#C8A97E] text-sm mb-3">
                            Return: {{ \Carbon\Carbon::parse($currentRental->end_date)->format('d M Y') }}
                        </p>
                        <div class="flex gap-2">
                            @foreach(['R','P','N','D','S'] as $gear)
                            <span class="w-7 h-7 rounded-full {{ $gear === 'D' ? 'bg-[#C8A97E] text-[#0D0D0D]' : 'bg-white/10 text-[#F5F2EE]/50' }} flex items-center justify-center text-[10px] font-medium">{{ $gear }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @else
                <div class="flex flex-col items-center justify-center h-full p-5" style="min-height:220px">
                    <svg class="w-10 h-10 text-[#C8A97E]/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 1h6l2-1zM3 10h10M13 7l4 1 3 4v4h-4"/></svg>
                    <p class="text-[#F5F2EE]/30 text-sm mb-3">No active rental</p>
                    <a href="{{ route('client.cars.index') }}"
                       class="px-5 py-2 rounded-full bg-[#C8A97E] text-[#0D0D0D] text-xs font-medium tracking-widest uppercase hover:bg-[#E8D5B5] transition-colors">
                        Browse Fleet
                    </a>
                </div>
                @endif
            </div>

            {{-- Quick info (4 cols) --}}
            <div class="col-span-12 lg:col-span-4 flex flex-col gap-4">
                {{-- Next rental --}}
                <div class="widget p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#C8A97E]/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-[#C8A97E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" stroke-width="1.5"/><path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.5"/></svg>
                        </div>
                        <div>
                            <p class="text-[#F5F2EE] text-xs font-medium">
                                @if($nextRental)
                                    Next: {{ $nextRental->car->full_name }}
                                @else
                                    No upcoming rental
                                @endif
                            </p>
                            <p class="text-[#F5F2EE]/40 text-[10px]">
                                @if($nextRental)
                                    {{ \Carbon\Carbon::parse($nextRental->start_date)->format('d M Y') }}
                                @else
                                    Book a car now
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($nextRental)
                    <span class="px-2 py-1 rounded-full bg-yellow-500/15 text-yellow-400 text-[10px]">Pending</span>
                    @endif
                </div>

                {{-- Member since --}}
                <div class="widget p-4">
                    <p class="text-[#F5F2EE]/40 text-[10px] tracking-widest uppercase mb-3">Member Since</p>
                    <div class="flex items-end gap-3 mb-2">
                        <p class="font-serif text-3xl text-[#C8A97E]">{{ Auth::user()->created_at->format('Y') }}</p>
                        <p class="text-[#F5F2EE]/40 text-xs mb-1">{{ Auth::user()->created_at->format('M') }}</p>
                    </div>
                    <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                        @php $monthsPct = min(100, round((Auth::user()->created_at->diffInMonths(now()) / 12) * 100)); @endphp
                        <div class="h-full bg-[#C8A97E] rounded-full" style="width: {{ $monthsPct }}%"></div>
                    </div>
                    <p class="text-[#F5F2EE]/30 text-[10px] mt-1">{{ Auth::user()->created_at->diffForHumans() }}</p>
                </div>

                {{-- CTA --}}
                <div class="widget p-4 flex-1 flex flex-col justify-between">
                    <p class="text-[#F5F2EE] text-xs font-medium mb-1">Ready to drive?</p>
                    <p class="text-[#F5F2EE]/40 text-[10px] mb-3">Browse our exclusive luxury fleet</p>
                    <a href="{{ route('client.cars.index') }}"
                       class="w-full py-2.5 rounded-xl bg-[#C8A97E]/10 border border-[#C8A97E]/20 text-[#C8A97E] text-xs text-center hover:bg-[#C8A97E]/20 transition-colors tracking-widest uppercase">
                        Browse Fleet →
                    </a>
                </div>
            </div>
        </div>

        {{-- ROW 2 --}}
        <div class="grid grid-cols-12 gap-4">

            {{-- My rentals table (8 cols) --}}
            <div class="col-span-12 lg:col-span-8 widget overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-white/5">
                    <div>
                        <h2 class="text-[#F5F2EE] text-sm font-medium">My Reservations</h2>
                        <p class="text-[#F5F2EE]/30 text-[10px] mt-0.5">All your bookings</p>
                    </div>
                    <a href="{{ route('client.rentals.index') }}" class="text-[#C8A97E] text-xs hover:underline">View all →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-white/5">
                                <th class="text-left px-5 py-3 text-[#F5F2EE]/30 text-[10px] tracking-widest uppercase">Vehicle</th>
                                <th class="text-left px-5 py-3 text-[#F5F2EE]/30 text-[10px] tracking-widest uppercase">Dates</th>
                                <th class="text-left px-5 py-3 text-[#F5F2EE]/30 text-[10px] tracking-widest uppercase">Total</th>
                                <th class="text-left px-5 py-3 text-[#F5F2EE]/30 text-[10px] tracking-widest uppercase">Status</th>
                                <th class="text-left px-5 py-3 text-[#F5F2EE]/30 text-[10px] tracking-widest uppercase">Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRentals as $rental)
                            <tr class="border-b border-white/[0.04] hover:bg-white/[0.03] transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $rental->car->image }}" class="w-10 h-7 rounded-md object-cover">
                                        <span class="text-[#F5F2EE] text-xs">{{ $rental->car->full_name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-[#F5F2EE]/50 text-[10px]">
                                    {{ \Carbon\Carbon::parse($rental->start_date)->format('d M') }}
                                    → {{ \Carbon\Carbon::parse($rental->end_date)->format('d M') }}
                                </td>
                                <td class="px-5 py-3.5 text-[#C8A97E] text-xs">${{ number_format($rental->total_price, 0) }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-1 rounded-full text-[10px]
                                        {{ $rental->status === 'confirmed'  ? 'bg-green-500/15 text-green-400' : '' }}
                                        {{ $rental->status === 'pending'    ? 'bg-yellow-500/15 text-yellow-400' : '' }}
                                        {{ $rental->status === 'cancelled'  ? 'bg-red-500/15 text-red-400' : '' }}
                                        {{ $rental->status === 'active'     ? 'bg-blue-500/15 text-blue-400' : '' }}
                                        {{ $rental->status === 'completed'  ? 'bg-white/10 text-[#F5F2EE]/50' : '' }}">
                                        {{ ucfirst($rental->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('client.rentals.invoice', $rental) }}"
                                       class="flex items-center gap-1 text-[#C8A97E]/70 text-[10px] hover:text-[#C8A97E] transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        PDF
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-[#F5F2EE]/30 text-sm">No reservations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Available cars (4 cols) --}}
            <div class="col-span-12 lg:col-span-4 widget p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-[#F5F2EE] text-sm font-medium">Available Now</h3>
                    <a href="{{ route('client.cars.index') }}" class="text-[#C8A97E] text-[10px] hover:underline">See all →</a>
                </div>
                <div class="space-y-3">
                    @foreach($availableCars as $car)
                    <div class="flex items-center gap-3">
                        <img src="{{ $car->image }}" class="w-12 h-8 rounded-lg object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-[#F5F2EE] text-xs truncate">{{ $car->full_name }}</p>
                            <p class="text-[#F5F2EE]/30 text-[10px]">${{ number_format($car->price_per_day, 0) }}/day</p>
                        </div>
                        <a href="{{ route('client.cars.show', $car) }}"
                           class="px-2.5 py-1 rounded-full bg-[#C8A97E]/10 border border-[#C8A97E]/20 text-[#C8A97E] text-[10px] hover:bg-[#C8A97E]/20 transition-colors whitespace-nowrap">
                            Book
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        // Theme
        function setTheme(t) {
            localStorage.setItem('theme', t);
            document.getElementById('bodyEl').className = t === 'light'
                ? 'bg-gray-100 text-gray-900 font-sans min-h-screen transition-colors duration-300 light'
                : 'bg-[#0D0D0D] text-[#F5F2EE] font-sans min-h-screen transition-colors duration-300';
            document.getElementById('btnLight').className = t === 'light'
                ? 'px-3 py-1 rounded-full bg-white/10 text-xs text-[#F5F2EE] transition-all'
                : 'px-3 py-1 rounded-full text-xs text-[#F5F2EE]/40 transition-all';
            document.getElementById('btnDark').className = t === 'dark'
                ? 'px-3 py-1 rounded-full bg-white/10 text-xs text-[#F5F2EE] transition-all'
                : 'px-3 py-1 rounded-full text-xs text-[#F5F2EE]/40 transition-all';
        }
        const saved = localStorage.getItem('theme') || 'dark';
        setTheme(saved);

        // Dropdowns
        function toggleNotif()    { document.getElementById('notifDropdown').classList.toggle('hidden'); document.getElementById('profileDropdown').classList.add('hidden'); }
        function toggleProfile()  { document.getElementById('profileDropdown').classList.toggle('hidden'); document.getElementById('notifDropdown').classList.add('hidden'); }
        document.addEventListener('click', e => {
            if (!e.target.closest('#notifDropdown') && !e.target.closest('[onclick="toggleNotif()"]')) document.getElementById('notifDropdown').classList.add('hidden');
            if (!e.target.closest('#profileDropdown') && !e.target.closest('[onclick="toggleProfile()"]')) document.getElementById('profileDropdown').classList.add('hidden');
            if (!e.target.closest('#searchModal') && !e.target.closest('[onclick*="searchModal"]')) {} // keep open
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') document.getElementById('searchModal').classList.add('hidden'); });

        // Search
        document.getElementById('searchModalInput')?.addEventListener('input', async function() {
            const q = this.value.trim();
            const resultsEl = document.getElementById('searchResults');
            if (!q) { resultsEl.innerHTML = '<p class="text-[#F5F2EE]/30 text-xs text-center py-6">Type to search...</p>'; return; }
            const cars = @json($availableCars);
            const filtered = cars.filter(c => (c.brand + ' ' + c.model).toLowerCase().includes(q.toLowerCase()));
            if (!filtered.length) { resultsEl.innerHTML = '<p class="text-[#F5F2EE]/30 text-xs text-center py-6">No results</p>'; return; }
            resultsEl.innerHTML = filtered.map(c => `
                <a href="/cars/${c.id}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/5 transition-colors">
                    <img src="${c.image}" class="w-12 h-8 rounded-lg object-cover">
                    <div>
                        <p class="text-[#F5F2EE] text-xs">${c.brand} ${c.model}</p>
                        <p class="text-[#C8A97E] text-[10px]">$${c.price_per_day}/day</p>
                    </div>
                </a>`).join('');
        });
    </script>
</body>
</html>