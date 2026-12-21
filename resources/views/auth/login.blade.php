@extends('layouts.guest')

@section('title', 'EVENTLOGIX - Masuk ke Sistem')
@section('body_class', 'bg-deepblack font-sans antialiased')

@section('content')
<div class="min-h-screen flex w-full relative overflow-hidden">
    <!-- Sisi Kiri: Visual -->
    <div class="hidden lg:flex flex-col w-1/2 relative bg-deepblack overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-deepblack z-10 opacity-70"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-deepblack via-transparent to-transparent z-10"></div>
            <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070&auto=format&fit=crop" alt="Produksi Event" class="w-full h-full object-cover object-center opacity-50">
        </div>

        <div class="relative z-20 p-12 flex flex-col h-full justify-between">
            <a href="{{ route('landing') }}" class="inline-flex items-center">
                <x-brand-logo variant="light" size="md" />
            </a>

            <div class="max-w-md">
                <h1 class="font-display text-5xl xl:text-6xl text-white mb-6 leading-tight">
                    AMANKAN <span class="text-crimson-400 block">ASET ANDA</span>
                </h1>
                <p class="text-gray-400 text-lg leading-relaxed glass-panel p-6 rounded-2xl">
                    Kendali inventaris terpusat dan koordinasi logistik event. Masuk untuk memantau setiap pergerakan operasional.
                </p>
            </div>
        </div>

        <div class="absolute bottom-0 right-0 w-64 h-64 bg-crimson-500/20 blur-[100px] rounded-full"></div>
    </div>

    <!-- Sisi Kanan: Formulir Masuk -->
    <div class="w-full lg:w-1/2 bg-white flex flex-col justify-center items-center p-8 md:p-16 relative z-10"
         x-data="{
            showPassword: false,
            email: @js(old('email', '')),
            password: '',
            @if(app()->environment(['local', 'testing']))
            fillDemo(email, pass) {
                this.email = email;
                this.password = pass;
            }
            @endif
         }">
        <div class="w-full max-w-md">
            <div class="lg:hidden flex items-center mb-12 justify-center">
                <x-brand-logo variant="dark" size="md" />
            </div>

            <div class="mb-8 text-center lg:text-left">
                <h2 class="font-display text-3xl md:text-4xl text-black mb-3 uppercase tracking-wide">Selamat Datang</h2>
                <p class="text-gray-500 text-sm md:text-base">Masuk untuk mengakses dasbor operasional Anda</p>
            </div>

            @if(session('status'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <iconify-icon icon="lucide:mail" class="text-gray-400 text-lg"></iconify-icon>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            x-model="email"
                            required
                            autofocus
                            placeholder="admin@eventlogix.com"
                            class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border @error('email') border-red-500 @else border-gray-200 @enderror rounded-xl text-black focus:outline-none focus:ring-2 focus:ring-crimson-500 focus:border-transparent transition-all premium placeholder:text-gray-400"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-crimson-500 hover:text-crimson-400 transition-colors">Lupa Kata Sandi?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <iconify-icon icon="lucide:lock" class="text-gray-400 text-lg"></iconify-icon>
                        </div>
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            name="password"
                            x-model="password"
                            required
                            placeholder="••••••••"
                            class="w-full pl-11 pr-12 py-3.5 bg-gray-50 border @error('password') border-red-500 @else border-gray-200 @enderror rounded-xl text-black focus:outline-none focus:ring-2 focus:ring-crimson-500 focus:border-transparent transition-all premium placeholder:text-gray-400"
                        >
                        <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <iconify-icon :icon="showPassword ? 'lucide:eye-off' : 'lucide:eye'" class="text-lg"></iconify-icon>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-crimson-500 focus:ring-crimson-500 border-gray-300 rounded cursor-pointer">
                    <label for="remember" class="ml-2 block text-sm text-gray-600 cursor-pointer">
                        Ingat saya selama 30 hari
                    </label>
                </div>

                <button type="submit" class="w-full flex justify-center items-center gap-2 py-4 px-4 border border-transparent rounded-xl shadow-sm text-base font-semibold text-white bg-crimson-500 hover:bg-crimson-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-crimson-500 transition-all premium group cursor-pointer">
                    Masuk
                    <iconify-icon icon="lucide:arrow-up-right" class="text-xl group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform premium"></iconify-icon>
                </button>
            </form>

            @if(app()->environment(['local', 'testing']))
                @php
                    $demoPassword = config('demo.password');
                    $demoAccounts = config('demo.accounts', []);
                @endphp
                <!-- Akses Demo (Khusus Lokal & Testing) -->
                <div class="mt-8 pt-8 border-t border-gray-100" data-testid="demo-access-panel">
                    <p class="text-xs text-center text-gray-500 mb-4 uppercase tracking-wider font-semibold">Akses Demo (Klik untuk Mengisi)</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($demoAccounts as $roleKey => $account)
                            <button
                                type="button"
                                data-demo-role="{{ $roleKey }}"
                                data-demo-email="{{ $account['email'] }}"
                                @click="fillDemo(@js($account['email']), @js($demoPassword))"
                                class="px-3 py-2 bg-gray-50 rounded-lg text-xs font-medium text-gray-600 hover:bg-gray-100 transition-colors text-left flex flex-col cursor-pointer"
                            >
                                <span class="font-semibold text-black">{{ $account['label'] }}</span>
                                <span class="text-[10px] text-gray-400">{{ $account['subtitle'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
