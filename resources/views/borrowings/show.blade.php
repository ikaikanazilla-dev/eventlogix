@extends('layouts.app')

@section('title', $borrowing->borrowing_number)
@section('page_title', 'DETAIL PEMINJAMAN & PENGEMBALIAN')

@section('content')
<div class="space-y-8">
    <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="text-xs font-semibold text-crimson-400 uppercase tracking-wider">{{ $borrowing->borrowing_number }}</div>
            <h2 class="font-display text-2xl text-white">{{ $borrowing->event->name ?? '-' }}</h2>
            <p class="text-xs text-gray-400">Peminjam: {{ $borrowing->borrower->name ?? '-' }} &middot; Tgl Pinjam: {{ $borrowing->borrowed_date->format('d M Y') }} &middot; Target Kembali: {{ $borrowing->expected_return_date->format('d M Y') }}</p>
        </div>
        <span class="inline-flex px-3 py-1.5 rounded-full border text-xs font-semibold {{ $borrowing->status->badgeClass() }}">{{ $borrowing->status->label() }}</span>
    </div>

    <!-- Return Inspection Form (Admin Gudang / Petugas Lapangan) -->
    @if((auth()->user()->isAdminGudang() || auth()->user()->isPetugasLapangan()) && $borrowing->status->value !== 'returned')
        <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
            <div class="p-6 border-b border-white/5">
                <h3 class="font-display text-lg uppercase tracking-wide">Inspeksi &amp; Pengembalian Barang (Sebagian / Penuh)</h3>
            </div>
            <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="p-6 space-y-6">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse block md:table">
                        <thead class="hidden md:table-header-group">
                            <tr class="bg-elevated/50">
                                <th class="p-3 text-xs font-semibold uppercase text-gray-500">Barang</th>
                                <th class="p-3 text-xs font-semibold uppercase text-gray-500">Dialokasikan</th>
                                <th class="p-3 text-xs font-semibold uppercase text-gray-500">Sisa Pinjaman</th>
                                <th class="p-3 text-xs font-semibold uppercase text-gray-500">Qty Kembali</th>
                                <th class="p-3 text-xs font-semibold uppercase text-gray-500">Kondisi</th>
                                <th class="p-3 text-xs font-semibold uppercase text-gray-500">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="block md:table-row-group space-y-4 md:space-y-0 md:divide-y md:divide-white/5">
                            @foreach($borrowing->details as $idx => $detail)
                                @if($detail->outstanding_qty > 0)
                                    <tr class="block md:table-row bg-elevated/40 md:bg-transparent rounded-2xl md:rounded-none p-4 md:p-0 border border-white/5 md:border-0 space-y-3 md:space-y-0">
                                        <td class="block md:table-cell md:p-3">
                                            <input type="hidden" name="items[{{ $idx }}][borrowing_detail_id]" value="{{ $detail->id }}">
                                            <div class="text-sm font-semibold text-white">{{ $detail->item->name ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ $detail->item->code ?? '-' }}</div>
                                        </td>
                                        <td class="flex justify-between md:table-cell md:p-3 text-sm tabular-nums">
                                            <span class="text-xs text-gray-400 md:hidden">Dialokasikan</span>
                                            <span>{{ $detail->allocated_qty }}</span>
                                        </td>
                                        <td class="flex justify-between md:table-cell md:p-3 text-sm font-semibold text-crimson-400 tabular-nums">
                                            <span class="text-xs text-gray-400 font-normal md:hidden">Sisa Pinjaman</span>
                                            <span>{{ $detail->outstanding_qty }}</span>
                                        </td>
                                        <td class="block md:table-cell md:p-3">
                                            <label class="block text-[11px] uppercase text-gray-400 mb-1 md:hidden">Qty Kembali</label>
                                            <input type="number" name="items[{{ $idx }}][returned_qty]" value="{{ $detail->outstanding_qty }}" min="0" max="{{ $detail->outstanding_qty }}" class="w-full md:w-24 px-3 py-2 rounded-lg bg-elevated border border-white/10 text-sm text-white">
                                        </td>
                                        <td class="block md:table-cell md:p-3">
                                            <label class="block text-[11px] uppercase text-gray-400 mb-1 md:hidden">Kondisi</label>
                                            <select name="items[{{ $idx }}][condition]" class="w-full md:w-auto px-3 py-2 rounded-lg bg-elevated border border-white/10 text-sm text-white">
                                                @foreach($conditions as $cond)
                                                    <option value="{{ $cond->value }}">{{ $cond->label() }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="block md:table-cell md:p-3">
                                            <label class="block text-[11px] uppercase text-gray-400 mb-1 md:hidden">Catatan</label>
                                            <input type="text" name="items[{{ $idx }}][notes]" placeholder="Opsional..." class="w-full px-3 py-2 rounded-lg bg-elevated border border-white/10 text-xs text-white">
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-white/5">
                    <input type="text" name="notes" placeholder="Catatan umum pengembalian..." class="flex-1 px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">
                        Simpan Pengembalian
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Return History -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="p-6 border-b border-white/5">
            <h3 class="font-display text-lg uppercase tracking-wide">Riwayat Pengembalian</h3>
        </div>
        <div class="divide-y divide-white/5">
            @forelse($borrowing->returnRecords as $rec)
                <div class="p-6 space-y-3">
                    <div class="flex justify-between items-center">
                        <div class="text-sm font-semibold text-white">{{ $rec->return_number }}</div>
                        <div class="text-xs text-gray-400">{{ $rec->return_date->format('d M Y') }} &middot; Inspektor: {{ $rec->inspector->name ?? '-' }}</div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($rec->details as $rd)
                            <div class="p-3 rounded-xl bg-elevated/60 border border-white/5 flex justify-between items-center">
                                <div>
                                    <div class="text-xs font-semibold text-white">{{ $rd->item->name ?? '-' }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $rd->returned_qty }} unit</div>
                                </div>
                                <span class="inline-flex px-2 py-0.5 rounded-full border text-[11px] {{ $rd->condition->badgeClass() }}">{{ $rd->condition->label() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-gray-500">Belum ada pengembalian yang dicatat.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
