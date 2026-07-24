@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')

{{-- ══ ROW 1 : Stats + Featured car + Quick actions ══ --}}
<div class="grid grid-cols-12 gap-4 mb-4">

    {{-- Stats bloc gauche (4 cols) --}}
    <div class="col-span-12 lg:col-span-4 grid grid-cols-2 gap-4">
        <div class="widget-card p-5">
            <p class="text-cream/40 text-[10px] tracking-widest uppercase mb-3">Total Cars</p>
            <p class="font-serif text-4xl text-gold mb-1">{{ $stats['total_cars'] }}</p>
            <p class="text-cream/30 text-xs">{{ $stats['available_cars'] }} available</p>
        </div>
        <div class="widget-card p-5">
            <p class="text-cream/40 text-[10px] tracking-widests uppercase mb-3">Rentals</p>
            <p class="font-serif text-4xl text-cream mb-1">{{ $stats['total_rentals'] }}</p>
            <p class="text-yellow-400 text-xs">{{ $stats['pending_rentals'] }} pending</p>
        </div>
        <div class="widget-card p-5">
            <p class="text-cream/40 text-[10px] tracking-widest uppercase mb-3">Clients</p>
            <p class="font-serif text-4xl text-cream mb-1">{{ $stats['total_users'] }}</p>
            <p class="text-cream/30 text-xs">registered</p>
        </div>
        <div class="widget-card p-5">
            <p class="text-cream/40 text-[10px] tracking-widest uppercase mb-3">Revenue</p>
            <p class="font-serif text-3xl text-gold mb-1">${{ number_format($stats['total_revenue'], 0) }}</p>
            <p class="text-green-400 text-xs">confirmed</p>
        </div>
    </div>

    {{-- Featured car widget (4 cols) --}}
    <div class="col-span-12 lg:col-span-4 widget-card overflow-hidden relative">
        @php $featuredCar = \App\Models\Car::where('featured', true)->orderByDesc('price_per_day')->first(); @endphp
        @if($featuredCar)
        <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/60 to-transparent z-10"></div>
        <img src="{{ $featuredCar->image }}" alt="{{ $featuredCar->full_name }}"
             class="w-full h-full object-cover absolute inset-0">
        <div class="relative z-20 p-5 h-full flex flex-col justify-between" style="min-height:220px">
            <div class="flex justify-between items-start">
                <span class="px-3 py-1 rounded-full bg-gold/20 text-gold text-[10px] tracking-widest uppercase border border-gold/20">Featured</span>
                <span class="text-cream/50 text-[10px]">...</span>
            </div>
            <div>
                <p class="text-cream/50 text-xs mb-1">Top vehicle</p>
                <h3 class="font-serif text-2xl text-cream mb-1">{{ $featuredCar->full_name }}</h3>
                <p class="text-gold text-sm mb-3">{{ $featuredCar->year }} · {{ $featuredCar->horsepower }} HP</p>
                {{-- Gear selector --}}
                <div class="flex gap-2">
                    @foreach(['R','P','N','D','S'] as $gear)
                    <span class="w-8 h-8 rounded-full {{ $gear === 'D' ? 'bg-gold text-dark' : 'bg-white/10 text-cream/50' }} flex items-center justify-center text-xs font-medium">
                        {{ $gear }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="p-5 text-center text-cream/30 text-sm" style="min-height:220px; display:flex; align-items:center; justify-content:center">
            No featured car
        </div>
        @endif
    </div>

    {{-- Quick actions + status (4 cols) --}}
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-4">
        {{-- Pending alert --}}
        <div class="widget-card p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-yellow-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <p class="text-cream text-xs font-medium">Pending Rentals</p>
                    <p class="text-cream/40 text-[10px]">Require confirmation</p>
                </div>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer" {{ $stats['pending_rentals'] > 0 ? 'checked' : '' }}>
                <div class="w-9 h-5 bg-white/10 rounded-full peer peer-checked:bg-gold peer-checked:after:translate-x-4 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
            </label>
        </div>

        {{-- Fleet availability --}}
        <div class="widget-card p-4">
            <div class="flex items-center justify-between mb-3">
                <p class="text-cream text-xs font-medium">Fleet Availability</p>
                <span class="text-[10px] text-cream/40">...</span>
            </div>
            @php
                $total = max(1, $stats['total_cars']);
                $avail = $stats['available_cars'];
                $pct   = round(($avail / $total) * 100);
            @endphp
            <div class="flex items-end gap-3 mb-2">
                <p class="font-serif text-3xl text-gold">{{ $pct }}%</p>
                <p class="text-cream/40 text-xs mb-1">available</p>
            </div>
            <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-gold rounded-full transition-all" style="width: {{ $pct }}%"></div>
            </div>
            <div class="flex justify-between mt-2">
                <span class="text-[10px] text-green-400">{{ $avail }} free</span>
                <span class="text-[10px] text-red-400">{{ $total - $avail }} rented</span>
            </div>
        </div>

        {{-- Revenue bar --}}
        <div class="widget-card p-4 flex-1">
            <p class="text-cream text-xs font-medium mb-3">Revenue Overview</p>
            <div class="flex items-end gap-1.5 h-16">
                @php
                    $months = [];
                    for($m = 5; $m >= 0; $m--) {
                        $months[] = \App\Models\Rental::whereIn('status',['confirmed','completed'])
                            ->whereMonth('created_at', now()->subMonths($m)->month)
                            ->sum('total_price');
                    }
                    $maxM = max(max($months), 1);
                @endphp
                @foreach($months as $idx => $val)
                @php $h = max(8, round(($val / $maxM) * 56)); @endphp
                <div class="flex-1 flex flex-col items-center gap-1">
                    <div class="w-full rounded-t-sm {{ $idx === 5 ? 'bg-gold' : 'bg-white/15' }} transition-all"
                         style="height: {{ $h }}px"></div>
                    <span class="text-[9px] text-cream/30">{{ now()->subMonths(5 - $idx)->format('M') }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ══ ROW 2 : Recent rentals + Top cars ══ --}}
<div class="grid grid-cols-12 gap-4">

    {{-- Recent rentals table (8 cols) --}}
    <div class="col-span-12 lg:col-span-8 widget-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/5">
            <div>
                <h2 class="text-cream text-sm font-medium">Recent Reservations</h2>
                <p class="text-cream/30 text-[10px] mt-0.5">Latest bookings activity</p>
            </div>
            <a href="{{ route('admin.rentals.index') }}"
               class="text-gold text-xs hover:underline">View all →</a>
        </div>

        {{-- Tabs --}}
        <div class="flex gap-4 px-5 pt-3 border-b border-white/5">
            <button class="text-gold text-xs pb-3 border-b-2 border-gold">Today</button>
            <button class="text-cream/40 text-xs pb-3">Week</button>
            <button class="text-cream/40 text-xs pb-3">Month</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="text-left px-5 py-3 text-cream/30 text-[10px] tracking-widest uppercase">#</th>
                        <th class="text-left px-5 py-3 text-cream/30 text-[10px] tracking-widest uppercase">Client</th>
                        <th class="text-left px-5 py-3 text-cream/30 text-[10px] tracking-widest uppercase">Vehicle</th>
                        <th class="text-left px-5 py-3 text-cream/30 text-[10px] tracking-widest uppercase">Dates</th>
                        <th class="text-left px-5 py-3 text-cream/30 text-[10px] tracking-widest uppercase">Total</th>
                        <th class="text-left px-5 py-3 text-cream/30 text-[10px] tracking-widest uppercase">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRentals as $rental)
                    <tr class="border-b border-white/[0.04] hover:bg-white/[0.03] transition-colors">
                        <td class="px-5 py-3.5 text-cream/30 text-xs">#{{ $rental->id }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gold/20 flex items-center justify-center shrink-0">
                                    <span class="text-gold text-[10px]">{{ substr($rental->user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-cream text-xs">{{ $rental->user->name }}</p>
                                    <p class="text-cream/30 text-[10px]">{{ $rental->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <img src="{{ $rental->car->image }}" class="w-10 h-7 rounded-md object-cover">
                                <span class="text-cream text-xs">{{ $rental->car->full_name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-cream/50 text-[10px]">
                            {{ \Carbon\Carbon::parse($rental->start_date)->format('d M') }}
                            → {{ \Carbon\Carbon::parse($rental->end_date)->format('d M') }}
                        </td>
                        <td class="px-5 py-3.5 text-gold text-xs font-medium">${{ number_format($rental->total_price, 0) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-medium
                                {{ $rental->status === 'confirmed'  ? 'bg-green-500/15 text-green-400' : '' }}
                                {{ $rental->status === 'pending'    ? 'bg-yellow-500/15 text-yellow-400' : '' }}
                                {{ $rental->status === 'cancelled'  ? 'bg-red-500/15 text-red-400' : '' }}
                                {{ $rental->status === 'active'     ? 'bg-blue-500/15 text-blue-400' : '' }}
                                {{ $rental->status === 'completed'  ? 'bg-white/10 text-cream/50' : '' }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-cream/30 text-sm">No reservations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top vehicles (4 cols) --}}
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-4">

        {{-- Top rented cars --}}
        <div class="widget-card p-5 flex-1">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-cream text-sm font-medium">Top Vehicles</h3>
                <a href="{{ route('admin.cars.index') }}" class="text-gold text-[10px] hover:underline">See all →</a>
            </div>
            @php
                $topCars = \App\Models\Car::withCount('rentals')
                    ->orderByDesc('rentals_count')
                    ->take(4)->get();
            @endphp
            <div class="space-y-3">
                @foreach($topCars as $idx => $car)
                <div class="flex items-center gap-3">
                    <span class="text-cream/20 text-xs w-4">{{ $idx + 1 }}</span>
                    <img src="{{ $car->image }}" class="w-12 h-8 rounded-lg object-cover shrink-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-cream text-xs truncate">{{ $car->full_name }}</p>
                        <p class="text-cream/30 text-[10px]">{{ $car->rentals_count }} rentals · ${{ number_format($car->price_per_day, 0) }}/day</p>
                    </div>
                    <span class="text-gold text-[10px]">{{ $car->horsepower }}hp</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Quick links --}}
        <div class="widget-card p-5">
            <h3 class="text-cream text-sm font-medium mb-3">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.cars.create') }}"
                   class="flex items-center gap-3 p-3 rounded-xl bg-gold/10 border border-gold/20 hover:bg-gold/20 transition-colors">
                    <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                    <span class="text-cream text-xs">Add New Vehicle</span>
                </a>
                <a href="{{ route('admin.rentals.index') }}"
                   class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4 text-cream/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span class="text-cream text-xs">Manage Rentals</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4 text-cream/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-cream text-xs">View Clients</span>
                </a>
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4 text-cream/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span class="text-cream text-xs">View Public Site</span>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection