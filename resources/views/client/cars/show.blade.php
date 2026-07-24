<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $car->full_name }} – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

    {{-- NAV --}}
    <nav class="h-[70px] flex items-center justify-between px-6 sm:px-10 border-b border-white/10">
        <a href="{{ route('home') }}" class="font-serif font-light text-[1.5rem] tracking-[.25em] uppercase text-cream">renc</a>
        <div class="flex items-center gap-6">
            <a href="{{ route('client.cars.index') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">← Fleet</a>
            @auth
            <a href="{{ route('dashboard') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Logout</button>
            </form>
            @else
            <a href="{{ route('login') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">Sign In</a>
            @endauth
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-6 sm:px-10 py-12">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

            {{-- Image --}}
            <div class="rounded-2xl overflow-hidden bg-white/5 border border-white/10">
                <img src="{{ $car->image }}" alt="{{ $car->full_name }}"
                     class="w-full h-[300px] sm:h-[420px] object-cover">
            </div>

            {{-- Détails --}}
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold text-xs tracking-wider mb-4 capitalize">
                    {{ $car->category }}
                </span>

                <h1 class="font-serif text-4xl sm:text-5xl font-light text-cream mb-1">
                    {{ $car->brand }}
                </h1>
                <h2 class="font-serif text-2xl sm:text-3xl text-gold mb-6">
                    {{ $car->model }}
                </h2>

                <p class="text-cream/60 text-sm leading-relaxed mb-8">
                    {{ $car->description }}
                </p>

                {{-- Specs --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                    @if($car->horsepower)
                    <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                        <div class="text-gold text-2xl font-bold">{{ $car->horsepower }}</div>
                        <div class="text-cream/50 text-xs mt-1">HP</div>
                    </div>
                    @endif
                    @if($car->acceleration)
                    <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                        <div class="text-gold text-2xl font-bold">{{ $car->acceleration }}s</div>
                        <div class="text-cream/50 text-xs mt-1">0-100 km/h</div>
                    </div>
                    @endif
                    @if($car->drive_type)
                    <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                        <div class="text-gold text-2xl font-bold">{{ $car->drive_type }}</div>
                        <div class="text-cream/50 text-xs mt-1">Drive</div>
                    </div>
                    @endif
                    <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                        <div class="text-gold text-2xl font-bold capitalize">{{ $car->transmission }}</div>
                        <div class="text-cream/50 text-xs mt-1">Transmission</div>
                    </div>
                    <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                        <div class="text-gold text-2xl font-bold capitalize">{{ $car->fuel }}</div>
                        <div class="text-cream/50 text-xs mt-1">Fuel</div>
                    </div>
                    <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                        <div class="text-gold text-2xl font-bold">{{ $car->seats }}</div>
                        <div class="text-cream/50 text-xs mt-1">Seats</div>
                    </div>
                </div>

                {{-- Prix + CTA --}}
                <div class="bg-gold/10 border border-gold/30 rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <p class="text-cream/50 text-xs tracking-widest uppercase mb-1">Price per day</p>
                        <p class="font-serif text-4xl text-gold">${{ number_format($car->price_per_day, 0) }}</p>
                        @if($car->deposit)
                        <p class="text-cream/40 text-xs mt-1">Deposit: ${{ number_format($car->deposit, 0) }}</p>
                        @endif
                    </div>
                    @auth
                    <a href="{{ route('client.rentals.create', $car) }}"
                       class="px-8 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors whitespace-nowrap">
                        Reserve Now
                    </a>
                    @else
                    <a href="{{ route('login') }}"
                       class="px-8 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors whitespace-nowrap">
                        Sign In to Reserve
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

</body>
</html>