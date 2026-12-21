@extends('layouts.app')

@section('title', 'Edit User')
@section('page_title', 'EDIT PENGGUNA')

@section('content')
<div class="max-w-2xl bg-surface border border-white/5 rounded-[24px] p-8">
    <form method="POST" action="{{ route('admin-gudang.users.update', $user) }}" class="space-y-5">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Role *</label>
                <select name="role" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
                    @foreach($roles as $r)
                        <option value="{{ $r->value }}" @selected(old('role', $user->role->value) === $r->value)>{{ $r->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Password Baru (Opsional)</label>
                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin-gudang.users.index') }}" class="px-5 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm font-semibold text-gray-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
