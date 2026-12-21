@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page_title', 'TAMBAH BARANG BARU')

@section('content')
<div class="max-w-3xl bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
    <form method="POST" action="{{ route('inventory.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kode Barang</label>
                <input type="text" name="code" value="{{ old('code', $suggestedCode) }}" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kategori *</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Barang *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Stok Awal *</label>
                <input type="number" name="initial_stock" value="{{ old('initial_stock', 0) }}" min="0" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Batas Minimum Stok *</label>
                <input type="number" name="min_stock_threshold" value="{{ old('min_stock_threshold', 5) }}" min="0" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kondisi *</label>
                <select name="condition" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
                    @foreach($conditions as $cond)
                        <option value="{{ $cond->value }}" @selected(old('condition', 'baik') === $cond->value)>{{ $cond->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Lokasi Penyimpanan</label>
                <input type="text" name="storage_location" value="{{ old('storage_location') }}" placeholder="Contoh: Rak A-01" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white focus:ring-2 focus:ring-crimson-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Foto Barang (JPG/PNG/WEBP, max 2MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-gray-300">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('inventory.index') }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300 hover:text-white">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Barang</button>
        </div>
    </form>
</div>
@endsection
