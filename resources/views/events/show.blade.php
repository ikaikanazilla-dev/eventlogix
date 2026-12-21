@extends('layouts.app')

@section('title', $event->name)
@section('page_title', 'DETAIL EVENT')

@section('content')
<div class="space-y-8">
    <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div class="space-y-2">
            <div class="text-xs font-semibold text-crimson-400 uppercase tracking-wider">{{ $event->code }}</div>
            <h2 class="font-display text-3xl text-white">{{ $event->name }}</h2>
            <p class="text-sm text-gray-400">{{ $event->organizer }} &middot; {{ $event->location }}</p>
            <p class="text-xs text-gray-500">Jadwal: {{ $event->start_date->format('d M Y') }} - {{ $event->end_date->format('d M Y') }} &middot; Koordinator: {{ $event->coordinator->name ?? '-' }}</p>
            @if($event->description)
                <p class="text-sm text-gray-300 pt-2">{{ $event->description }}</p>
            @endif
        </div>
        <div class="flex flex-col items-start sm:items-end gap-3">
            <span class="inline-flex px-3 py-1 rounded-full border text-xs font-medium {{ $event->status->badgeClass() }}">{{ $event->status->label() }}</span>
            <div class="flex gap-2">
                @can('update', $event)
                    <a href="{{ route('events.edit', $event) }}" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white">Edit Event</a>
                @endcan
                @can('create', App\Models\LogisticRequest::class)
                    <a href="{{ route('logistics.create') }}" class="px-4 py-2 rounded-xl bg-crimson-500 text-xs font-semibold text-white">Ajukan Logistik</a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Linked Logistics Requests -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="p-6 border-b border-white/5">
            <h3 class="font-display text-lg uppercase tracking-wide">Permintaan Logistik Event</h3>
        </div>
        <div class="divide-y divide-white/5">
            @forelse($event->logisticRequests as $req)
                <div class="p-5 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-white">{{ $req->request_number }}</div>
                        <div class="text-xs text-gray-500">Tujuan: {{ $req->destination }} &middot; Pengiriman: {{ $req->delivery_date->format('d M Y') }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $req->status->badgeClass() }}">{{ $req->status->label() }}</span>
                        <a href="{{ route('logistics.show', $req) }}" class="px-3 py-1.5 rounded-lg bg-elevated text-xs font-semibold text-white">Detail</a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-gray-500">Belum ada permintaan logistik untuk event ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
