@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page_title', 'TAMBAH KATEGORI')

@section('content')
<div class="max-w-xl bg-surface border border-white/5 rounded-[24px] p-8">
    <form method="POST" action="{{ route('admin-gudang.categories.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Kategori *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">{{ old('description') }}</textarea>
        </div>
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin-gudang.categories.index') }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan</button>
        </div>
    </form>
</div>
@endsection
