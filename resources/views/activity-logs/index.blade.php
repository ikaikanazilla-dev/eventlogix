@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page_title', 'AUDIT & LOG AKTIVITAS')

@section('content')
<div class="space-y-6">
    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari ringkasan, kode referensi, aksi..." class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
        <select name="module" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Modul</option>
            @foreach($modules as $m)
                <option value="{{ $m }}" @selected($module === $m)>{{ ucfirst($m) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter</button>
    </form>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Waktu</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Pengguna</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Modul / Aksi</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Referensi</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Ringkasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($logs as $log)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-xs text-gray-400 tabular-nums">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="p-4 text-xs font-semibold text-white">{{ $log->user->name ?? 'System' }}</td>
                            <td class="p-4 text-xs text-gray-300">{{ $log->module }} / {{ $log->action }}</td>
                            <td class="p-4 text-xs text-crimson-400">{{ $log->reference_code ?? '-' }}</td>
                            <td class="p-4 text-xs text-gray-200">{{ $log->summary }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-10 text-center text-sm text-gray-500">Belum ada log aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="p-4 border-t border-white/5">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
