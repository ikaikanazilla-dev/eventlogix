@extends('layouts.app')

@section('title', 'Ajukan Permintaan Logistik')
@section('page_title', 'AJUKAN PERMINTAAN LOGISTIK')

@section('content')
<div class="max-w-4xl bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8"
     x-data="{
        rows: [{ item_id: '', requested_qty: 1, notes: '' }],
        itemsMap: @js($items->mapWithKeys(fn($i) => [$i->id => ['available' => $i->available_stock, 'code' => $i->code, 'name' => $i->name]])),
        addRow() { this.rows.push({ item_id: '', requested_qty: 1, notes: '' }); },
        removeRow(idx) { if (this.rows.length > 1) this.rows.splice(idx, 1); },
        availableFor(id) { return this.itemsMap[id] ? this.itemsMap[id].available : '-'; }
     }">
    <form method="POST" action="{{ route('logistics.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Pilih Event *</label>
                <select name="event_id" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                    <option value="">-- Pilih Event --</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" @selected(old('event_id') == $ev->id)>{{ $ev->code }} - {{ $ev->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tanggal Pengiriman *</label>
                <input type="date" name="delivery_date" value="{{ old('delivery_date', now()->addDays(2)->format('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tujuan / Lokasi Pengiriman *</label>
            <input type="text" name="destination" value="{{ old('destination') }}" required placeholder="Contoh: JCC Hall A - Loading Dock 2" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Catatan Tambahan</label>
            <textarea name="notes" rows="2" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">{{ old('notes') }}</textarea>
        </div>

        <!-- Multi-Item Builder -->
        <div class="space-y-3 pt-4 border-t border-white/5">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-base uppercase tracking-wide">Daftar Barang Dibutuhkan</h3>
                <button type="button" @click="addRow()" class="px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10 cursor-pointer">
                    + Tambah Baris
                </button>
            </div>

            <template x-for="(row, index) in rows" :key="index">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-xl bg-elevated/50 border border-white/5 items-end">
                    <div class="sm:col-span-6">
                        <label class="block text-[11px] uppercase text-gray-400 mb-1">Barang *</label>
                        <select :name="`items[${index}][item_id]`" x-model="row.item_id" required class="w-full px-3 py-2.5 rounded-lg bg-offblack border border-white/10 text-sm text-white">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->code }} - {{ $item->name }} (Tersedia: {{ $item->available_stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] uppercase text-gray-400 mb-1">Tersedia</label>
                        <div class="px-3 py-2.5 rounded-lg bg-offblack/60 border border-white/5 text-sm font-semibold text-green-400 tabular-nums" x-text="availableFor(row.item_id)"></div>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] uppercase text-gray-400 mb-1">Jumlah Diminta *</label>
                        <input type="number" :name="`items[${index}][requested_qty]`" x-model="row.requested_qty" min="1" required class="w-full px-3 py-2.5 rounded-lg bg-offblack border border-white/10 text-sm text-white">
                    </div>
                    <div class="sm:col-span-1 flex justify-end">
                        <button type="button" @click="removeRow(index)" class="p-2.5 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-400 cursor-pointer" title="Hapus baris">
                            <iconify-icon icon="lucide:trash-2"></iconify-icon>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('logistics.index') }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300">Batal</a>
            <button type="submit" name="action" value="draft" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-white hover:bg-white/10 cursor-pointer">Simpan Draft</button>
            <button type="submit" name="action" value="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Ajukan Permintaan</button>
        </div>
    </form>
</div>
@endsection
