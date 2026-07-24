<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Rentals – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

    <nav class="h-[70px] flex items-center justify-between px-6 sm:px-10 border-b border-white/10">
        <a href="{{ route('home') }}" class="font-serif font-light text-[1.5rem] tracking-[.25em] uppercase text-cream">renc</a>
        <div class="flex items-center gap-6">
            <a href="{{ route('client.cars.index') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Fleet</a>
            <a href="{{ route('dashboard') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-6 sm:px-10 py-12">

        <h1 class="font-serif text-4xl font-light text-cream mb-8">My <span class="text-gold">Rentals</span></h1>

        @if($rentals->isEmpty())
        <div class="text-center py-20 bg-white/5 rounded-2xl border border-white/10">
            <svg class="w-16 h-16 text-gold/30 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-cream/50 text-sm mb-6">You have no rentals yet.</p>
            <a href="{{ route('client.cars.index') }}"
               class="px-8 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
                Browse Fleet
            </a>
        </div>
        @else
        <div class="space-y-4">
            @foreach($rentals as $rental)
            <div class="bg-white/5 rounded-2xl border border-white/10 overflow-hidden hover:border-gold/30 transition-colors">
                <div class="flex flex-col sm:flex-row">
                    <img src="{{ $rental->car->image }}" alt="{{ $rental->car->full_name }}"
                         class="w-full sm:w-48 h-36 object-cover shrink-0">
                    <div class="p-5 flex-1 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="font-serif text-xl text-cream mb-1">{{ $rental->car->full_name }}</h3>
                            <p class="text-cream/50 text-xs mb-2">
                                {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}
                                →
                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                                · {{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} days
                            </p>
                            @if($rental->pickup_location)
                            <p class="text-cream/40 text-xs">📍 {{ $rental->pickup_location }}</p>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-3">
                            <span class="px-3 py-1 rounded-full text-xs tracking-wider
                                {{ $rental->status === 'confirmed'  ? 'bg-green-500/20 text-green-400 border border-green-500/30' : '' }}
                                {{ $rental->status === 'pending'    ? 'bg-gold/20 text-gold border border-gold/30' : '' }}
                                {{ $rental->status === 'cancelled'  ? 'bg-red-500/20 text-red-400 border border-red-500/30' : '' }}
                                {{ $rental->status === 'active'     ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : '' }}
                                {{ $rental->status === 'completed'  ? 'bg-white/10 text-cream/60 border border-white/20' : '' }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                            <p class="text-gold font-serif text-xl">${{ number_format($rental->total_price, 0) }}</p>
                            <a href="{{ route('client.rentals.show', $rental) }}"
                               class="px-4 py-1.5 rounded-full border border-gold/40 text-gold text-xs tracking-wider hover:bg-gold hover:text-dark transition-colors">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</body>
</html>