@extends('layouts.app')

@section('title', 'Dasbor Petugas Lapangan')
@section('page_title', 'OPERASIONAL LAPANGAN')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-gray-400 text-sm">Tugas Ditugaskan: <span class="text-white font-bold">{{ $metrics['assigned_tasks'] }}</span></p>
        <div class="flex gap-3">
            <a href="{{ route('distributions.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-crimson-500 text-white font-semibold text-sm hover:bg-crimson-400 transition-all">
                <iconify-icon icon="lucide:truck"></iconify-icon>
                Semua Tugas Pengiriman
            </a>
        </div>
    </div>

    <!-- 5 Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-surface rounded-2xl p-6 border border-white/5">
            <div class="w-10 h-10 rounded-xl bg-elevated border border-white/10 flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:clipboard-list" class="text-xl text-gray-400"></iconify-icon>
            </div>
            <div class="font-display text-4xl text-white mb-1 tabular-nums">{{ $metrics['assigned_tasks'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wide">Tugas Pengiriman</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5">
            <div class="w-10 h-10 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:package-search" class="text-xl text-orange-400"></iconify-icon>
            </div>
            <div class="font-display text-4xl text-white mb-1 tabular-nums">{{ $metrics['pending_pickups'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wide">Menunggu Pengambilan</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:truck" class="text-xl text-blue-400"></iconify-icon>
            </div>
            <div class="font-display text-4xl text-white mb-1 tabular-nums">{{ $metrics['in_transit'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wide">Dalam Perjalanan</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5">
            <div class="w-10 h-10 rounded-xl bg-green-500/10 border border-green-500/20 flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:handshake" class="text-xl text-green-400"></iconify-icon>
            </div>
            <div class="font-display text-4xl text-white mb-1 tabular-nums">{{ $metrics['delivered_handover'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wide">Serah Terima Selesai</div>
        </div>

        <div class="bg-surface rounded-2xl p-6 border border-white/5">
            <div class="w-10 h-10 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center mb-4">
                <iconify-icon icon="lucide:rotate-ccw" class="text-xl text-purple-400"></iconify-icon>
            </div>
            <div class="font-display text-4xl text-white mb-1 tabular-nums">{{ $metrics['returned_tasks'] }}</div>
            <div class="text-xs text-gray-500 uppercase tracking-wide">Pengembalian Selesai</div>
        </div>
    </div>

    <!-- Active Delivery Tasks -->
    <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
        <div class="p-6 border-b border-white/5 flex justify-between items-center">
            <h3 class="font-display text-lg uppercase tracking-wide">Daftar Tugas Pengiriman Aktif</h3>
        </div>
        <div class="divide-y divide-white/5">
            @forelse($activeTasks as $task)
                <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-white/5 transition-colors">
                    <div class="space-y-1">
                        <div class="flex items-center gap-3">
                            <span class="font-display text-lg text-white">{{ $task->distribution_number }}</span>
                            <span class="inline-flex px-2.5 py-0.5 rounded-full border text-xs font-medium {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span>
                        </div>
                        <div class="text-sm text-gray-300">{{ $task->event->name ?? '-' }} &rarr; {{ $task->destination }}</div>
                        <div class="text-xs text-gray-500">Tanggal Kirim: {{ $task->delivery_date->format('d M Y') }} &middot; {{ $task->details->sum('allocated_qty') }} unit</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('distributions.surat-jalan', $task) }}" target="_blank" class="px-4 py-2 rounded-lg bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10">
                            Surat Jalan
                        </a>
                        <a href="{{ route('distributions.show', $task) }}" class="px-4 py-2 rounded-lg bg-crimson-500 text-xs font-semibold text-white hover:bg-crimson-400">
                            Kelola Tugas
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-gray-500">Belum ada tugas pengiriman aktif untuk Anda.</div>
            @endforelse
        </div>
    </div>

    <!-- Completed History -->
    <div class="bg-surface rounded-[24px] border border-white/5 overflow-hidden">
        <div class="p-6 border-b border-white/5">
            <h3 class="font-display text-lg uppercase tracking-wide">Riwayat Pengiriman Selesai</h3>
        </div>
        <div class="divide-y divide-white/5">
            @forelse($completedHistory as $hist)
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-white">{{ $hist->distribution_number }} - {{ $hist->event->name ?? '-' }}</div>
                        <div class="text-xs text-gray-500">{{ $hist->destination }}</div>
                    </div>
                    <span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $hist->status->badgeClass() }}">{{ $hist->status->label() }}</span>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-gray-500">Belum ada riwayat pengiriman selesai.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
