@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page_title', 'KATEGORI BARANG')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-gray-400">Kelola pengelompokan inventaris gudang.</p>
        <a href="{{ route('admin-gudang.categories.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold">
            <iconify-icon icon="lucide:plus"></iconify-icon> Tambah Kategori
        </a>
    </div>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-elevated/50">
                    <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Nama Kategori</th>
                    <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Deskripsi</th>
                    <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Jumlah Barang</th>
                    <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($categories as $cat)
                    <tr class="hover:bg-white/5">
                        <td class="p-4 text-sm font-semibold text-white">{{ $cat->name }}</td>
                        <td class="p-4 text-xs text-gray-400">{{ $cat->description ?? '-' }}</td>
                        <td class="p-4 text-sm tabular-nums text-gray-300">{{ $cat->items_count }}</td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin-gudang.categories.edit', $cat) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                            <form method="POST" action="{{ route('admin-gudang.categories.destroy', $cat) }}" class="inline" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex p-2 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-400 cursor-pointer"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-8 text-center text-sm text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
