@extends('admin.layout')
@section('title', 'Support Chat')
@section('header', 'Support Chat')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" style="height: calc(100vh - 160px);">

    {{-- Liste clients --}}
    <div class="widget-card overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-white/10">
            <h3 class="text-cream text-sm font-medium">Conversations</h3>
            <p class="text-cream/30 text-xs mt-0.5">{{ $clients->count() }} clients</p>
        </div>
        <div class="flex-1 overflow-y-auto">
            @forelse($clients as $client)
            <a href="{{ route('admin.chat.conversation', $client) }}"
               class="flex items-center gap-3 px-5 py-4 border-b border-white/5 hover:bg-white/5 transition-colors {{ request()->route('user')?->id === $client->id ? 'bg-gold/10 border-l-2 border-gold' : '' }}">
                <div class="w-10 h-10 rounded-full bg-gold/20 flex items-center justify-center shrink-0">
                    <span class="text-gold text-sm">{{ strtoupper(substr($client->name, 0, 1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-cream text-xs font-medium truncate">{{ $client->name }}</p>
                    <p class="text-cream/40 text-[10px] truncate">{{ $client->email }}</p>
                </div>
                @if($client->unread_count > 0)
                <span class="w-5 h-5 rounded-full bg-gold text-dark text-[10px] font-bold flex items-center justify-center shrink-0">
                    {{ $client->unread_count }}
                </span>
                @endif
            </a>
            @empty
            <div class="text-center py-12 text-cream/30 text-sm">No conversations yet.</div>
            @endforelse
        </div>
    </div>

    {{-- Zone message --}}
    <div class="lg:col-span-2 widget-card overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-white/10">
            <p class="text-cream text-sm">Select a conversation</p>
        </div>
        <div class="flex-1 flex items-center justify-center">
            <div class="text-center text-cream/20">
                <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <p class="text-sm">Choose a client to start chatting</p>
            </div>
        </div>
    </div>
</div>
@endsection