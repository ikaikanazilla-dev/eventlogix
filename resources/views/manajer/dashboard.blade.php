@extends('layouts.app')

@section('title', 'Ringkasan Eksekutif')
@section('page_title', 'RINGKASAN EKSEKUTIF')

@section('content')
<div class="space-y-8 max-w-[1600px] mx-auto">
    <!-- Filter Periode -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-gray-400 text-sm">Analitik menyeluruh inventaris, utilisasi aset event, dan pemenuhan logistik.</p>
        <div class="inline-flex items-center bg-surface border border-white/10 rounded-lg p-1 self-start">
            <a href="{{ route('manajer.dashboard', ['period' => 'month']) }}" class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ $period === 'month' ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">Bulan Ini</a>
            <a href="{{ route('manajer.dashboard', ['period' => 'quarter']) }}" class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ $period === 'quarter' ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">Kuartal Terakhir</a>
            <a href="{{ route('manajer.dashboard', ['period' => 'ytd']) }}" class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ $period === 'ytd' ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">Tahun Berjalan</a>
        </div>
    </div>

    <!-- 5 KPI Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
        <div class="bg-surface border border-white/5 rounded-[24px] p-6">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Inventaris</span>
                <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center text-gray-400"><iconify-icon icon="lucide:package" class="text-xl"></iconify-icon></div>
            </div>
            <div class="font-display text-4xl text-white tabular-nums">{{ number_format($metrics['total_inventory']) }}</div>
        </div>

        <div class="bg-surface border border-white/5 rounded-[24px] p-6">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Event</span>
                <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center text-gray-400"><iconify-icon icon="lucide:calendar" class="text-xl"></iconify-icon></div>
            </div>
            <div class="font-display text-4xl text-white tabular-nums">{{ number_format($metrics['total_events']) }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ $activeEventsCount }} aktif saat ini</div>
        </div>

        <div class="bg-crimson-gradient rounded-[24px] p-6 shadow-lg">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold text-white/80 uppercase tracking-wider">Utilisasi Aset</span>
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white"><iconify-icon icon="lucide:activity" class="text-xl"></iconify-icon></div>
            </div>
            <div class="font-display text-4xl text-white tabular-nums">{{ $metrics['utilization_rate'] }}%</div>
            <div class="text-xs text-white/75 mt-1">Sedang dipinjam untuk event</div>
        </div>

        <div class="bg-surface border border-white/5 rounded-[24px] p-6">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Aktivitas Logistik</span>
                <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center text-gray-400"><iconify-icon icon="lucide:truck" class="text-xl"></iconify-icon></div>
            </div>
            <div class="font-display text-4xl text-white tabular-nums">{{ number_format($metrics['logistics_activity']) }}</div>
        </div>

        <div class="bg-surface border border-white/5 rounded-[24px] p-6">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tingkat Pemenuhan</span>
                <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center text-green-400"><iconify-icon icon="lucide:check-circle-2" class="text-xl"></iconify-icon></div>
            </div>
            <div class="font-display text-4xl text-green-400 tabular-nums">{{ $metrics['fulfillment_rate'] }}%</div>
        </div>
    </div>

    <!-- Charts & Approval Queue -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-surface rounded-[24px] border border-white/5 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-display text-lg uppercase tracking-wide">Tren Permintaan Logistik Bulanan</h3>
                <a href="{{ route('reports.index') }}" class="text-xs text-crimson-400 hover:underline">Buka Laporan Lengkap</a>
            </div>
            <div class="h-72">
                <canvas id="managerTrendChart"></canvas>
            </div>
        </div>

        <div class="bg-surface rounded-[24px] border border-white/5 p-6">
            <h3 class="font-display text-lg uppercase tracking-wide mb-6">Statistik Kondisi Aset</h3>
            <div class="h-52 mb-6">
                <canvas id="managerConditionChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-elevated/60 flex justify-between"><span>Baik</span><span class="font-bold text-green-400">{{ $conditionStats['baik'] }}</span></div>
                <div class="p-3 rounded-xl bg-elevated/60 flex justify-between"><span>Rusak Ringan</span><span class="font-bold text-yellow-400">{{ $conditionStats['rusak_ringan'] }}</span></div>
                <div class="p-3 rounded-xl bg-elevated/60 flex justify-between"><span>Rusak Berat</span><span class="font-bold text-red-400">{{ $conditionStats['rusak_berat'] }}</span></div>
                <div class="p-3 rounded-xl bg-elevated/60 flex justify-between"><span>Perbaikan</span><span class="font-bold text-blue-400">{{ $conditionStats['dalam_perbaikan'] }}</span></div>
            </div>
        </div>
    </div>

    <!-- Approval Queue & Activity Feed -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="font-display text-lg uppercase tracking-wide">Antrian Persetujuan</h3>
                <a href="{{ route('logistics.index') }}" class="text-xs text-gray-400 hover:text-white">Semua Permintaan</a>
            </div>
            <div class="divide-y divide-white/5">
                @forelse($approvalQueue as $req)
                    <div class="p-4 flex items-center justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-white">{{ $req->request_number }} - {{ $req->event->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">Oleh {{ $req->coordinator->name ?? '-' }} &middot; {{ $req->details->sum('requested_qty') }} unit</div>
                        </div>
                        <a href="{{ route('logistics.show', $req) }}" class="px-3 py-1.5 rounded-lg bg-crimson-500 text-xs font-semibold text-white hover:bg-crimson-400">Tinjau</a>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-gray-500">Tidak ada permintaan menunggu persetujuan.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="font-display text-lg uppercase tracking-wide">Aktivitas Sistem Terkini</h3>
                <a href="{{ route('activity-logs.index') }}" class="text-xs text-gray-400 hover:text-white">Log Audit</a>
            </div>
            <div class="divide-y divide-white/5">
                @forelse($recentActivities as $act)
                    <div class="p-4">
                        <div class="text-sm text-white">{{ $act->summary }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $act->user->name ?? 'System' }} &middot; {{ $act->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-gray-500">Belum ada log aktivitas.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;

    const trendEl = document.getElementById('managerTrendChart');
    if (trendEl) {
        const labels = @json(array_keys($monthlyTrends));
        const data = @json(array_values($monthlyTrends));
        new Chart(trendEl, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['No Data'],
                datasets: [{
                    label: 'Permintaan Logistik',
                    data: data.length ? data : [0],
                    borderColor: '#E11D48',
                    backgroundColor: 'rgba(225, 29, 72, 0.15)',
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#A3A3A3' } } },
                scales: {
                    x: { ticks: { color: '#737373' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { beginAtZero: true, ticks: { color: '#737373', precision: 0 }, grid: { color: 'rgba(255,255,255,0.05)' } }
                }
            }
        });
    }

    const condEl = document.getElementById('managerConditionChart');
    if (condEl) {
        new Chart(condEl, {
            type: 'doughnut',
            data: {
                labels: ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Perbaikan'],
                datasets: [{
                    data: [{{ $conditionStats['baik'] }}, {{ $conditionStats['rusak_ringan'] }}, {{ $conditionStats['rusak_berat'] }}, {{ $conditionStats['dalam_perbaikan'] }}],
                    backgroundColor: ['#22c55e', '#eab308', '#ef4444', '#3b82f6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
@endpush
