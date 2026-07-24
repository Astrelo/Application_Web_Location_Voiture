<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', dark: '#0D0D0D', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen">

<nav class="h-[62px] flex items-center justify-between px-6 border-b border-white/10">
    <a href="{{ route('home') }}" class="font-serif text-xl tracking-[.2em] uppercase text-gold">renc</a>
    <span class="text-cream/50 text-xs">Secure Payment</span>
</nav>

<div class="max-w-4xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Résumé commande --}}
        <div class="bg-white/5 rounded-2xl border border-white/10 overflow-hidden">
            <img src="{{ $rental->car->image }}" class="w-full h-48 object-cover">
            <div class="p-6">
                <h2 class="font-serif text-2xl text-cream mb-1">{{ $rental->car->full_name }}</h2>
                <p class="text-gold text-sm mb-4">{{ $rental->car->year }} · {{ ucfirst($rental->car->fuel) }}</p>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-cream/50">Pick Up</span><span>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</span></div>
                    <div class="flex justify-between"><span class="text-cream/50">Return</span><span>{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</span></div>
                    <div class="flex justify-between"><span class="text-cream/50">Duration</span><span>{{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} days</span></div>
                    <div class="flex justify-between"><span class="text-cream/50">Location</span><span>{{ $rental->pickup_location }}</span></div>
                    @if($rental->promo_code)
                    <div class="flex justify-between text-green-400"><span>Promo ({{ $rental->promo_code }})</span><span>-${{ number_format($rental->discount_amount, 0) }}</span></div>
                    @endif
                    <div class="border-t border-white/10 pt-3 flex justify-between">
                        <span class="text-cream/50">Rental</span>
                        <span>${{ number_format($rental->total_price, 0) }}</span>
                    </div>
                    @if($rental->deposit_amount > 0)
                    <div class="flex justify-between"><span class="text-cream/50">Deposit (refundable)</span><span>${{ number_format($rental->deposit_amount, 0) }}</span></div>
                    @endif
                    <div class="border-t border-white/10 pt-3 flex justify-between font-bold">
                        <span class="text-gold text-base">Total</span>
                        <span class="text-gold text-xl font-serif">${{ number_format($rental->total_price + $rental->deposit_amount, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire Stripe --}}
        <div>
            <h1 class="font-serif text-3xl text-cream mb-2">Secure Payment</h1>
            <p class="text-cream/40 text-sm mb-8">Your payment is secured by Stripe</p>

            @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6 text-red-400 text-sm">{{ session('error') }}</div>
            @endif

            <form id="payment-form">
                @csrf
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 mb-5">
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-3">Card Details</label>
                    <div id="card-element" class="py-3"></div>
                    <div id="card-errors" class="text-red-400 text-xs mt-2"></div>
                </div>

                <button id="submit-btn" type="submit"
                        class="w-full py-4 rounded-full bg-gold text-dark font-medium tracking-widest uppercase text-sm hover:bg-yellow-300 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Pay ${{ number_format($rental->total_price + $rental->deposit_amount, 0) }}
                </button>

                <p class="text-center text-cream/30 text-xs mt-4">
                    🔒 Secured by Stripe · Your data is never stored
                </p>
            </form>
        </div>
    </div>
</div>

<script>
const stripe = Stripe('{{ $stripeKey }}');
const elements = stripe.elements();
const cardElement = elements.create('card', {
    style: {
        base: { color: '#F5F2EE', fontFamily: 'Jost, sans-serif', fontSize: '16px', '::placeholder': { color: 'rgba(245,242,238,0.4)' } },
        invalid: { color: '#ef4444' }
    }
});
cardElement.mount('#card-element');
cardElement.on('change', e => {
    document.getElementById('card-errors').textContent = e.error ? e.error.message : '';
});

document.getElementById('payment-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Processing...';

    const { paymentIntent, error } = await stripe.confirmCardPayment('{{ $clientSecret }}', {
        payment_method: { card: cardElement }
    });

    if (error) {
        document.getElementById('card-errors').textContent = error.message;
        btn.disabled = false;
        btn.innerHTML = 'Pay ${{ number_format($rental->total_price + $rental->deposit_amount, 0) }}';
    } else if (paymentIntent.status === 'succeeded') {
        // Envoyer le payment_intent_id au serveur
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("client.payment.process", $rental) }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="payment_intent_id" value="${paymentIntent.id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
});
</script>
</body>
</html>