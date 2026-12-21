@extends('layouts.app')

@section('title', 'Dasbor Admin Gudang')
@section('page_title', 'RINGKASAN GUDANG')

@section('content')
<div class="space-y-8">
    <!-- Aksi Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <p class="text-gray-400 text-sm sm:text-base">Pantau inventaris, ketersediaan stok, dan kondisi peralatan gudang.</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('inventory.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-crimson-500 text-white font-semibold text-sm hover:bg-crimson-400 transition-all duration-300 shadow-[0_4px_20px_rgba(225,29,72,0.3)] hover:-translate-y-0.5">
                <iconify-icon icon="lucide:plus"></iconify-icon>
                Tambah Barang
            </a>
            <a href="{{ route('inventory.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-surface border border-white/10 text-white font-semibold text-sm hover:bg-white/5 transition-all duration-300">
                Kelola Stok
            </a>
        </div>
    </div>

    <!-- 5 Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="bg-surface rounded-2xl p-6 border border-white/5 hover:border-white/10 transition-colors group">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Barang</span>
                <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-crimson-500/20 transition-colors">
                    <iconify-icon icon="lucide:package" class="text-gray-400 group-hover:text-crimson-400 transition-colors"></iconify-icon>
                </div>
            </div>
            <div class="font-display text-4xl text-white tabular-nums">{{ number_format($metrics['total_items']) }}</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5 hover:border-white/10 transition-colors group">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Barang Tersedia</span>
                <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-green-500/20 transition-colors">
                    <iconify-icon icon="lucide:check-circle-2" class="text-gray-400 group-hover:text-green-400 transition-colors"></iconify-icon>
                </div>
            </div>
            <div class="font-display text-4xl text-green-400 tabular-nums">{{ number_format($metrics['available_items']) }}</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-crimson-500/30 hover:border-crimson-500/60 bg-crimson-500/5 transition-colors group relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 opacity-10">
                <iconify-icon icon="lucide:arrow-down-up" class="text-8xl text-crimson-400"></iconify-icon>
            </div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-300">Barang Dipinjam</span>
                <div class="w-8 h-8 rounded-lg bg-crimson-500 flex items-center justify-center shadow-[0_0_10px_rgba(225,29,72,0.3)]">
                    <iconify-icon icon="lucide:arrow-down-up" class="text-white"></iconify-icon>
                </div>
            </div>
            <div class="font-display text-4xl text-crimson-400 relative z-10 tabular-nums">{{ number_format($metrics['borrowed_items']) }}</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5 hover:border-white/10 transition-colors group">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Barang Rusak</span>
                <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-yellow-500/20 transition-colors">
                    <iconify-icon icon="lucide:alert-triangle" class="text-gray-400 group-hover:text-yellow-400 transition-colors"></iconify-icon>
                </div>
            </div>
            <div class="font-display text-4xl text-yellow-400 tabular-nums">{{ number_format($metrics['damaged_items']) }}</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5 hover:border-white/10 transition-colors group">
            <div class="flex justify-between items-start mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Permintaan Menunggu</span>
                <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors">
                    <iconify-icon icon="lucide:clock" class="text-gray-400 group-hover:text-blue-400 transition-colors"></iconify-icon>
                </div>
            </div>
            <div class="font-display text-4xl text-white tabular-nums">{{ number_format($metrics['pending_requests']) }}</div>
        </div>
    </div>

    <!-- Main Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left 2 Columns -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Recent Logistics Requests -->
            <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
                <div class="p-6 border-b border-white/5 flex flex-wrap justify-between items-center gap-3">
                    <h3 class="font-display text-lg tracking-wide uppercase">Permintaan Logistik Terbaru</h3>
                    <div class="flex gap-2">
                        <a href="{{ route('logistics.index') }}" class="px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-xs font-medium text-white hover:bg-white/5 transition-all">
                            Verifikasi Permintaan
                        </a>
                        <a href="{{ route('logistics.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-gray-400 hover:text-white transition-all">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-elevated/50">
                                <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">No. Permintaan</th>
                                <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Event</th>
                                <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Status</th>
                                <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Tgl Kirim</th>
                                <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($recentRequests as $req)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="p-4 text-sm font-medium text-white">{{ $req->request_number }}</td>
                                    <td class="p-4">
                                        <div class="text-sm text-white">{{ $req->event->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $req->coordinator->name ?? '-' }}</div>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium {{ $req->status->badgeClass() }}">
                                            {{ $req->status->label() }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-400 tabular-nums">{{ $req->delivery_date->format('d M Y') }}</td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('logistics.show', $req) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 transition-colors text-gray-400 hover:text-white">
                                            <iconify-icon icon="lucide:eye"></iconify-icon>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-sm text-gray-500">Belum ada permintaan logistik.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ringkasan Kondisi Peralatan -->
            <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-display text-lg tracking-wide uppercase">Ringkasan Kondisi Peralatan</h3>
                    <a href="{{ route('reports.index', ['type' => 'conditions']) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all flex items-center gap-1">
                        <iconify-icon icon="lucide:download"></iconify-icon>
                        Laporan
                    </a>
                </div>
                @php
                    $total = max(1, $conditionStats['total']);
                    $pctBaik = round(($conditionStats['baik'] / $total) * 100, 1);
                    $pctRingan = round(($conditionStats['rusak_ringan'] / $total) * 100, 1);
                    $pctBerat = round(($conditionStats['rusak_berat'] / $total) * 100, 1);
                @endphp
                <div class="flex flex-col md:flex-row gap-8 items-center">
                    <div class="w-44 h-44 flex-shrink-0">
                        <canvas id="adminConditionChart"></canvas>
                    </div>
                    <div class="flex-1 w-full space-y-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-green-500"></div><span class="text-sm text-gray-300">Baik</span></div>
                                <div class="flex items-center gap-4"><span class="text-sm font-semibold tabular-nums">{{ number_format($conditionStats['baik']) }}</span><span class="text-xs text-gray-500 tabular-nums w-10 text-right">{{ $pctBaik }}%</span></div>
                            </div>
                            <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width: {{ $pctBaik }}%"></div></div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-yellow-500"></div><span class="text-sm text-gray-300">Rusak Ringan</span></div>
                                <div class="flex items-center gap-4"><span class="text-sm font-semibold tabular-nums">{{ number_format($conditionStats['rusak_ringan']) }}</span><span class="text-xs text-gray-500 tabular-nums w-10 text-right">{{ $pctRingan }}%</span></div>
                            </div>
                            <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden"><div class="h-full bg-yellow-500 rounded-full" style="width: {{ $pctRingan }}%"></div></div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-red-500"></div><span class="text-sm text-gray-300">Rusak Berat / Perbaikan</span></div>
                                <div class="flex items-center gap-4"><span class="text-sm font-semibold tabular-nums">{{ number_format($conditionStats['rusak_berat']) }}</span><span class="text-xs text-gray-500 tabular-nums w-10 text-right">{{ $pctBerat }}%</span></div>
                            </div>
                            <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden"><div class="h-full bg-red-500 rounded-full" style="width: {{ $pctBerat }}%"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pergerakan Stok Terbaru -->
            <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
                <div class="p-6 border-b border-white/5 flex justify-between items-center">
                    <h3 class="font-display text-lg tracking-wide uppercase">Pergerakan Stok Terbaru</h3>
                    <a href="{{ route('reports.index', ['type' => 'stock_movements']) }}" class="text-xs text-gray-400 hover:text-white">Riwayat Lengkap</a>
                </div>
                <div class="divide-y divide-white/5">
                    @forelse($recentMovements as $mov)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-white/5 transition-colors">
                            <div>
                                <div class="text-sm font-medium text-white">{{ $mov->item->name ?? '-' }} <span class="text-xs text-gray-500">({{ $mov->type->label() }})</span></div>
                                <div class="text-xs text-gray-500">{{ $mov->reason }} &middot; {{ $mov->user->name ?? '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-semibold tabular-nums text-white">{{ $mov->quantity }} unit</div>
                                <div class="text-[11px] text-gray-500 tabular-nums">{{ $mov->previous_available }} &rarr; {{ $mov->new_available }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-gray-500">Belum ada pergerakan stok.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-8">
            <!-- Quick Tasks -->
            <div class="bg-crimson-gradient rounded-[24px] p-6 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 opacity-20">
                    <iconify-icon icon="lucide:zap" class="text-8xl text-white"></iconify-icon>
                </div>
                <h3 class="font-display text-lg tracking-wide uppercase text-white mb-4 relative z-10">Tugas Cepat</h3>
                <div class="space-y-3 relative z-10">
                    <a href="{{ route('distributions.create') }}" class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-white/10 border border-white/20 hover:bg-white/20 transition-all text-left group">
                        <div class="flex items-center gap-3">
                            <iconify-icon icon="lucide:truck" class="text-white"></iconify-icon>
                            <span class="text-sm font-medium text-white">Siapkan Distribusi</span>
                        </div>
                        <iconify-icon icon="lucide:arrow-right" class="text-white opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></iconify-icon>
                    </a>
                    <a href="{{ route('borrowings.index') }}" class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-white/10 border border-white/20 hover:bg-white/20 transition-all text-left group">
                        <div class="flex items-center gap-3">
                            <iconify-icon icon="lucide:clipboard-check" class="text-white"></iconify-icon>
                            <span class="text-sm font-medium text-white">Inspeksi Pengembalian</span>
                        </div>
                        <iconify-icon icon="lucide:arrow-right" class="text-white opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></iconify-icon>
                    </a>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="bg-surface rounded-[24px] border border-white/5 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-display text-lg tracking-wide uppercase flex items-center gap-2">
                        <iconify-icon icon="lucide:alert-circle" class="text-yellow-500"></iconify-icon>
                        Peringatan Stok Menipis
                    </h3>
                </div>
                <div class="space-y-3">
                    @forelse($lowStockItems as $low)
                        <a href="{{ route('inventory.show', $low) }}" class="flex items-start justify-between p-3 rounded-xl bg-elevated/50 border border-white/5 hover:border-yellow-500/30 transition-colors">
                            <div>
                                <div class="text-sm font-medium text-white mb-1">{{ $low->name }}</div>
                                <div class="text-xs text-gray-500">{{ $low->category->name ?? '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold tabular-nums {{ $low->available_stock === 0 ? 'text-red-400' : 'text-yellow-400' }}">Sisa {{ $low->available_stock }}</div>
                                <div class="text-[10px] text-gray-500 uppercase">{{ $low->available_stock === 0 ? 'Stok Habis' : 'Stok Menipis' }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-xs text-gray-500">Semua stok barang aman di atas ambang batas.</div>
                    @endforelse
                </div>
                <a href="{{ route('inventory.index') }}" class="block text-center text-xs font-medium text-gray-400 hover:text-white mt-4 transition-colors">
                    Lihat Semua Inventaris
                </a>
            </div>

            <!-- Jadwal Persiapan Event -->
            <div class="bg-surface rounded-[24px] border border-white/5 p-6">
                <h3 class="font-display text-lg tracking-wide uppercase mb-6">Jadwal Persiapan Event</h3>
                <div class="relative pl-4 space-y-6 before:absolute before:inset-y-2 before:left-[7px] before:w-px before:bg-white/10">
                    @forelse($upcomingEvents as $idx => $ev)
                        <div class="relative">
                            <div class="absolute -left-6 top-1 w-3 h-3 rounded-full {{ $idx === 0 ? 'bg-crimson-500' : 'bg-surface border-2 border-white/20' }} ring-4 ring-offblack"></div>
                            <div class="text-xs {{ $idx === 0 ? 'text-crimson-400 font-semibold' : 'text-gray-400 font-medium' }} mb-1 tabular-nums">{{ $ev->start_date->format('d M Y') }}</div>
                            <a href="{{ route('events.show', $ev) }}" class="text-sm text-white font-medium hover:text-crimson-400 transition-colors">{{ $ev->name }}</a>
                            <div class="text-xs text-gray-500 mt-1">{{ $ev->location }}</div>
                        </div>
                    @empty
                        <div class="text-xs text-gray-500">Belum ada event mendatang.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('adminConditionChart');
    if (ctx && window.Chart) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Baik', 'Rusak Ringan', 'Rusak Berat'],
                datasets: [{
                    data: [{{ $conditionStats['baik'] }}, {{ $conditionStats['rusak_ringan'] }}, {{ $conditionStats['rusak_berat'] }}],
                    backgroundColor: ['#22c55e', '#eab308', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '72%',
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
@endpush
