@extends('layouts.app')

@section('title', 'Inventaris Barang')
@section('page_title', 'INVENTARIS BARANG')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-gray-400">Kelola stok peralatan, kategori, lokasi penyimpanan, dan kondisi unit.</p>
        @can('create', App\Models\Item::class)
            <a href="{{ route('inventory.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white font-semibold text-sm transition-all shadow-[0_4px_20px_rgba(225,29,72,0.3)]">
                <iconify-icon icon="lucide:plus"></iconify-icon>
                Tambah Barang
            </a>
        @endcan
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('inventory.index') }}" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama, lokasi..."
               class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-crimson-500">

        <select name="category_id" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white focus:outline-none focus:ring-2 focus:ring-crimson-500">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="condition" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white focus:outline-none focus:ring-2 focus:ring-crimson-500">
            <option value="">Semua Kondisi</option>
            @foreach($conditions as $cond)
                <option value="{{ $cond->value }}" @selected($condition === $cond->value)>{{ $cond->label() }}</option>
            @endforeach
        </select>

        <select name="sort" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white focus:outline-none focus:ring-2 focus:ring-crimson-500">
            <option value="name" @selected($sort === 'name')>Urut: Nama</option>
            <option value="code" @selected($sort === 'code')>Urut: Kode</option>
            <option value="available_stock" @selected($sort === 'available_stock')>Urut: Stok Tersedia</option>
            <option value="total_stock" @selected($sort === 'total_stock')>Urut: Total Stok</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold transition-colors cursor-pointer">Filter</button>
            <a href="{{ route('inventory.index') }}" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-gray-300 hover:text-white text-sm font-semibold">Reset</a>
        </div>
    </form>

    <!-- Inventory Table -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Kode</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Barang</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Kategori</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Total</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Tersedia</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Dipinjam</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5">Kondisi</th>
                        <th class="p-4 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-white/5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($items as $item)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-xs font-semibold text-gray-300">{{ $item->code }}</td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    @if($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-lg object-cover border border-white/10">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-elevated border border-white/10 flex items-center justify-center text-gray-500">
                                            <iconify-icon icon="lucide:package"></iconify-icon>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-white">{{ $item->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->storage_location ?? 'Gudang Utama' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-xs text-gray-400">{{ $item->category->name ?? '-' }}</td>
                            <td class="p-4 text-sm font-semibold tabular-nums">{{ $item->total_stock }}</td>
                            <td class="p-4 text-sm font-semibold tabular-nums {{ $item->isLowStock() ? 'text-yellow-400' : 'text-green-400' }}">{{ $item->available_stock }}</td>
                            <td class="p-4 text-sm tabular-nums text-crimson-400">{{ $item->borrowed_stock }}</td>
                            <td class="p-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $item->condition->badgeClass() }}">{{ $item->condition->label() }}</span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <a href="{{ route('inventory.show', $item) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white" title="Detail"><iconify-icon icon="lucide:eye"></iconify-icon></a>
                                @can('update', $item)
                                    <a href="{{ route('inventory.edit', $item) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white" title="Edit"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                                @endcan
                                @can('delete', $item)
                                    <form method="POST" action="{{ route('inventory.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus barang {{ $item->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex p-2 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-400 cursor-pointer" title="Hapus"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-10 text-center text-sm text-gray-500">Tidak ada barang ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="p-4 border-t border-white/5">{{ $items->links() }}</div>
        @endif
    </div>
</div>
@endsection
