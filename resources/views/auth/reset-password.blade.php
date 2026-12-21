@extends('layouts.guest')

@section('title', 'EVENTLOGIX - Kata Sandi Baru')
@section('body_class', 'bg-deepblack font-sans antialiased')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-deepblack">
    <div class="w-full max-w-md bg-white rounded-3xl p-8 md:p-10 shadow-2xl">
        <div class="mb-8">
            <x-brand-logo variant="dark" size="md" />
        </div>

        <h1 class="font-display text-2xl text-black uppercase tracking-wide mb-2">Buat Kata Sandi Baru</h1>
        <p class="text-sm text-gray-500 mb-6">Masukkan kata sandi baru untuk akun EVENTLOGIX Anda.</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-black focus:outline-none focus:ring-2 focus:ring-crimson-500">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Kata Sandi Baru</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-black focus:outline-none focus:ring-2 focus:ring-crimson-500">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-black focus:outline-none focus:ring-2 focus:ring-crimson-500">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white font-semibold transition-colors cursor-pointer">
                Simpan Kata Sandi
            </button>
        </form>
    </div>
</div>
@endsection
