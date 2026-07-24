@extends('admin.layout')
@section('title', 'Promo Codes')
@section('header', 'Promo Codes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-cream/50 text-sm">{{ $codes->total() }} codes total</p>
    <a href="{{ route('admin.promo-codes.create') }}"
       class="px-6 py-2.5 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
        + New Code
    </a>
</div>

<div class="widget-card overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/10">
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Code</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Type</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Value</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Uses</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Expires</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Status</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($codes as $code)
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="px-6 py-4">
                    <span class="font-mono text-gold text-sm font-bold tracking-widest">{{ $code->code }}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs {{ $code->type === 'percentage' ? 'bg-blue-500/20 text-blue-400' : 'bg-green-500/20 text-green-400' }}">
                        {{ ucfirst($code->type) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-cream text-sm">
                    @if($code->type === 'percentage')
                        {{ $code->value }}%
                    @else
                        ${{ number_format($code->value, 0) }}
                    @endif
                </td>
                <td class="px-6 py-4 text-cream/60 text-sm">
                    {{ $code->used_count }}
                    @if($code->max_uses) / {{ $code->max_uses }} @else / ∞ @endif
                </td>
                <td class="px-6 py-4 text-cream/60 text-xs">
                    {{ $code->expires_at ? $code->expires_at->format('d M Y') : '—' }}
                </td>
                <td class="px-6 py-4">
                    @if($code->isValid())
                    <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Active</span>
                    @else
                    <span class="px-2 py-1 rounded-full text-xs bg-red-500/20 text-red-400">Expired</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <form method="POST" action="{{ route('admin.promo-codes.destroy', $code) }}"
                          onsubmit="return confirm('Delete this code?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1 rounded-full border border-red-500/40 text-red-400 text-xs hover:bg-red-500/20 transition-colors">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-10 text-center text-cream/30 text-sm">No promo codes yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-white/10">{{ $codes->links() }}</div>
</div>
@endsection