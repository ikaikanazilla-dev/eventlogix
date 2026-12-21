@extends('layouts.app')

@section('title', 'Profil & Pengaturan')
@section('page_title', 'PROFIL & PENGATURAN')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-5xl">
    <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
        <h3 class="font-display text-lg uppercase tracking-wide mb-6">Informasi Akun</h3>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-sm font-semibold text-white cursor-pointer">Simpan Profil</button>
        </form>
    </div>

    <div class="bg-surface border border-white/5 rounded-[24px] p-6 sm:p-8">
        <h3 class="font-display text-lg uppercase tracking-wide mb-6">Ubah Password</h3>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Password Baru</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-400 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl bg-elevated border border-white/10 text-white">
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl bg-elevated border border-white/10 hover:bg-white/10 text-sm font-semibold text-white cursor-pointer">Perbarui Kata Sandi</button>
        </form>
    </div>
</div>
@endsection
