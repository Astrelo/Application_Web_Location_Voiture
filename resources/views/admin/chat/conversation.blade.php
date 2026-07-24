@extends('admin.layout')
@section('title', 'Chat with ' . $user->name)
@section('header', 'Chat with ' . $user->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" style="height: calc(100vh - 160px);">

    {{-- Liste clients --}}
    <div class="widget-card overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-white/10">
            <h3 class="text-cream text-sm font-medium">Conversations</h3>
        </div>
        <div class="flex-1 overflow-y-auto">
            @php $clients = \App\Models\User::whereHas('chatMessages')->get(); @endphp
            @foreach($clients as $client)
            <a href="{{ route('admin.chat.conversation', $client) }}"
               class="flex items-center gap-3 px-5 py-4 border-b border-white/5 hover:bg-white/5 transition-colors {{ $user->id === $client->id ? 'bg-gold/10 border-l-2 border-l-gold' : '' }}">
                <div class="w-10 h-10 rounded-full bg-gold/20 flex items-center justify-center shrink-0">
                    <span class="text-gold text-sm">{{ strtoupper(substr($client->name, 0, 1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-cream text-xs font-medium truncate">{{ $client->name }}</p>
                    <p class="text-cream/40 text-[10px] truncate">{{ $client->email }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Conversation --}}
    <div class="lg:col-span-2 widget-card overflow-hidden flex flex-col">
        {{-- Header --}}
        <div class="px-5 py-4 border-b border-white/10 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-gold/20 flex items-center justify-center">
                <span class="text-gold text-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            </div>
            <div>
                <p class="text-cream text-sm">{{ $user->name }}</p>
                <p class="text-cream/40 text-xs">{{ $user->email }}</p>
            </div>
        </div>

        {{-- Messages --}}
        <div id="chatMessages" class="flex-1 overflow-y-auto p-5 space-y-3">
            @foreach($messages as $msg)
            <div class="flex {{ $msg->is_admin ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%]">
                    @if(!$msg->is_admin)
                    <p class="text-[10px] text-cream/30 mb-1 ml-1">{{ $user->name }}</p>
                    @endif
                    <div class="px-4 py-2.5 rounded-2xl text-sm
                        {{ $msg->is_admin ? 'bg-gold text-dark rounded-tr-sm' : 'bg-white/10 text-cream rounded-tl-sm' }}">
                        {{ $msg->message }}
                    </div>
                    <p class="text-[10px] text-cream/20 mt-1 {{ $msg->is_admin ? 'text-right mr-1' : 'ml-1' }}">
                        {{ $msg->created_at->format('H:i') }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Input --}}
        <div class="px-5 py-4 border-t border-white/10 flex items-end gap-3">
            <textarea id="adminMessage" rows="1"
                      placeholder="Reply to {{ $user->name }}..."
                      class="flex-1 bg-white/5 border border-white/20 rounded-xl px-4 py-3 text-cream text-sm outline-none resize-none focus:border-gold transition-colors placeholder-cream/30 max-h-28"
                      oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
            <button onclick="sendReply()"
                    class="w-10 h-10 rounded-full bg-gold text-dark flex items-center justify-center hover:bg-gold-lt transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
function sendReply() {
    const input = document.getElementById('adminMessage');
    const message = input.value.trim();
    if (!message) return;

    fetch('{{ route("admin.chat.send", $user) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ message })
    })
    .then(r => r.json())
    .then(() => { input.value = ''; input.style.height = 'auto'; location.reload(); });
}

document.getElementById('adminMessage').addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendReply(); }
});

// Scroll au bas
const msgs = document.getElementById('chatMessages');
msgs.scrollTop = msgs.scrollHeight;
</script>
@endsection