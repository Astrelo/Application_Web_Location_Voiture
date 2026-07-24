<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Fleet – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

    <nav class="h-[70px] flex items-center justify-between px-6 sm:px-10 border-b border-white/10">
        <a href="{{ route('home') }}" class="font-serif font-light text-[1.5rem] tracking-[.25em] uppercase text-cream">renc</a>
        <div class="flex items-center gap-6">
            @auth
            <a href="{{ route('client.rentals.index') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">My Rentals</a>
            <a href="{{ route('dashboard') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Logout</button>
            </form>
            @else
            <a href="{{ route('login') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Sign In</a>
            <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full bg-gold text-dark text-xs tracking-widest uppercase hover:bg-gold-lt transition-colors">Sign Up</a>
            @endauth
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-12">

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 mb-10">
            <h1 class="font-serif text-4xl sm:text-5xl font-light text-cream">
                Our <span class="text-gold">Fleet</span>
            </h1>

            {{-- Filtres --}}
            <form method="GET" action="{{ route('client.cars.index') }}" class="flex flex-wrap gap-2">
                <select name="category" onchange="this.form.submit()"
                        class="bg-white/5 border border-white/20 rounded-full px-4 py-2 text-cream text-xs outline-none focus:border-gold">
                    <option value="">All Categories</option>
                    <option value="sport"  {{ request('category') === 'sport'  ? 'selected' : '' }}>Sport</option>
                    <option value="luxury" {{ request('category') === 'luxury' ? 'selected' : '' }}>Luxury</option>
                    <option value="suv"    {{ request('category') === 'suv'    ? 'selected' : '' }}>SUV</option>
                    <option value="sedan"  {{ request('category') === 'sedan'  ? 'selected' : '' }}>Sedan</option>
                </select>
                <select name="fuel" onchange="this.form.submit()"
                        class="bg-white/5 border border-white/20 rounded-full px-4 py-2 text-cream text-xs outline-none focus:border-gold">
                    <option value="">All Fuels</option>
                    <option value="petrol"  {{ request('fuel') === 'petrol'  ? 'selected' : '' }}>Petrol</option>
                    <option value="diesel"  {{ request('fuel') === 'diesel'  ? 'selected' : '' }}>Diesel</option>
                    <option value="electric"{{ request('fuel') === 'electric' ? 'selected' : '' }}>Electric</option>
                    <option value="hybrid"  {{ request('fuel') === 'hybrid'  ? 'selected' : '' }}>Hybrid</option>
                </select>
                @if(request()->hasAny(['category','fuel','brand']))
                <a href="{{ route('client.cars.index') }}"
                   class="px-4 py-2 rounded-full border border-white/20 text-cream/50 text-xs hover:text-gold hover:border-gold transition-colors">
                    Clear ✕
                </a>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($cars as $car)
            <div class="bg-white/5 rounded-2xl overflow-hidden hover:-translate-y-2 transition-all duration-300 border border-white/10 hover:border-gold/30">
                <img src="{{ $car->image }}" alt="{{ $car->full_name }}"
                     class="w-full h-44 object-cover">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-serif text-lg text-cream">{{ $car->full_name }}</h3>
                        @if($car->horsepower)
                        <span class="text-[10px] text-gold/70 border border-gold/20 rounded-full px-2 py-0.5">{{ $car->horsepower }} HP</span>
                        @endif
                    </div>
                    <p class="text-cream/40 text-xs mb-3 capitalize">{{ $car->category }} · {{ $car->fuel }}</p>
                    <p class="text-gold text-lg font-medium mb-4">
                        ${{ number_format($car->price_per_day, 0) }}<span class="text-xs text-cream/50">/day</span>
                    </p>
                    <a href="{{ route('client.cars.show', $car) }}"
                       class="block w-full py-2 rounded-full border border-gold text-gold text-xs font-medium tracking-wide hover:bg-gold hover:text-dark transition-all text-center">
                        View & Book
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20 text-cream/50">
                No vehicles found.
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($cars->hasPages())
        <div class="mt-10 flex justify-center">
            {{ $cars->links() }}
        </div>
        @endif

    </div>
</body>
</html>