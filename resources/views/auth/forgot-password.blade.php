@extends('layouts.guest')

@section('title', 'EVENTLOGIX - Lupa Kata Sandi')
@section('body_class', 'bg-deepblack font-sans antialiased')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-deepblack">
    <div class="w-full max-w-md bg-white rounded-3xl p-8 md:p-10 shadow-2xl">
        <div class="mb-8">
            <x-brand-logo variant="dark" size="md" />
        </div>

        <h1 class="font-display text-2xl text-black uppercase tracking-wide mb-2">Reset Kata Sandi</h1>
        <p class="text-sm text-gray-500 mb-6">Masukkan alamat email terdaftar Anda untuk menerima tautan reset kata sandi.</p>

        @if(session('status'))
            <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-black focus:outline-none focus:ring-2 focus:ring-crimson-500">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white font-semibold transition-colors cursor-pointer">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-gray-500 hover:text-black">Kembali ke Halaman Masuk</a>
        </div>
    </div>
</div>
@endsection
