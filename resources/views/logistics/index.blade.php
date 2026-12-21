@extends('layouts.app')

@section('title', 'Permintaan Logistik')
@section('page_title', 'PERMINTAAN LOGISTIK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-gray-400">Kelola pengajuan peralatan event, verifikasi stok gudang, dan alokasi distribusi.</p>
        @can('create', App\Models\LogisticRequest::class)
            <a href="{{ route('logistics.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold">
                <iconify-icon icon="lucide:plus"></iconify-icon> Ajukan Logistik
            </a>
        @endcan
    </div>

    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. request, event, tujuan..." class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
        <select name="status" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" @selected($status === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('logistics.index') }}" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-gray-300">Reset</a>
        </div>
    </form>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">No. Permintaan</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Event &amp; Tujuan</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Koordinator</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Tgl Kirim</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Status</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($requests as $req)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-sm font-semibold text-white">{{ $req->request_number }}</td>
                            <td class="p-4">
                                <div class="text-sm text-white">{{ $req->event->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $req->destination }} &middot; {{ $req->details->sum('requested_qty') }} unit</div>
                            </td>
                            <td class="p-4 text-xs text-gray-300">{{ $req->coordinator->name ?? '-' }}</td>
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $req->delivery_date->format('d M Y') }}</td>
                            <td class="p-4"><span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $req->status->badgeClass() }}">{{ $req->status->label() }}</span></td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <a href="{{ route('logistics.show', $req) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-sm text-gray-500">Belum ada permintaan logistik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requests->hasPages())
            <div class="p-4 border-t border-white/5">{{ $requests->links() }}</div>
        @endif
    </div>
</div>
@endsection
