@extends('admin.layout')
@section('title', 'Users')
@section('header', 'Users')

@section('content')
<div class="bg-white/5 rounded-2xl border border-white/10 overflow-hidden">

{{-- Ajouter un admin --}}
<div class="widget-card p-5 mb-5">
    <h3 class="text-cream text-sm font-medium mb-4">Add Administrator</h3>
    @if($errors->any())
    <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-3 mb-4">
        @foreach($errors->all() as $e)<p class="text-red-400 text-xs">{{ $e }}</p>@endforeach
    </div>
    @endif
    <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="name" placeholder="Full name" value="{{ old('name') }}"
               class="bg-white/5 border border-white/20 rounded-xl px-4 py-2.5 text-cream text-sm outline-none focus:border-gold transition-colors">
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
               class="bg-white/5 border border-white/20 rounded-xl px-4 py-2.5 text-cream text-sm outline-none focus:border-gold transition-colors">
        <input type="password" name="password" placeholder="Password"
               class="bg-white/5 border border-white/20 rounded-xl px-4 py-2.5 text-cream text-sm outline-none focus:border-gold transition-colors">
        <button type="submit"
                class="px-6 py-2.5 rounded-xl bg-gold text-dark text-xs font-medium tracking-widest uppercase hover:bg-gold-lt transition-colors">
            Add Admin
        </button>
    </form>
</div>
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/10">
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">#</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Name</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Email</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Rentals</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Joined</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="px-6 py-4 text-cream/50 text-sm">{{ $user->id }}</td>
                <td class="px-6 py-4 text-cream text-sm">{{ $user->name }}</td>
                <td class="px-6 py-4 text-cream/60 text-sm">{{ $user->email }}</td>
                <td class="px-6 py-4 text-gold text-sm">{{ $user->rentals_count }}</td>
                <td class="px-6 py-4 text-cream/40 text-xs">{{ $user->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-white/10">{{ $users->links() }}</div>
</div>
@endsection