<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation #{{ $rental->id }} – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

    <nav class="h-[70px] flex items-center justify-between px-6 sm:px-10 border-b border-white/10">
        <a href="{{ route('home') }}" class="font-serif font-light text-[1.5rem] tracking-[.25em] uppercase text-cream">renc</a>
        <div class="flex items-center gap-6">
            <a href="{{ route('client.rentals.index') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">My Rentals</a>
            <a href="{{ route('dashboard') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-6 sm:px-10 py-12">

        {{-- Success message --}}
        @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-4 mb-8 flex items-center gap-3">
            <svg class="w-5 h-5 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-green-400 text-sm">{{ session('success') }}</p>
        </div>
        @endif

        <div class="flex items-center justify-between mb-8">
            <h1 class="font-serif text-4xl font-light text-cream">
                Reservation <span class="text-gold">#{{ $rental->id }}</span>
            </h1>
            {{-- Status badge --}}
            <span class="px-4 py-1.5 rounded-full text-xs tracking-widest uppercase font-medium
                {{ $rental->status === 'confirmed' ? 'bg-green-500/20 text-green-400 border border-green-500/30' : '' }}
                {{ $rental->status === 'pending'   ? 'bg-gold/20 text-gold border border-gold/30' : '' }}
                {{ $rental->status === 'cancelled' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : '' }}
                {{ $rental->status === 'active'    ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : '' }}
                {{ $rental->status === 'completed' ? 'bg-white/10 text-cream/60 border border-white/20' : '' }}">
                {{ ucfirst($rental->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Car info --}}
            <div class="bg-white/5 rounded-2xl overflow-hidden border border-white/10">
                <img src="{{ $rental->car->image }}" alt="{{ $rental->car->full_name }}"
                     class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="font-serif text-2xl text-cream mb-1">{{ $rental->car->full_name }}</h2>
                    <p class="text-gold text-lg">${{ number_format($rental->car->price_per_day, 0) }}<span class="text-cream/50 text-sm">/day</span></p>
                    <p class="text-cream/40 text-xs mt-2 capitalize">{{ $rental->car->category }} · {{ $rental->car->fuel }}</p>
                </div>
            </div>

            {{-- Rental details --}}
            <div class="bg-white/5 rounded-2xl p-6 border border-white/10 space-y-5">
                <h3 class="font-serif text-xl text-cream mb-4">Booking Details</h3>

                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-cream/50 text-xs tracking-widest uppercase">Pick Up Date</span>
                    <span class="text-cream text-sm">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</span>
                </div>

                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-cream/50 text-xs tracking-widests uppercase">Return Date</span>
                    <span class="text-cream text-sm">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</span>
                </div>

                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-cream/50 text-xs tracking-widest uppercase">Duration</span>
                    <span class="text-cream text-sm">
                        {{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} days
                    </span>
                </div>

                @if($rental->pickup_location)
                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-cream/50 text-xs tracking-widest uppercase">Pick Up</span>
                    <span class="text-cream text-sm">{{ $rental->pickup_location }}</span>
                </div>
                @endif

                @if($rental->return_location)
                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-cream/50 text-xs tracking-widest uppercase">Return</span>
                    <span class="text-cream text-sm">{{ $rental->return_location }}</span>
                </div>
                @endif

                <div class="flex justify-between items-center py-3">
                    <span class="text-cream/50 text-xs tracking-widest uppercase">Total Price</span>
                    <span class="text-gold font-serif text-2xl">${{ number_format($rental->total_price, 0) }}</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-4 mt-8">
            @if($rental->status === 'pending' || $rental->status === 'confirmed')
            <form method="POST" action="{{ route('client.rentals.cancel', $rental) }}">
                @csrf
                <button type="submit"
                        onclick="return confirm('Are you sure you want to cancel this reservation?')"
                        class="px-6 py-3 rounded-full border border-red-500/40 text-red-400 text-xs tracking-widest uppercase hover:bg-red-500/10 transition-colors">
                    Cancel Reservation
                </button>
            </form>
            @endif

            <a href="{{ route('client.cars.index') }}"
               class="px-6 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
                Browse More Cars
            </a>
        </div>

    </div>
</body>
</html>