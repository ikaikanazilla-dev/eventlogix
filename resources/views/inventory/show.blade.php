@extends('layouts.app')

@section('title', $item->name)
@section('page_title', 'DETAIL BARANG')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Item Summary Card -->
        <div class="lg:col-span-2 bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    @if($item->image_url)
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-20 h-20 rounded-2xl object-cover border border-white/10">
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-elevated border border-white/10 flex items-center justify-center text-gray-500">
                            <iconify-icon icon="lucide:package" class="text-3xl"></iconify-icon>
                        </div>
                    @endif
                    <div>
                        <div class="text-xs font-semibold text-crimson-400 uppercase tracking-wider mb-1">{{ $item->code }} &middot; {{ $item->category->name ?? '-' }}</div>
                        <h2 class="font-display text-2xl text-white">{{ $item->name }}</h2>
                        <div class="text-xs text-gray-400 mt-1">Lokasi: {{ $item->storage_location ?? '-' }}</div>
                    </div>
                </div>
                <span class="inline-flex px-3 py-1 rounded-full border text-xs font-medium {{ $item->condition->badgeClass() }}">{{ $item->condition->label() }}</span>
            </div>

            <p class="text-sm text-gray-300 leading-relaxed">{{ $item->description ?? 'Tidak ada deskripsi tambahan.' }}</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-white/5">
                <div class="p-4 rounded-xl bg-elevated/60">
                    <div class="text-xs text-gray-400 mb-1">Total Stok</div>
                    <div class="font-display text-2xl text-white tabular-nums">{{ $item->total_stock }}</div>
                </div>
                <div class="p-4 rounded-xl bg-elevated/60">
                    <div class="text-xs text-gray-400 mb-1">Tersedia</div>
                    <div class="font-display text-2xl text-green-400 tabular-nums">{{ $item->available_stock }}</div>
                </div>
                <div class="p-4 rounded-xl bg-elevated/60">
                    <div class="text-xs text-gray-400 mb-1">Dipinjam</div>
                    <div class="font-display text-2xl text-crimson-400 tabular-nums">{{ $item->borrowed_stock }}</div>
                </div>
                <div class="p-4 rounded-xl bg-elevated/60">
                    <div class="text-xs text-gray-400 mb-1">Rusak</div>
                    <div class="font-display text-2xl text-yellow-400 tabular-nums">{{ $item->damaged_stock }}</div>
                </div>
            </div>

            @can('update', $item)
                <div class="flex gap-3 pt-2">
                    <a href="{{ route('inventory.edit', $item) }}" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10">Edit Barang</a>
                </div>
            @endcan
        </div>

        <!-- Stock Adjustment Panel (Admin Gudang only) -->
        @can('adjustStock', $item)
            <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
                <h3 class="font-display text-lg uppercase tracking-wide mb-4">Penyesuaian Stok</h3>
                <form method="POST" action="{{ route('inventory.adjust-stock', $item) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Jenis Transaksi</label>
                        <select name="type" required class="w-full px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                            <option value="addition">Penambahan Stok (+)</option>
                            <option value="adjustment_in">Penyesuaian Masuk (+)</option>
                            <option value="adjustment_out">Penyesuaian Keluar (-)</option>
                            <option value="damage_deduction">Catat Unit Rusak</option>
                            <option value="repair_restore">Pulihkan Unit Diperbaiki</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Jumlah</label>
                        <input type="number" name="quantity" min="1" required class="w-full px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Alasan / Referensi *</label>
                        <input type="text" name="reason" required placeholder="Contoh: Pembelian baru / Stock opname" class="w-full px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold transition-colors cursor-pointer">
                        Proses Penyesuaian
                    </button>
                </form>
            </div>
        @endcan
    </div>

    <!-- Stock Movements History -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="p-6 border-b border-white/5">
            <h3 class="font-display text-lg uppercase tracking-wide">Riwayat Pergerakan Stok</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Waktu</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Tipe</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Qty</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Tersedia</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Referensi</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Alasan</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($movements as $mov)
                        <tr>
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-4 text-xs font-semibold text-white">{{ $mov->type->label() }}</td>
                            <td class="p-4 text-sm font-semibold tabular-nums">{{ $mov->quantity }}</td>
                            <td class="p-4 text-xs text-gray-300 tabular-nums">{{ $mov->previous_available }} &rarr; {{ $mov->new_available }}</td>
                            <td class="p-4 text-xs text-gray-400">{{ $mov->reference_code ?? '-' }}</td>
                            <td class="p-4 text-xs text-gray-300">{{ $mov->reason }}</td>
                            <td class="p-4 text-xs text-gray-400">{{ $mov->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-6 text-center text-sm text-gray-500">Belum ada riwayat stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
            <div class="p-4 border-t border-white/5">{{ $movements->links() }}</div>
        @endif
    </div>
</div>
@endsection
