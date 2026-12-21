@extends('layouts.app')

@section('title', 'Buat Distribusi')
@section('page_title', 'SIAPKAN DISTRIBUSI BARU')

@section('content')
<div class="max-w-2xl bg-surface border border-white/5 rounded-[24px] p-8"
     x-data="{
        reqId: @js(old('logistic_request_id', $selectedRequestId ?? '')),
        reqs: @js($requests->mapWithKeys(fn($r) => [$r->id => ['destination' => $r->destination, 'delivery_date' => $r->delivery_date->format('Y-m-d')]])),
        destination: @js(old('destination', '')),
        deliveryDate: @js(old('delivery_date', now()->format('Y-m-d'))),
        syncReq() {
            if (this.reqs[this.reqId]) {
                this.destination = this.reqs[this.reqId].destination;
                this.deliveryDate = this.reqs[this.reqId].delivery_date;
            }
        }
     }" x-init="syncReq()">
    <form method="POST" action="{{ route('distributions.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Permintaan Logistik (Disetujui) *</label>
            <select name="logistic_request_id" x-model="reqId" @change="syncReq()" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                <option value="">-- Pilih Permintaan --</option>
                @foreach($requests as $req)
                    <option value="{{ $req->id }}">
                        {{ $req->request_number }} - {{ $req->event->name ?? '-' }} ({{ $req->destination }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Petugas Lapangan</label>
                <select name="field_officer_id" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                    <option value="">-- Pilih Petugas --</option>
                    @foreach($officers as $off)
                        <option value="{{ $off->id }}" @selected(old('field_officer_id') == $off->id)>{{ $off->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tanggal Pengiriman *</label>
                <input type="date" name="delivery_date" x-model="deliveryDate" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tujuan Pengiriman *</label>
            <input type="text" name="destination" x-model="destination" required placeholder="Lokasi venue / loading dock" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Pengirim (Gudang)</label>
            <input type="text" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Catatan</label>
            <textarea name="notes" rows="2" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">{{ old('notes') }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('distributions.index') }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Buat Distribusi</button>
        </div>
    </form>
</div>
@endsection
