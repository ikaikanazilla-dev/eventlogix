@extends('layouts.app')

@section('title', 'Data Event')
@section('page_title', 'DATA EVENT')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-gray-400">Kelola jadwal event, lokasi, penyelenggara, dan status persiapan logistik.</p>
        @can('create', App\Models\Event::class)
            <a href="{{ route('events.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold">
                <iconify-icon icon="lucide:calendar-plus"></iconify-icon> Tambah Event
            </a>
        @endcan
    </div>

    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama, lokasi..." class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
        <select name="status" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" @selected($status === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <select name="sort" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="start_date" @selected($sort === 'start_date')>Urut: Tanggal Mulai</option>
            <option value="name" @selected($sort === 'name')>Urut: Nama Event</option>
            <option value="status" @selected($sort === 'status')>Urut: Status</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('events.index') }}" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-gray-300">Reset</a>
        </div>
    </form>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Kode</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Event &amp; Lokasi</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Koordinator</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Tanggal</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Status</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($events as $ev)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-xs font-semibold text-gray-400">{{ $ev->code }}</td>
                            <td class="p-4">
                                <div class="text-sm font-semibold text-white">{{ $ev->name }}</div>
                                <div class="text-xs text-gray-500">{{ $ev->organizer }} &middot; {{ $ev->location }}</div>
                            </td>
                            <td class="p-4 text-xs text-gray-300">{{ $ev->coordinator->name ?? '-' }}</td>
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $ev->start_date->format('d M Y') }} - {{ $ev->end_date->format('d M Y') }}</td>
                            <td class="p-4"><span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $ev->status->badgeClass() }}">{{ $ev->status->label() }}</span></td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <a href="{{ route('events.show', $ev) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white"><iconify-icon icon="lucide:eye"></iconify-icon></a>
                                @can('update', $ev)
                                    <a href="{{ route('events.edit', $ev) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                                @endcan
                                @can('delete', $ev)
                                    <form method="POST" action="{{ route('events.destroy', $ev) }}" class="inline" onsubmit="return confirm('Hapus event {{ $ev->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex p-2 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-400 cursor-pointer"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-sm text-gray-500">Belum ada data event.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($events->hasPages())
            <div class="p-4 border-t border-white/5">{{ $events->links() }}</div>
        @endif
    </div>
</div>
@endsection
