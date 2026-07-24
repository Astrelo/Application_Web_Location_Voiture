@extends('admin.layout')
@section('title', 'Rental #' . $rental->id)
@section('header', 'Reservation #' . $rental->id)

@section('content')
<div class="max-w-3xl grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white/5 rounded-2xl border border-white/10 overflow-hidden">
        <img src="{{ $rental->car->image }}" class="w-full h-44 object-cover">
        <div class="p-5">
            <h3 class="font-serif text-xl text-cream mb-1">{{ $rental->car->full_name }}</h3>
            <p class="text-gold">${{ number_format($rental->car->price_per_day, 0) }}/day</p>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white/5 rounded-2xl border border-white/10 p-5 space-y-3">
            <h3 class="font-serif text-lg text-cream mb-3">Details</h3>
            <div class="flex justify-between text-sm"><span class="text-cream/50">Client</span><span class="text-cream">{{ $rental->user->name }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-cream/50">Email</span><span class="text-cream">{{ $rental->user->email }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-cream/50">Pick Up</span><span class="text-cream">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-cream/50">Return</span><span class="text-cream">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-cream/50">Location</span><span class="text-cream text-right">{{ $rental->pickup_location }}</span></div>
            <div class="flex justify-between text-sm border-t border-white/10 pt-3"><span class="text-cream/50">Total</span><span class="text-gold font-serif text-xl">${{ number_format($rental->total_price, 0) }}</span></div>
        </div>

        {{-- Changer le statut --}}
        <div class="bg-white/5 rounded-2xl border border-white/10 p-5">
            <h3 class="text-cream text-sm mb-3">Update Status</h3>
            <form method="POST" action="{{ route('admin.rentals.status', $rental) }}" class="flex gap-3">
                @csrf @method('PATCH')
                <select name="status" class="flex-1 bg-dark border border-white/20 rounded-xl px-4 py-2 text-cream text-sm outline-none focus:border-gold">
                    @foreach(['pending','confirmed','active','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ $rental->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gold text-dark text-xs font-medium tracking-wider hover:bg-gold-lt transition-colors">
                    Update
                </button>
            </form>
        </div>
    </div>
</div>
@endsection