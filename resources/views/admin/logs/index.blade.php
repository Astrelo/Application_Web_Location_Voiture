@extends('admin.layout')
@section('title', 'Activity Logs')
@section('header', 'Activity Logs')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-cream/50 text-sm">{{ $logs->total() }} entries</p>
    <a href="{{ route('admin.logs.export') }}"
       class="px-6 py-2.5 rounded-full border border-gold/40 text-gold text-xs font-medium tracking-widest uppercase hover:bg-gold hover:text-dark transition-colors">
        Export CSV
    </a>
</div>

<div class="widget-card overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/10">
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Time</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">User</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Action</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">Model</th>
                <th class="text-left px-6 py-3 text-cream/40 text-xs tracking-widest uppercase">IP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="px-6 py-3 text-cream/40 text-xs">{{ $log->created_at->diffForHumans() }}</td>
                <td class="px-6 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-gold/20 flex items-center justify-center shrink-0">
                            <span class="text-gold text-[9px]">{{ substr($log->user?->name ?? 'S', 0, 1) }}</span>
                        </div>
                        <span class="text-cream text-xs">{{ $log->user?->name ?? 'System' }}</span>
                    </div>
                </td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 rounded-full text-[10px] bg-gold/10 text-gold font-mono">
                        {{ $log->action }}
                    </span>
                </td>
                <td class="px-6 py-3 text-cream/50 text-xs">
                    {{ $log->model ? $log->model . ' #' . $log->model_id : '—' }}
                </td>
                <td class="px-6 py-3 text-cream/30 text-xs font-mono">{{ $log->ip_address ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-10 text-center text-cream/30 text-sm">No activity yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-white/10">{{ $logs->links() }}</div>
</div>
@endsection