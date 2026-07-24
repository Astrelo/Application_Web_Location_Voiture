@extends('admin.layout')
@section('title', 'Vehicles')
@section('header', 'Vehicles')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-cream/50 text-sm">{{ $cars->total() }} vehicles total</p>
    <a href="{{ route('admin.cars.create') }}"
       class="px-6 py-2.5 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
        + Add Vehicle
    </a>
</div>

<div class="bg-white/5 rounded-2xl border border-white/10 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/10">
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Car</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Category</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Price/day</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Status</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Featured</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cars as $car)
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $car->image }}" class="w-12 h-10 rounded-lg object-cover">
                        <div>
                            <p class="text-cream text-sm">{{ $car->full_name }}</p>
                            <p class="text-cream/40 text-xs">{{ $car->year }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-cream/60 text-sm capitalize">{{ $car->category }}</td>
                <td class="px-6 py-4 text-gold text-sm">${{ number_format($car->price_per_day, 0) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs {{ $car->available ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                        {{ $car->available ? 'Available' : 'Unavailable' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-xs {{ $car->featured ? 'text-gold' : 'text-cream/30' }}">
                        {{ $car->featured ? '★ Yes' : '—' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.cars.edit', $car) }}"
                           class="px-3 py-1 rounded-full border border-gold/40 text-gold text-xs hover:bg-gold hover:text-dark transition-colors">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.cars.destroy', $car) }}"
                              onsubmit="return confirm('Delete this car?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-full border border-red-500/40 text-red-400 text-xs hover:bg-red-500/20 transition-colors">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-white/10">
        {{ $cars->links() }}
    </div>
</div>
@endsection