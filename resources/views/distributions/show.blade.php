@extends('layouts.app')

@section('title', $distribution->distribution_number)
@section('page_title', 'DETAIL DISTRIBUSI')

@section('content')
<div class="space-y-8">
    <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8 flex flex-col lg:flex-row lg:items-start justify-between gap-6">
        <div class="space-y-2">
            <div class="text-xs font-semibold text-crimson-400 uppercase tracking-wider">{{ $distribution->distribution_number }}</div>
            <h2 class="font-display text-2xl sm:text-3xl text-white">{{ $distribution->event->name ?? '-' }}</h2>
            <p class="text-sm text-gray-400">Tujuan: {{ $distribution->destination }} &middot; Tgl Kirim: {{ $distribution->delivery_date->format('d M Y') }}</p>
            <p class="text-xs text-gray-500">Petugas Lapangan: {{ $distribution->fieldOfficer->name ?? 'Belum Ditugaskan' }} &middot; Pengirim: {{ $distribution->sender_name ?? '-' }}</p>
            @if($distribution->receiver_name)
                <p class="text-xs text-green-400">Diterima oleh: {{ $distribution->receiver_name }} ({{ $distribution->receiver_phone ?? '-' }})</p>
            @endif
        </div>
        <div class="flex flex-col items-start lg:items-end gap-3">
            <span class="inline-flex px-3 py-1.5 rounded-full border text-xs font-semibold {{ $distribution->status->badgeClass() }}">{{ $distribution->status->label() }}</span>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('distributions.surat-jalan', $distribution) }}" target="_blank" class="px-4 py-2 rounded-xl bg-elevated border border-white/10 text-xs font-semibold text-white hover:bg-white/10">Pratinjau / Cetak Surat Jalan</a>
                <a href="{{ route('distributions.surat-jalan.pdf', $distribution) }}" class="px-4 py-2 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-xs font-semibold text-white">Unduh PDF</a>
            </div>
        </div>
    </div>

    <!-- Status Transition Panel -->
    @can('updateStatus', $distribution)
        @php $nextStatuses = $distribution->status->allowedTransitions(); @endphp
        @if(!empty($nextStatuses))
            <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
                <h3 class="font-display text-lg uppercase tracking-wide mb-4">Perbarui Status Pengiriman</h3>
                <form method="POST" action="{{ route('distributions.status', $distribution) }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Status Berikutnya *</label>
                        <select name="status" required class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                            @foreach($nextStatuses as $ns)
                                <option value="{{ $ns->value }}">{{ $ns->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Nama Penerima (Serah Terima)</label>
                        <input type="text" name="receiver_name" value="{{ old('receiver_name', $distribution->receiver_name) }}" placeholder="Nama penerima di venue" class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">No. HP Penerima</label>
                        <input type="text" name="receiver_phone" value="{{ old('receiver_phone', $distribution->receiver_phone) }}" placeholder="08..." class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Foto Bukti (Opsional)</label>
                        <input type="file" name="handover_photo" accept=".jpg,.jpeg,.png,.webp" class="w-full px-3 py-2 rounded-xl bg-elevated border border-white/10 text-xs text-gray-300">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Catatan Status</label>
                        <input type="text" name="notes" placeholder="Catatan operasional..." class="w-full px-3 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
                    </div>
                    <div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">
                            Perbarui Status
                        </button>
                    </div>
                </form>
            </div>
        @endif
    @endcan

    <!-- Item List -->
    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="p-6 border-b border-white/5"><h3 class="font-display text-lg uppercase tracking-wide">Daftar Barang Distribusi</h3></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Kode</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Nama Barang</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Dialokasikan</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Terkirim</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Kembali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($distribution->details as $d)
                        <tr>
                            <td class="p-4 text-xs text-gray-400">{{ $d->item->code ?? '-' }}</td>
                            <td class="p-4 text-sm font-medium text-white">{{ $d->item->name ?? '-' }}</td>
                            <td class="p-4 text-sm tabular-nums">{{ $d->allocated_qty }}</td>
                            <td class="p-4 text-sm tabular-nums text-green-400">{{ $d->delivered_qty }}</td>
                            <td class="p-4 text-sm tabular-nums text-purple-400">{{ $d->returned_qty }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Status Timeline -->
    <div class="bg-surface border border-white/5 rounded-[24px] p-6">
        <h3 class="font-display text-lg uppercase tracking-wide mb-4">Riwayat Status Distribusi</h3>
        <div class="space-y-3">
            @foreach($distribution->statusHistories as $hist)
                <div class="p-3 rounded-xl bg-elevated/50 border border-white/5 flex justify-between items-center text-xs">
                    <div>
                        <span class="font-semibold text-white">{{ strtoupper($hist->to_status) }}</span>
                        @if($hist->notes) <span class="text-gray-400"> &middot; {{ $hist->notes }}</span> @endif
                    </div>
                    <div class="text-gray-500">{{ $hist->user->name ?? 'System' }} &middot; {{ $hist->created_at->format('d/m/Y H:i') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
