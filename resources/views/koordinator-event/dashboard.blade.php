@extends('layouts.app')

@section('title', 'Dasbor Koordinator Event')
@section('page_title', 'OPERASIONAL EVENT')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <p class="text-gray-400 text-sm sm:text-base">Kelola event Anda, ajukan kebutuhan logistik, dan pantau pengiriman aktif.</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('events.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-surface border border-white/10 text-white font-semibold text-sm hover:bg-white/5 transition-all">
                <iconify-icon icon="lucide:calendar-plus"></iconify-icon>
                Buat Event
            </a>
            <a href="{{ route('logistics.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-crimson-500 text-white font-semibold text-sm hover:bg-crimson-400 transition-all shadow-[0_4px_20px_rgba(225,29,72,0.3)]">
                <iconify-icon icon="lucide:plus"></iconify-icon>
                Ajukan Logistik
            </a>
        </div>
    </div>

    <!-- 5 Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-surface border border-white/5 rounded-2xl p-6 hover:border-white/10 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:calendar-days" class="text-xl text-gray-400"></iconify-icon>
            </div>
            <div class="text-3xl font-display mb-1 tabular-nums">{{ $metrics['active_events'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Event Aktif</div>
        </div>

        <div class="bg-surface border border-white/5 rounded-2xl p-6 hover:border-white/10 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:clipboard-list" class="text-xl text-gray-400"></iconify-icon>
            </div>
            <div class="text-3xl font-display mb-1 tabular-nums">{{ $metrics['total_requests'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Permintaan Logistik</div>
        </div>

        <div class="bg-surface border border-crimson-500/30 rounded-2xl p-6 shadow-[0_0_15px_rgba(225,29,72,0.1)] relative overflow-hidden">
            <div class="absolute inset-0 bg-crimson-500/5"></div>
            <div class="relative z-10 w-10 h-10 rounded-xl bg-crimson-500/20 flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:clock" class="text-xl text-crimson-400"></iconify-icon>
            </div>
            <div class="relative z-10 text-3xl font-display mb-1 tabular-nums">{{ $metrics['pending_requests'] }}</div>
            <div class="relative z-10 text-xs text-gray-400 uppercase tracking-wider font-semibold">Menunggu Persetujuan</div>
        </div>

        <div class="bg-surface border border-white/5 rounded-2xl p-6 hover:border-white/10 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:truck" class="text-xl text-blue-400"></iconify-icon>
            </div>
            <div class="text-3xl font-display mb-1 tabular-nums">{{ $metrics['active_distributions'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Sedang Dikirim</div>
        </div>

        <div class="bg-surface border border-white/5 rounded-2xl p-6 hover:border-white/10 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-elevated flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:check-circle-2" class="text-xl text-green-400"></iconify-icon>
            </div>
            <div class="text-3xl font-display mb-1 tabular-nums">{{ $metrics['completed_requests'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Selesai</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- My Events -->
        <div class="lg:col-span-2 bg-surface rounded-[24px] border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="font-display text-lg uppercase tracking-wide">Event Saya</h3>
                <a href="{{ route('events.index') }}" class="text-xs text-gray-400 hover:text-white">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-elevated/50">
                            <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Kode</th>
                            <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Nama Event</th>
                            <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Tanggal</th>
                            <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Status</th>
                            <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($myEvents as $ev)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4 text-xs font-semibold text-gray-400">{{ $ev->code }}</td>
                                <td class="p-4">
                                    <div class="text-sm font-medium text-white">{{ $ev->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $ev->location }}</div>
                                </td>
                                <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $ev->start_date->format('d M Y') }}</td>
                                <td class="p-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $ev->status->badgeClass() }}">{{ $ev->status->label() }}</span>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('events.show', $ev) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white"><iconify-icon icon="lucide:eye"></iconify-icon></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-sm text-gray-500">Anda belum memiliki event.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stock Availability Preview -->
        <div class="bg-surface rounded-[24px] border border-white/5 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-display text-lg uppercase tracking-wide">Stok Gudang Tersedia</h3>
                <a href="{{ route('inventory.index') }}" class="text-xs text-crimson-400 hover:underline">Lihat Katalog</a>
            </div>
            <div class="space-y-3">
                @foreach($availableItems as $item)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-elevated/50 border border-white/5">
                        <div>
                            <div class="text-sm font-medium text-white">{{ $item->name }}</div>
                            <div class="text-xs text-gray-500">{{ $item->category->name ?? '-' }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold text-green-400 tabular-nums">{{ $item->available_stock }}</div>
                            <div class="text-[10px] text-gray-500 uppercase">Tersedia</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
        <div class="p-6 border-b border-white/5 flex justify-between items-center">
            <h3 class="font-display text-lg uppercase tracking-wide">Aktivitas Permintaan Logistik</h3>
            <a href="{{ route('logistics.index') }}" class="text-xs text-gray-400 hover:text-white">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">No. Permintaan</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Event</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Tujuan</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Status</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($recentRequests as $req)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-sm font-medium text-white">{{ $req->request_number }}</td>
                            <td class="p-4 text-sm text-gray-300">{{ $req->event->name ?? '-' }}</td>
                            <td class="p-4 text-xs text-gray-400">{{ $req->destination }}</td>
                            <td class="p-4"><span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $req->status->badgeClass() }}">{{ $req->status->label() }}</span></td>
                            <td class="p-4 text-right"><a href="{{ route('logistics.show', $req) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white"><iconify-icon icon="lucide:eye"></iconify-icon></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-8 text-center text-sm text-gray-500">Belum ada permintaan logistik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
