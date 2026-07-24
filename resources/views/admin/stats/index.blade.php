@extends('admin.layout')
@section('title', 'Statistics')
@section('header', 'Detailed Statistics')

@section('content')
<div class="grid grid-cols-12 gap-4 mb-6" id="statsGrid">
    <div class="col-span-12 text-center text-cream/30 py-20">
        <svg class="w-8 h-8 mx-auto mb-3 animate-spin text-gold" fill="none" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/>
            <path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
        Loading statistics...
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
fetch('{{ route("admin.stats.data") }}')
    .then(r => r.json())
    .then(data => {
        document.getElementById('statsGrid').innerHTML = `
        <div class="col-span-12 grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div class="widget-card p-5">
                <p class="text-cream/40 text-[10px] tracking-widests uppercase mb-2">Total Revenue</p>
                <p class="font-serif text-3xl text-gold">$${Number(data.total_revenue).toLocaleString()}</p>
            </div>
            <div class="widget-card p-5">
                <p class="text-cream/40 text-[10px] tracking-widest uppercase mb-2">Total Rentals</p>
                <p class="font-serif text-3xl text-cream">${data.total_rentals}</p>
            </div>
            <div class="widget-card p-5">
                <p class="text-cream/40 text-[10px] tracking-widest uppercase mb-2">Clients</p>
                <p class="font-serif text-3xl text-cream">${data.total_clients}</p>
            </div>
            <div class="widget-card p-5">
                <p class="text-cream/40 text-[10px] tracking-widest uppercase mb-2">Fleet Occupancy</p>
                <p class="font-serif text-3xl text-gold">${data.occupancy_rate}%</p>
            </div>
        </div>

        <div class="col-span-12 grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="widget-card p-5">
                <h3 class="text-cream text-sm font-medium mb-4">Revenue by Month</h3>
                <canvas id="revenueChart" height="200"></canvas>
            </div>
            <div class="widget-card p-5">
                <h3 class="text-cream text-sm font-medium mb-4">Rentals by Status</h3>
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>

        <div class="col-span-12 grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
            <div class="widget-card p-5">
                <h3 class="text-cream text-sm font-medium mb-4">Top Vehicles</h3>
                ${data.top_cars.map((c,i) => `
                    <div class="flex items-center gap-3 py-2 border-b border-white/5">
                        <span class="text-cream/20 text-xs w-4">${i+1}</span>
                        <div class="flex-1">
                            <p class="text-cream text-xs">${c.brand} ${c.model}</p>
                            <p class="text-cream/30 text-[10px]">${c.rentals_count} rentals</p>
                        </div>
                        <span class="text-gold text-xs">$${Number(c.total_revenue||0).toLocaleString()}</span>
                    </div>`).join('')}
            </div>
            <div class="widget-card p-5">
                <h3 class="text-cream text-sm font-medium mb-4">Top Clients</h3>
                ${data.top_clients.map((u,i) => `
                    <div class="flex items-center gap-3 py-2 border-b border-white/5">
                        <span class="text-cream/20 text-xs w-4">${i+1}</span>
                        <div class="w-7 h-7 rounded-full bg-gold/20 flex items-center justify-center shrink-0">
                            <span class="text-gold text-[10px]">${u.name[0]}</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-cream text-xs">${u.name}</p>
                            <p class="text-cream/30 text-[10px]">${u.rentals_count} rentals</p>
                        </div>
                        <span class="text-gold text-xs">$${Number(u.total_spent||0).toLocaleString()}</span>
                    </div>`).join('')}
            </div>
        </div>
        `;

        // Revenue chart
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: data.revenue_by_month.map(m => m.month),
                datasets: [{
                    label: 'Revenue ($)',
                    data: data.revenue_by_month.map(m => m.total),
                    backgroundColor: 'rgba(200,169,126,0.5)',
                    borderColor: '#C8A97E',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(255,255,255,0.05)' } }, y: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(255,255,255,0.05)' } } } }
        });

        // Status chart
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: data.rentals_by_status.map(s => s.status),
                datasets: [{
                    data: data.rentals_by_status.map(s => s.count),
                    backgroundColor: ['#C8A97E','#22c55e','#3b82f6','#9ca3af','#ef4444'],
                }]
            },
            options: { responsive: true, plugins: { legend: { labels: { color: '#9ca3af' } } } }
        });
    });
</script>
@endsection