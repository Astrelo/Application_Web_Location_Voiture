<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve {{ $car->full_name }} – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', 'gold-lt': '#E8D5B5', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

    <nav class="h-[70px] flex items-center justify-between px-6 sm:px-10 border-b border-white/10">
        <a href="{{ route('home') }}" class="font-serif font-light text-[1.5rem] tracking-[.25em] uppercase text-cream">renc</a>
        <a href="{{ route('client.cars.show', $car) }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">← Back</a>
    </nav>

    <div class="max-w-4xl mx-auto px-6 sm:px-10 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            {{-- Car summary --}}
            <div class="bg-white/5 rounded-2xl overflow-hidden border border-white/10">
                <img src="{{ $car->image }}" alt="{{ $car->full_name }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="font-serif text-2xl text-cream mb-1">{{ $car->full_name }}</h2>
                    <p class="text-gold text-xl font-medium">${{ number_format($car->price_per_day, 0) }}<span class="text-sm text-cream/50">/day</span></p>
                    @if($car->deposit)
                    <p class="text-cream/40 text-xs mt-2">Security deposit: ${{ number_format($car->deposit, 0) }}</p>
                    @endif
                    {{-- Specs rapides --}}
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        @if($car->horsepower)
                        <div class="bg-white/5 rounded-lg p-2 text-center">
                            <p class="text-gold text-sm font-bold">{{ $car->horsepower }} HP</p>
                            <p class="text-cream/40 text-xs">Power</p>
                        </div>
                        @endif
                        @if($car->acceleration)
                        <div class="bg-white/5 rounded-lg p-2 text-center">
                            <p class="text-gold text-sm font-bold">{{ $car->acceleration }}s</p>
                            <p class="text-cream/40 text-xs">0-100 km/h</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div>
                <h1 class="font-serif text-3xl text-cream mb-8">Reserve this car</h1>

                @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
                    @foreach($errors->all() as $error)
                    <p class="text-red-400 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('client.rentals.store', $car) }}">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Pick Up Date</label>
                        <input type="date" name="start_date"
                               value="{{ old('start_date', now()->addDay()->format('Y-m-d')) }}"
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                    </div>

                    <div class="mb-6">
                        <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Return Date</label>
                        <input type="date" name="end_date"
                               value="{{ old('end_date', now()->addDays(3)->format('Y-m-d')) }}"
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                    </div>

                    <div class="mb-6">
                        <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Pick Up Location</label>
                        <select name="pickup_location"
                                class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                            <option value="Milan - Via Montenapoleone">Milan – Via Montenapoleone</option>
                            <option value="Rome - Via Veneto">Rome – Via Veneto</option>
                            <option value="Florence - Via Tornabuoni">Florence – Via Tornabuoni</option>
                            <option value="Venice - Calle Larga">Venice – Calle Larga</option>
                        </select>
                    </div>

                    <div class="mb-8">
                        <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Return Location</label>
                        <select name="return_location"
                                class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                            <option value="Milan - Via Montenapoleone">Milan – Via Montenapoleone</option>
                            <option value="Rome - Via Veneto">Rome – Via Veneto</option>
                            <option value="Florence - Via Tornabuoni">Florence – Via Tornabuoni</option>
                            <option value="Venice - Calle Larga">Venice – Calle Larga</option>
                        </select>
                    </div>

                    {{-- Total estimé --}}
                    <div class="bg-gold/10 border border-gold/30 rounded-xl p-4 mb-8">
                        <p class="text-cream/50 text-xs tracking-widest uppercase mb-1">Estimated Total</p>
                        <p class="text-gold font-serif text-3xl" id="totalPrice">$0</p>
                        <p class="text-cream/40 text-xs mt-1" id="daysCount"></p>
                    </div>

                    <button type="submit"
                            class="w-full py-4 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
                        Confirm Reservation
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const pricePerDay = {{ $car->price_per_day }};
        const startInput  = document.querySelector('[name="start_date"]');
        const endInput    = document.querySelector('[name="end_date"]');
        const totalEl     = document.getElementById('totalPrice');
        const daysEl      = document.getElementById('daysCount');

        function updateTotal() {
            const start = new Date(startInput.value);
            const end   = new Date(endInput.value);
            const days  = Math.max(0, Math.round((end - start) / (1000 * 60 * 60 * 24)));
            const total = days * pricePerDay;
            totalEl.textContent = '$' + total.toLocaleString();
            daysEl.textContent  = days > 0 ? days + ' day' + (days > 1 ? 's' : '') + ' × $' + pricePerDay.toLocaleString() + '/day' : '';
        }

        startInput.addEventListener('change', updateTotal);
        endInput.addEventListener('change', updateTotal);
        updateTotal();
    </script>
</body>
</html>