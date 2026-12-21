@extends('layouts.app')

@section('title', 'Edit Event')
@section('page_title', 'EDIT EVENT')

@section('content')
<div class="max-w-3xl bg-surface border border-white/5 rounded-[24px] p-8">
    <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-5">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kode Event *</label>
                <input type="text" name="code" value="{{ old('code', $event->code) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Status *</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" @selected(old('status', $event->status->value) === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Event *</label>
            <input type="text" name="name" value="{{ old('name', $event->name) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Penyelenggara *</label>
                <input type="text" name="organizer" value="{{ old('organizer', $event->organizer) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Lokasi *</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tanggal Mulai *</label>
                <input type="date" name="start_date" value="{{ old('start_date', $event->start_date->format('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tanggal Selesai *</label>
                <input type="date" name="end_date" value="{{ old('end_date', $event->end_date->format('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('events.show', $event) }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
