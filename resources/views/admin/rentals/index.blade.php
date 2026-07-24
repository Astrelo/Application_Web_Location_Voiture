@extends('admin.layout')
@section('title', 'Rentals')
@section('header', 'Reservations')

@section('content')
<div class="bg-white/5 rounded-2xl border border-white/10 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/10">
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">#</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Client</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Car</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Dates</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Total</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Status</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rentals as $rental)
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="px-6 py-4 text-cream/50 text-sm">#{{ $rental->id }}</td>
                <td class="px-6 py-4 text-cream text-sm">{{ $rental->user->name }}</td>
                <td class="px-6 py-4 text-cream text-sm">{{ $rental->car->full_name }}</td>
                <td class="px-6 py-4 text-cream/60 text-xs">
                    {{ \Carbon\Carbon::parse($rental->start_date)->format('d M') }}
                    → {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                </td>
                <td class="px-6 py-4 text-gold text-sm">${{ number_format($rental->total_price, 0) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $rental->status === 'confirmed'  ? 'bg-green-500/20 text-green-400' : '' }}
                        {{ $rental->status === 'pending'    ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                        {{ $rental->status === 'cancelled'  ? 'bg-red-500/20 text-red-400' : '' }}
                        {{ $rental->status === 'active'     ? 'bg-blue-500/20 text-blue-400' : '' }}
                        {{ $rental->status === 'completed'  ? 'bg-white/10 text-cream/60' : '' }}">
                        {{ ucfirst($rental->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.rentals.show', $rental) }}"
                       class="px-3 py-1 rounded-full border border-gold/40 text-gold text-xs hover:bg-gold hover:text-dark transition-colors">
                        Manage
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-white/10">{{ $rentals->links() }}</div>
</div>
@endsection