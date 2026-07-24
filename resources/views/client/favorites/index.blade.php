<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

    <nav class="h-[70px] flex items-center justify-between px-6 sm:px-10 border-b border-white/10">
        <a href="{{ route('home') }}" class="font-serif font-light text-xl tracking-[.2em] uppercase text-cream">renc</a>
        <div class="flex items-center gap-6">
            <a href="{{ route('client.cars.index') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Fleet</a>
            <a href="{{ route('dashboard') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-12">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="font-serif text-4xl font-light text-cream">My <span class="text-gold">Favorites</span></h1>
                <p class="text-cream/40 text-sm mt-1">{{ $favorites->count() }} saved vehicle{{ $favorites->count() !== 1 ? 's' : '' }}</p>
            </div>
            <a href="{{ route('client.cars.index') }}" class="text-gold text-xs tracking-widest uppercase hover:underline">Browse Fleet →</a>
        </div>

        @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-6 text-green-400 text-sm">{{ session('success') }}</div>
        @endif

        @if($favorites->isEmpty())
        <div class="text-center py-20 bg-white/5 rounded-2xl border border-white/10">
            <svg class="w-16 h-16 text-gold/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <p class="text-cream/50 text-sm mb-6">No favorites yet. Add cars you love!</p>
            <a href="{{ route('client.cars.index') }}"
               class="px-8 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
                Browse Fleet
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($favorites as $favorite)
            <div class="bg-white/5 rounded-2xl overflow-hidden border border-white/10 hover:border-gold/30 hover:-translate-y-2 transition-all duration-300 group">
                <div class="relative overflow-hidden">
                    <img src="{{ $favorite->car->image }}" alt="{{ $favorite->car->full_name }}"
                         class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-500">
                    {{-- Bouton retirer des favoris --}}
                    <form method="POST" action="{{ route('client.favorites.toggle', $favorite->car) }}" class="absolute top-3 right-3">
                        @csrf
                        <button type="submit"
                                class="w-9 h-9 rounded-full bg-dark/80 backdrop-blur flex items-center justify-center hover:bg-red-500/80 transition-colors group/btn">
                            <svg class="w-4 h-4 text-red-400 group-hover/btn:text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>
                    </form>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-serif text-lg text-cream">{{ $favorite->car->full_name }}</h3>
                        @if($favorite->car->horsepower)
                        <span class="text-[10px] text-gold/70 border border-gold/20 rounded-full px-2 py-0.5">{{ $favorite->car->horsepower }} HP</span>
                        @endif
                    </div>
                    <p class="text-cream/40 text-xs mb-2 capitalize">{{ $favorite->car->category }} · {{ $favorite->car->fuel }}</p>
                    <p class="text-gold text-lg font-medium mb-4">
                        ${{ number_format($favorite->car->price_per_day, 0) }}<span class="text-xs text-cream/50">/day</span>
                    </p>
                    <div class="flex gap-2">
                        <a href="{{ route('client.cars.show', $favorite->car) }}"
                           class="flex-1 py-2 rounded-full border border-gold text-gold text-xs font-medium tracking-wide hover:bg-gold hover:text-dark transition-all text-center">
                            View
                        </a>
                        <a href="{{ route('client.rentals.create', $favorite->car) }}"
                           class="flex-1 py-2 rounded-full bg-gold text-dark text-xs font-medium tracking-wide hover:bg-gold-lt transition-all text-center">
                            Book
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</body>
</html>