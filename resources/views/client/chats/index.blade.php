<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Chat – Renc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { colors: { gold: '#C8A97E', dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE' }, fontFamily: { serif: ['"Cormorant Garamond"', 'serif'], sans: ['Jost', 'sans-serif'] } } } }</script>
</head>
<body class="bg-dark text-cream font-sans min-h-screen flex flex-col">

    <nav class="h-[70px] flex items-center justify-between px-6 border-b border-white/10 shrink-0">
        <a href="{{ route('home') }}" class="font-serif font-light text-xl tracking-[.2em] uppercase text-cream">renc</a>
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-cream/70 text-xs tracking-widest uppercase hover:text-gold transition-colors">← Dashboard</a>
        </div>
    </nav>

    <div class="flex-1 max-w-2xl w-full mx-auto px-4 py-8 flex flex-col">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-6 bg-white/5 rounded-2xl p-4 border border-white/10">
            <div class="w-12 h-12 rounded-full bg-gold/20 border border-gold/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <div>
                <p class="text-cream text-sm font-medium">Renc Support</p>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                    <span class="text-cream/40 text-xs">Online · Usually replies within 1 hour</span>
                </div>
            </div>
        </div>

        {{-- Messages --}}
        <div id="chatMessages" class="flex-1 overflow-y-auto space-y-3 mb-4 min-h-[400px] max-h-[500px] pr-1">
            <div class="text-center text-cream/20 text-xs py-4">Loading messages...</div>
        </div>

        {{-- Input --}}
        <div class="bg-white/5 rounded-2xl border border-white/10 p-3 flex items-end gap-3">
            <textarea id="messageInput"
                      placeholder="Type your message..."
                      rows="1"
                      class="flex-1 bg-transparent text-cream text-sm outline-none resize-none placeholder-cream/30 max-h-28"
                      oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
            <button onclick="sendMessage()"
                    class="w-10 h-10 rounded-full bg-gold text-dark flex items-center justify-center hover:bg-gold-lt transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </div>

        <p class="text-center text-cream/20 text-[10px] mt-2">Messages are monitored by our support team</p>
    </div>

    <script>
    const csrfToken = '{{ csrf_token() }}';

    function formatTime(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    }

    function renderMessages(messages) {
        const container = document.getElementById('chatMessages');
        if (!messages.length) {
            container.innerHTML = `
                <div class="text-center py-12">
                    <div class="text-4xl mb-3">💬</div>
                    <p class="text-cream/30 text-sm">No messages yet. Say hello!</p>
                </div>`;
            return;
        }
        container.innerHTML = messages.map(msg => `
            <div class="flex ${msg.is_admin ? 'justify-start' : 'justify-end'}">
                <div class="max-w-[75%]">
                    ${msg.is_admin ? '<p class="text-[10px] text-cream/30 mb-1 ml-1">Renc Support</p>' : ''}
                    <div class="px-4 py-2.5 rounded-2xl text-sm
                        ${msg.is_admin
                            ? 'bg-white/10 text-cream rounded-tl-sm'
                            : 'bg-gold text-dark rounded-tr-sm'}">
                        ${msg.message}
                    </div>
                    <p class="text-[10px] text-cream/20 mt-1 ${msg.is_admin ? 'ml-1' : 'text-right mr-1'}">${formatTime(msg.created_at)}</p>
                </div>
            </div>`).join('');
        container.scrollTop = container.scrollHeight;
    }

    function loadMessages() {
        fetch('{{ route("client.chat.messages") }}')
            .then(r => r.json())
            .then(renderMessages)
            .catch(() => {});
    }

    function sendMessage() {
        const input = document.getElementById('messageInput');
        const message = input.value.trim();
        if (!message) return;

        fetch('{{ route("client.chat.send") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ message })
        })
        .then(r => r.json())
        .then(() => { input.value = ''; input.style.height = 'auto'; loadMessages(); })
        .catch(e => console.error(e));
    }

    document.getElementById('messageInput').addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
    });

    loadMessages();
    setInterval(loadMessages, 5000); // Refresh toutes les 5 secondes
    </script>
</body>
</html>