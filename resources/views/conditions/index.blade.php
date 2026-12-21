@extends('layouts.app')

@section('title', 'Monitoring Kondisi Alat')
@section('page_title', 'MONITORING KONDISI ALAT')

@section('content')
<div class="space-y-8">
    @if(auth()->user()->isAdminGudang() || auth()->user()->isPetugasLapangan())
        <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
            <h3 class="font-display text-lg uppercase tracking-wide mb-4">Catat Inspeksi / Perubahan Kondisi</h3>
            <form method="POST" action="{{ route('conditions.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Barang *</label>
                    <select name="item_id" required class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->code }} - {{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Event (Opsional)</label>
                    <select name="event_id" class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                        <option value="">-- Umum / Gudang --</option>
                        @foreach($events as $ev)
                            <option value="{{ $ev->id }}">{{ $ev->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Kondisi Saat Ini *</label>
                    <select name="current_condition" required class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                        @foreach($conditions as $cond)
                            <option value="{{ $cond->value }}">{{ $cond->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Jumlah Unit Terdampak *</label>
                    <input type="number" name="quantity_affected" value="1" min="1" required class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Tanggal Inspeksi *</label>
                    <input type="date" name="inspection_date" value="{{ now()->format('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Foto Bukti (Opsional)</label>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-xs text-gray-300">
                </div>
                <div class="sm:col-span-2 lg:col-span-3 flex flex-col sm:flex-row gap-3">
                    <input type="text" name="description" required placeholder="Deskripsi kondisi / kerusakan / perbaikan..." class="flex-1 px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Catatan</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Filter -->
    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <select name="item_id" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Barang</option>
            @foreach($items as $item)
                <option value="{{ $item->id }}" @selected($itemId == $item->id)>{{ $item->code }} - {{ $item->name }}</option>
            @endforeach
        </select>
        <select name="condition" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Kondisi</option>
            @foreach($conditions as $cond)
                <option value="{{ $cond->value }}" @selected($condition === $cond->value)>{{ $cond->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter Riwayat</button>
    </form>

    <!-- Condition Logs Table -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Tanggal</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Barang</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Perubahan Kondisi</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Unit</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Pelapor &amp; Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($logs as $log)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $log->inspection_date->format('d M Y') }}</td>
                            <td class="p-4">
                                <div class="text-sm font-semibold text-white">{{ $log->item->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $log->event->name ?? 'Gudang' }}</div>
                            </td>
                            <td class="p-4 text-xs">
                                <span class="text-gray-400">{{ $log->previous_condition->label() }}</span> &rarr;
                                <span class="inline-flex px-2 py-0.5 rounded-full border text-xs font-medium {{ $log->current_condition->badgeClass() }}">{{ $log->current_condition->label() }}</span>
                            </td>
                            <td class="p-4 text-sm font-semibold tabular-nums">{{ $log->quantity_affected }}</td>
                            <td class="p-4">
                                <div class="text-xs text-white">{{ $log->description }}</div>
                                <div class="text-[11px] text-gray-500">Pelapor: {{ $log->reporter->name ?? '-' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-10 text-center text-sm text-gray-500">Belum ada catatan kondisi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="p-4 border-t border-white/5">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
