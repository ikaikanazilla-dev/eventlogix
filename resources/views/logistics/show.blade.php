@extends('layouts.app')

@section('title', $logistic->request_number)
@section('page_title', 'DETAIL PERMINTAAN LOGISTIK')

@section('content')
<div class="space-y-8">
    <!-- Header Info -->
    <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8 flex flex-col lg:flex-row lg:items-start justify-between gap-6">
        <div class="space-y-2">
            <div class="text-xs font-semibold text-crimson-400 uppercase tracking-wider">{{ $logistic->request_number }}</div>
            <h2 class="font-display text-2xl sm:text-3xl text-white">{{ $logistic->event->name ?? '-' }}</h2>
            <p class="text-sm text-gray-400">Koordinator: {{ $logistic->coordinator->name ?? '-' }} &middot; Tujuan: {{ $logistic->destination }}</p>
            <p class="text-xs text-gray-500">Tgl Pengajuan: {{ $logistic->requested_date->format('d M Y') }} &middot; Target Kirim: {{ $logistic->delivery_date->format('d M Y') }}</p>
            @if($logistic->notes)
                <p class="text-sm text-gray-300 pt-2">{{ $logistic->notes }}</p>
            @endif
            @if($logistic->rejection_reason)
                <div class="mt-3 p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-xs text-red-300">
                    <strong>Alasan Penolakan:</strong> {{ $logistic->rejection_reason }}
                </div>
            @endif
        </div>

        <div class="flex flex-col items-start lg:items-end gap-3">
            <span class="inline-flex px-3 py-1.5 rounded-full border text-xs font-semibold {{ $logistic->status->badgeClass() }}">{{ $logistic->status->label() }}</span>

            <div class="flex flex-wrap gap-2">
                @can('update', $logistic)
                    <a href="{{ route('logistics.edit', $logistic) }}" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white">Edit Draf</a>
                @endcan
                @can('submit', $logistic)
                    <form method="POST" action="{{ route('logistics.submit', $logistic) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-xs font-semibold text-white cursor-pointer">Ajukan Permintaan</button>
                    </form>
                @endcan

                @if(auth()->user()->isAdminGudang() && in_array($logistic->status->value, ['approved', 'preparation', 'ready_for_distribution']))
                    <a href="{{ route('distributions.create', ['request_id' => $logistic->id]) }}" class="px-4 py-2 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-xs font-semibold text-white">
                        Buat Distribusi
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Requested Items Table + Approval Form -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="p-6 border-b border-white/5 flex justify-between items-center">
            <h3 class="font-display text-lg uppercase tracking-wide">Detail Barang</h3>
        </div>

        @can('review', $logistic)
            @if(in_array($logistic->status->value, ['submitted', 'stock_check']))
                <form method="POST" action="{{ route('logistics.approve', $logistic) }}">
                    @csrf
            @endif
        @endcan

        <div class="overflow-x-auto p-4 md:p-0">
            <table class="w-full text-left border-collapse block md:table">
                <thead class="hidden md:table-header-group">
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Kode &amp; Nama Barang</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Stok Tersedia</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Diminta</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Disetujui</th>
                    </tr>
                </thead>
                <tbody class="block md:table-row-group space-y-3 md:space-y-0 md:divide-y md:divide-white/5">
                    @foreach($logistic->details as $detail)
                        <tr class="block md:table-row bg-elevated/40 md:bg-transparent rounded-2xl md:rounded-none p-4 md:p-0 border border-white/5 md:border-0 space-y-2 md:space-y-0">
                            <td class="block md:table-cell md:p-4">
                                <div class="text-sm font-semibold text-white">{{ $detail->item->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $detail->item->code ?? '-' }}</div>
                            </td>
                            <td class="flex justify-between md:table-cell md:p-4 text-sm font-semibold tabular-nums {{ ($detail->item->available_stock ?? 0) < $detail->requested_qty ? 'text-yellow-400' : 'text-green-400' }}">
                                <span class="text-xs text-gray-400 font-normal md:hidden">Stok Tersedia</span>
                                <span>{{ $detail->item->available_stock ?? 0 }}</span>
                            </td>
                            <td class="flex justify-between md:table-cell md:p-4 text-sm tabular-nums text-white">
                                <span class="text-xs text-gray-400 md:hidden">Diminta</span>
                                <span>{{ $detail->requested_qty }}</span>
                            </td>
                            <td class="block md:table-cell md:p-4 text-sm tabular-nums">
                                <span class="block text-xs text-gray-400 mb-1 md:hidden">Jumlah Disetujui</span>
                                @if(auth()->user()->can('review', $logistic) && in_array($logistic->status->value, ['submitted', 'stock_check']))
                                    <input type="number" name="approved_qty[{{ $detail->id }}]" value="{{ $detail->requested_qty }}" min="1" max="{{ $detail->requested_qty }}" class="w-full md:w-24 px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-sm text-white">
                                @else
                                    {{ $detail->approved_qty }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @can('review', $logistic)
            @if(in_array($logistic->status->value, ['submitted', 'stock_check']))
                <div class="p-6 border-t border-white/5 flex flex-wrap items-center justify-end gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-green-600 hover:bg-green-500 text-xs font-semibold text-white cursor-pointer">
                        Setujui &amp; Alokasikan Stok
                    </button>
                </div>
                </form>

                <div class="px-6 pb-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/5 pt-4">
                    @if($logistic->status->value === 'submitted')
                        <form method="POST" action="{{ route('logistics.stock-check', $logistic) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-yellow-400 cursor-pointer">
                                Tandai Pemeriksaan Stok
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('logistics.reject', $logistic) }}" class="flex flex-col sm:flex-row flex-1 max-w-lg gap-2 sm:ml-auto w-full">
                        @csrf
                        <input type="text" name="rejection_reason" required placeholder="Alasan penolakan (min 5 karakter)..." class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-elevated border border-white/10 text-xs text-white">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-xs font-semibold text-white cursor-pointer">Tolak</button>
                    </form>
                </div>
            @endif
        @endcan
    </div>

    <!-- Linked Borrowing & Distributions -->
    @if($logistic->borrowing)
        <div class="bg-surface border border-white/5 rounded-[24px] p-6 flex items-center justify-between">
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wider">Peminjaman Terkait</div>
                <div class="font-display text-xl text-white">{{ $logistic->borrowing->borrowing_number }}</div>
            </div>
            <a href="{{ route('borrowings.show', $logistic->borrowing) }}" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white">Kelola Peminjaman &amp; Return</a>
        </div>
    @endif
</div>
@endsection
