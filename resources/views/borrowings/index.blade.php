@extends('layouts.app')

@section('title', 'Peminjaman & Pengembalian')
@section('page_title', 'PEMINJAMAN & PENGEMBALIAN')

@section('content')
<div class="space-y-6">
    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. peminjaman atau event..." class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
        <select name="status" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" @selected($status === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('borrowings.index') }}" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-gray-300">Reset</a>
        </div>
    </form>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">No. Peminjaman</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Event &amp; Peminjam</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Target Kembali</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Sisa Belum Kembali</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Status</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($borrowings as $brw)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-sm font-semibold text-white">{{ $brw->borrowing_number }}</td>
                            <td class="p-4">
                                <div class="text-sm text-white">{{ $brw->event->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $brw->borrower->name ?? '-' }}</div>
                            </td>
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $brw->expected_return_date->format('d M Y') }}</td>
                            <td class="p-4 text-sm font-semibold tabular-nums text-crimson-400">
                                {{ $brw->details->sum(fn($d) => $d->outstanding_qty) }} / {{ $brw->details->sum('allocated_qty') }} unit
                            </td>
                            <td class="p-4"><span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $brw->status->badgeClass() }}">{{ $brw->status->label() }}</span></td>
                            <td class="p-4 text-right">
                                <a href="{{ route('borrowings.show', $brw) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10">Detail / Pengembalian</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-sm text-gray-500">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($borrowings->hasPages())
            <div class="p-4 border-t border-white/5">{{ $borrowings->links() }}</div>
        @endif
    </div>
</div>
@endsection
