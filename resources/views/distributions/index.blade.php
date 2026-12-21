@extends('layouts.app')

@section('title', 'Distribusi & Pengiriman')
@section('page_title', 'DISTRIBUSI LOGISTIK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-gray-400">Kelola pengiriman, penugasan petugas lapangan, Surat Jalan, dan serah terima.</p>
        @can('create', App\Models\Distribution::class)
            <a href="{{ route('distributions.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold">
                <iconify-icon icon="lucide:plus"></iconify-icon> Siapkan Distribusi
            </a>
        @endcan
    </div>

    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. distribusi, event, tujuan..." class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
        <select name="status" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" @selected($status === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('distributions.index') }}" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-gray-300">Reset</a>
        </div>
    </form>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">No. Distribusi</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Event &amp; Tujuan</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Petugas Lapangan</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Tgl Kirim</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Status</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($distributions as $dist)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-sm font-semibold text-white">{{ $dist->distribution_number }}</td>
                            <td class="p-4">
                                <div class="text-sm text-white">{{ $dist->event->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $dist->destination }}</div>
                            </td>
                            <td class="p-4 text-xs text-gray-300">{{ $dist->fieldOfficer->name ?? 'Belum Ditugaskan' }}</td>
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $dist->delivery_date->format('d M Y') }}</td>
                            <td class="p-4"><span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $dist->status->badgeClass() }}">{{ $dist->status->label() }}</span></td>
                            <td class="p-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('distributions.surat-jalan', $dist) }}" target="_blank" class="inline-flex px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-xs font-semibold text-gray-300 hover:text-white">Surat Jalan</a>
                                <a href="{{ route('distributions.show', $dist) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-crimson-500 text-xs font-semibold text-white hover:bg-crimson-400">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-sm text-gray-500">Belum ada data distribusi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($distributions->hasPages())
            <div class="p-4 border-t border-white/5">{{ $distributions->links() }}</div>
        @endif
    </div>
</div>
@endsection
