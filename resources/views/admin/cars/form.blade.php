@extends('admin.layout')
@section('title', isset($car) ? 'Edit Car' : 'Add Car')
@section('header', isset($car) ? 'Edit ' . $car->full_name : 'Add New Vehicle')

@section('content')
<div class="max-w-3xl">
    <form method="POST"
          action="{{ isset($car) ? route('admin.cars.update', $car) : route('admin.cars.store') }}">
        @csrf
        @if(isset($car)) @method('PUT') @endif

        @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
            @foreach($errors->all() as $error)
            <p class="text-red-400 text-sm">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <div class="bg-white/5 rounded-2xl border border-white/10 p-6 space-y-5">

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Brand *</label>
                    <input type="text" name="brand" value="{{ old('brand', $car->brand ?? '') }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Model *</label>
                    <input type="text" name="model" value="{{ old('model', $car->model ?? '') }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Year *</label>
                    <input type="number" name="year" value="{{ old('year', $car->year ?? date('Y')) }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Seats *</label>
                    <input type="number" name="seats" value="{{ old('seats', $car->seats ?? 4) }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Horsepower</label>
                    <input type="number" name="horsepower" value="{{ old('horsepower', $car->horsepower ?? '') }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Category *</label>
                    <select name="category" class="w-full bg-dark border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold">
                        @foreach(['sport','luxury','suv','sedan'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $car->category ?? '') === $cat ? 'selected' : '' }}>
                            {{ ucfirst($cat) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Transmission *</label>
                    <select name="transmission" class="w-full bg-dark border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold">
                        <option value="automatic" {{ old('transmission', $car->transmission ?? '') === 'automatic' ? 'selected' : '' }}>Automatic</option>
                        <option value="manual"    {{ old('transmission', $car->transmission ?? '') === 'manual'    ? 'selected' : '' }}>Manual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Fuel *</label>
                    <select name="fuel" class="w-full bg-dark border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold">
                        @foreach(['petrol','diesel','electric','hybrid'] as $f)
                        <option value="{{ $f }}" {{ old('fuel', $car->fuel ?? '') === $f ? 'selected' : '' }}>
                            {{ ucfirst($f) }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Price/day ($) *</label>
                    <input type="number" name="price_per_day" value="{{ old('price_per_day', $car->price_per_day ?? '') }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Deposit ($)</label>
                    <input type="number" name="deposit" value="{{ old('deposit', $car->deposit ?? '') }}"
                           class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
                </div>
                <div>
                    <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Drive Type</label>
                    <select name="drive_type" class="w-full bg-dark border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold">
                        <option value="">—</option>
                        @foreach(['RWD','AWD','FWD'] as $d)
                        <option value="{{ $d }}" {{ old('drive_type', $car->drive_type ?? '') === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Image URL</label>
                <input type="url" name="image" value="{{ old('image', $car->image ?? '') }}"
                       placeholder="https://..."
                       class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors">
            </div>

            <div>
                <label class="block text-cream/50 text-xs tracking-widest uppercase mb-2">Description</label>
                <textarea name="description" rows="3"
                          class="w-full bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none focus:border-gold transition-colors resize-none">{{ old('description', $car->description ?? '') }}</textarea>
            </div>

            <div class="flex gap-8">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="available" value="1" {{ old('available', $car->available ?? true) ? 'checked' : '' }}
                           class="w-4 h-4 accent-gold">
                    <span class="text-cream text-sm">Available</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="featured" value="1" {{ old('featured', $car->featured ?? false) ? 'checked' : '' }}
                           class="w-4 h-4 accent-gold">
                    <span class="text-cream text-sm">Featured (carousel)</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit"
                    class="px-8 py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
                {{ isset($car) ? 'Update Car' : 'Add Car' }}
            </button>
            <a href="{{ route('admin.cars.index') }}"
               class="px-8 py-3 rounded-full border border-white/20 text-cream/60 text-xs tracking-widest uppercase hover:border-white/40 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection