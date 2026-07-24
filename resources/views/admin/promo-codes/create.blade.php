@extends('admin.layout')
@section('title', 'Create Promo Code')
@section('header', 'Create Promo Code')

@section('content')
<div class="max-w-xl">
    <form method="POST" action="{{ route('admin.promo-codes.store') }}">
        @csrf

        @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/20 rounded-2xl p-4 mb-6">
            @foreach($errors->all() as $error)
            <p class="text-red-400 text-sm">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <div class="widget-card p-6 space-y-5">

            <div>
                <label class="block text-cream/50 text-xs tracking-widests uppercase mb-2">Code *</label>
                <input type="text" name="code" value="{{ old('code') }}"
                       placeholder="ex: RENC20"
                       class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-gold font-mono font-bold tracking-widest uppercase text-sm outline-none focus:border-gold transition-colors"
                       style="text-transform:uppercase"
                       oninput="this.value = this.value.toUpperCase()">
                <p class="text-cream/30 text-xs mt-1">Will be automatically uppercased</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Type *</label>
                    <select name="type" class="w-full bg-dark border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold">
                        <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed"      {{ old('type') === 'fixed'      ? 'selected' : '' }}>Fixed Amount ($)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Value *</label>
                    <input type="number" name="value" value="{{ old('value') }}"
                           placeholder="20" step="0.01" min="0"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Max Uses</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses') }}"
                           placeholder="Leave empty = unlimited" min="1"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Expires At</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at') }}"
                           min="{{ now()->addDay()->format('Y-m-d') }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
            </div>

        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit"
                    class="px-8 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
                Create Code
            </button>
            <a href="{{ route('admin.promo-codes.index') }}"
               class="px-8 py-3 rounded-full border border-white/20 text-cream/60 text-xs tracking-widest uppercase hover:border-white/40 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection