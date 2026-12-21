@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page_title', 'EDIT DATA BARANG')

@section('content')
<div class="max-w-3xl bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
    <form method="POST" action="{{ route('inventory.update', $item) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kode Barang *</label>
                <input type="text" name="code" value="{{ old('code', $item->code) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kategori *</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Barang *</label>
            <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">{{ old('description', $item->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Batas Minimum Stok *</label>
                <input type="number" name="min_stock_threshold" value="{{ old('min_stock_threshold', $item->min_stock_threshold) }}" min="0" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kondisi *</label>
                <select name="condition" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
                    @foreach($conditions as $cond)
                        <option value="{{ $cond->value }}" @selected(old('condition', $item->condition->value) === $cond->value)>{{ $cond->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Lokasi Penyimpanan</label>
                <input type="text" name="storage_location" value="{{ old('storage_location', $item->storage_location) }}" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Ganti Foto Barang</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-gray-300">
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('inventory.show', $item) }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300 hover:text-white">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
