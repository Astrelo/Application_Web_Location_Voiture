<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', dark: '#0D0D0D', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
    <style>
        @keyframes checkmark { 0% { stroke-dashoffset: 100; } 100% { stroke-dashoffset: 0; } }
        @keyframes scaleIn { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .check-circle { animation: scaleIn 0.5s cubic-bezier(0.34,1.56,0.64,1) 0.3s both; }
        .check-path { stroke-dasharray: 100; stroke-dashoffset: 100; animation: checkmark 0.6s ease 0.8s forwards; }
    </style>
</head>
<body class="bg-dark text-cream font-sans min-h-screen flex items-center justify-center">
    <div class="max-w-lg w-full mx-4 text-center">
        <div class="check-circle w-24 h-24 mx-auto mb-6 bg-green-500/20 border-2 border-green-500/40 rounded-full flex items-center justify-center">
            <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none">
                <path class="check-path" d="M5 13l4 4L19 7" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <h1 class="font-serif text-4xl text-cream mb-2" style="animation: scaleIn 0.5s ease 0.6s both; opacity:0">Payment Successful!</h1>
        <p class="text-cream/50 text-sm mb-8" style="animation: scaleIn 0.5s ease 0.8s both; opacity:0">
            Your reservation <strong class="text-gold">#{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}</strong> is confirmed.<br>
            A confirmation email has been sent to {{ $rental->user->email }}
        </p>

        <div class="bg-white/5 rounded-2xl border border-white/10 p-6 mb-8 text-left" style="animation: scaleIn 0.5s ease 1s both; opacity:0">
            <div class="flex items-center gap-4 mb-4">
                <img src="{{ $rental->car->image }}" class="w-16 h-12 rounded-lg object-cover">
                <div>
                    <div class="text-cream font-medium">{{ $rental->car->full_name }}</div>
                    <div class="text-gold text-sm">${{ number_format($rental->total_price, 0) }}</div>
                </div>
            </div>
            <div class="text-sm text-cream/50 space-y-1">
                <div>📅 {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }} → {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</div>
                <div>📍 {{ $rental->pickup_location }}</div>
            </div>
        </div>

        <div class="flex gap-3 justify-center" style="animation: scaleIn 0.5s ease 1.2s both; opacity:0">
            <a href="{{ route('client.rentals.invoice', $rental) }}"
               class="px-6 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-yellow-300 transition-colors">
                Download Receipt PDF
            </a>
            <a href="{{ route('dashboard') }}"
               class="px-6 py-3 rounded-full border border-white/20 text-cream/70 text-xs tracking-widest uppercase hover:border-gold hover:text-gold transition-colors">
                My Dashboard
            </a>
        </div>
    </div>
</body>
</html>