@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page_title', 'NOTIFIKASI SISTEM')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-gray-400">Semua pemberitahuan operasional terkait permintaan, distribusi, dan kondisi barang.</p>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10 cursor-pointer">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    <div class="bg-surface border border-white/5 rounded-[24px] divide-y divide-white/5 overflow-hidden">
        @forelse($notifications as $notif)
            <div class="p-5 flex items-start justify-between gap-4 {{ is_null($notif->read_at) ? 'bg-crimson-500/5' : '' }}">
                <div>
                    <div class="text-sm font-semibold text-white">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                    <div class="text-xs text-gray-300 mt-1">{{ $notif->data['message'] ?? '' }}</div>
                    <div class="text-[11px] text-gray-500 mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                </div>
                <div class="flex items-center gap-2">
                    @if(!empty($notif->data['url']))
                        <a href="{{ $notif->data['url'] }}" class="px-3 py-1.5 rounded-lg bg-elevated text-xs font-semibold text-white">Buka</a>
                    @endif
                    @if(is_null($notif->read_at))
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-crimson-500 text-xs font-semibold text-white cursor-pointer">Dibaca</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-gray-500">Belum ada notifikasi.</div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
