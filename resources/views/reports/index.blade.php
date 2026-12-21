@extends('layouts.app')

@section('title', 'Laporan & Ekspor')
@section('page_title', 'LAPORAN OPERASIONAL')

@section('content')
<div class="space-y-6">
    <!-- Report Type Selector -->
    <div class="flex flex-wrap gap-2 no-print">
        @foreach($reportTypes as $key => $label)
            <a href="{{ route('reports.index', array_merge($filters, ['type' => $key])) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ $type === $key ? 'bg-crimson-500 text-white' : 'bg-surface border border-white/10 text-gray-300 hover:text-white' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Filter & Export Bar -->
    <form method="GET" action="{{ route('reports.index') }}" class="no-print bg-surface border border-white/5 rounded-2xl p-4 space-y-4">
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            </div>
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            </div>
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">Event</label>
                <select name="event_id" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    <option value="">Semua Event</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" @selected(($filters['event_id'] ?? '') == $ev->id)>{{ $ev->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">Barang</label>
                <select name="item_id" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    <option value="">Semua Barang</option>
                    @foreach($items as $it)
                        <option value="{{ $it->id }}" @selected(($filters['item_id'] ?? '') == $it->id)>{{ $it->code }} - {{ $it->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">Kategori</label>
                <select name="category_id" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(($filters['category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">User / Petugas</label>
                <select name="user_id" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    <option value="">Semua User</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(($filters['user_id'] ?? '') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] uppercase text-gray-500 mb-1">Status / Kondisi</label>
                <input type="text" name="status" value="{{ $filters['status'] ?? '' }}" placeholder="Contoh: baik, approved, active..." class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-white/5">
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-xs font-semibold text-white cursor-pointer">Terapkan Filter</button>
                <a href="{{ route('reports.index', ['type' => $type]) }}" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-gray-300">Reset</a>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10 cursor-pointer">
                    <iconify-icon icon="lucide:printer"></iconify-icon> Cetak
                </button>
                <a href="{{ route('reports.export.pdf', array_merge($filters, ['type' => $type])) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-xs font-semibold text-white">
                    <iconify-icon icon="lucide:file-text"></iconify-icon> Ekspor PDF
                </a>
                <a href="{{ route('reports.export.excel', array_merge($filters, ['type' => $type])) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-green-600 hover:bg-green-500 text-xs font-semibold text-white">
                    <iconify-icon icon="lucide:table"></iconify-icon> Ekspor Excel
                </a>
            </div>
        </div>
    </form>

    <!-- Report Table -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="p-6 border-b border-white/5 flex justify-between items-center">
            <h3 class="font-display text-lg uppercase tracking-wide">{{ $reportTypes[$type] }}</h3>
            <span class="text-xs text-gray-400">{{ $rows->count() }} baris</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        @foreach($headings as $h)
                            <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($rows as $row)
                        <tr class="hover:bg-white/5">
                            @foreach($row as $cell)
                                <td class="p-4 text-xs text-gray-200">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($headings) }}" class="p-10 text-center text-sm text-gray-500">Tidak ada data untuk filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
