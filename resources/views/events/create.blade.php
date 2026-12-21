@extends('layouts.app')

@section('title', 'Buat Event')
@section('page_title', 'BUAT EVENT BARU')

@section('content')
<div class="max-w-3xl bg-surface border border-white/5 rounded-[24px] p-8">
    <form method="POST" action="{{ route('events.store') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Kode Event</label>
                <input type="text" name="code" value="{{ old('code', $suggestedCode) }}" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Status *</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" @selected(old('status', 'planned') === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Event *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Penyelenggara (Organizer) *</label>
                <input type="text" name="organizer" value="{{ old('organizer') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Lokasi *</label>
                <input type="text" name="location" value="{{ old('location') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tanggal Mulai *</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Tanggal Selesai *</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>

        @if(auth()->user()->isAdminGudang())
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Koordinator Event</label>
                <select name="coordinator_id" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                    @foreach($coordinators as $c)
                        <option value="{{ $c->id }}" @selected(old('coordinator_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">{{ old('description') }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('events.index') }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Event</button>
        </div>
    </form>
</div>
@endsection
