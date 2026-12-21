<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') - EVENTLOGIX</title>
    <x-favicon-head />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://api.fontshare.com/v2/css?f[]=cal-sans@600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-offblack text-white font-sans antialiased" x-data="{ sidebarOpen: false }">
@php
    $user = auth()->user();
    $unreadCount = $user->unreadNotifications()->count();
    $recentNotifications = $user->notifications()->latest()->limit(5)->get();
@endphp

<div class="min-h-screen flex bg-offblack w-full relative">
    <!-- Mobile Backdrop -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/70 backdrop-blur-sm z-30 lg:hidden"
        style="display: none;"
    ></div>

    <!-- AppSidebar (Matches desain/03..06) -->
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="no-print fixed left-0 top-0 h-screen w-72 bg-deepblack border-r border-white/5 p-6 flex flex-col z-40 transition-transform duration-300 premium"
    >
        <div class="flex items-center justify-between mb-10">
            <a href="{{ route($user->role->dashboardRoute()) }}" class="flex items-center min-w-0">
                <x-brand-logo variant="light" size="md" />
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white p-1">
                <iconify-icon icon="lucide:x" class="text-xl"></iconify-icon>
            </button>
        </div>

        <nav class="flex-1 space-y-1.5 overflow-y-auto hide-scrollbar">
            <a href="{{ route($user->role->dashboardRoute()) }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('*.dashboard') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                <iconify-icon icon="lucide:grid-3x3" class="text-lg {{ request()->routeIs('*.dashboard') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                Dasbor
            </a>

            <a href="{{ route('inventory.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('inventory.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                <iconify-icon icon="lucide:package" class="text-lg {{ request()->routeIs('inventory.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                Inventaris
            </a>

            @if($user->isAdminGudang())
                <a href="{{ route('admin-gudang.categories.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin-gudang.categories.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                    <iconify-icon icon="lucide:tags" class="text-lg {{ request()->routeIs('admin-gudang.categories.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                    Kategori Barang
                </a>
            @endif

            <a href="{{ route('events.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('events.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                <iconify-icon icon="lucide:calendar" class="text-lg {{ request()->routeIs('events.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                Data Event
            </a>

            @if($user->isAdminGudang() || $user->isKoordinatorEvent() || $user->isManajer())
                <a href="{{ route('logistics.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('logistics.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                    <iconify-icon icon="lucide:clipboard-list" class="text-lg {{ request()->routeIs('logistics.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                    Permintaan Logistik
                </a>
            @endif

            <a href="{{ route('borrowings.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('borrowings.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                <iconify-icon icon="lucide:arrow-down-up" class="text-lg {{ request()->routeIs('borrowings.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                Peminjaman &amp; Pengembalian
            </a>

            <a href="{{ route('distributions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('distributions.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                <iconify-icon icon="lucide:truck" class="text-lg {{ request()->routeIs('distributions.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                Distribusi
            </a>

            <a href="{{ route('conditions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('conditions.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                <iconify-icon icon="lucide:activity" class="text-lg {{ request()->routeIs('conditions.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                Kondisi Alat
            </a>

            @if($user->isAdminGudang() || $user->isManajer())
                <a href="{{ route('reports.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('reports.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                    <iconify-icon icon="lucide:bar-chart-2" class="text-lg {{ request()->routeIs('reports.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                    Laporan &amp; Ekspor
                </a>

                <a href="{{ route('activity-logs.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('activity-logs.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                    <iconify-icon icon="lucide:shield-check" class="text-lg {{ request()->routeIs('activity-logs.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                    Log Aktivitas
                </a>
            @endif

            @if($user->isAdminGudang())
                <a href="{{ route('admin-gudang.users.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin-gudang.users.*') ? 'bg-crimson-500 text-white shadow-[0_4px_14px_rgba(190,18,60,0.35)]' : 'text-gray-300 hover:bg-crimson-500 hover:text-white' }}">
                    <iconify-icon icon="lucide:users" class="text-lg {{ request()->routeIs('admin-gudang.users.*') ? 'text-white' : 'text-gray-500 group-hover:text-white' }}"></iconify-icon>
                    Manajemen Pengguna
                </a>
            @endif
        </nav>

        <div class="pt-4 border-t border-white/5 space-y-1.5">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('profile.*') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/5' }}">
                <iconify-icon icon="lucide:user" class="text-lg text-gray-400 group-hover:text-white"></iconify-icon>
                Profil &amp; Pengaturan
            </a>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 lg:ml-72 flex flex-col min-h-screen min-w-0 relative">
        <!-- Sticky Glass Header -->
        <header class="no-print h-20 glass-header sticky top-0 z-20 flex items-center justify-between px-4 sm:px-8 lg:px-10">
            <div class="flex items-center gap-4 min-w-0">
                <button @click="sidebarOpen = true" class="lg:hidden w-10 h-10 rounded-xl bg-surface border border-white/10 flex items-center justify-center text-gray-300 hover:text-white">
                    <iconify-icon icon="lucide:menu" class="text-xl"></iconify-icon>
                </button>
                <div class="min-w-0">
                    <h1 class="font-display text-lg sm:text-2xl tracking-wide uppercase truncate">@yield('page_title', 'EVENTLOGIX')</h1>
                    @hasSection('breadcrumbs')
                        <div class="hidden sm:flex items-center gap-2 text-xs text-gray-400">
                            @yield('breadcrumbs')
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <div class="hidden xl:flex items-center gap-2 text-xs font-medium text-gray-400">
                    <div class="w-2 h-2 rounded-full bg-green-500 pulse-green"></div>
                    <span>SISTEM SIAP</span>
                </div>

                <!-- Notifications Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            class="w-10 h-10 rounded-full bg-surface border border-white/10 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/5 transition-all relative">
                        <iconify-icon icon="lucide:bell" class="text-xl"></iconify-icon>
                        @if($unreadCount > 0)
                            <span class="absolute top-2 right-2.5 w-2 h-2 rounded-full bg-crimson-400 border border-offblack"></span>
                        @endif
                    </button>

                    <div x-show="open" x-transition
                         class="fixed sm:absolute right-4 sm:right-0 left-4 sm:left-auto mt-3 sm:w-80 bg-surface border border-white/10 rounded-2xl shadow-2xl overflow-hidden z-50"
                         style="display: none;">
                        <div class="p-4 border-b border-white/5 flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-300">Notifikasi ({{ $unreadCount }})</span>
                            <a href="{{ route('notifications.index') }}" class="text-xs text-crimson-400 hover:underline">Lihat Semua</a>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-white/5">
                            @forelse($recentNotifications as $notif)
                                <a href="{{ $notif->data['url'] ?? route('notifications.index') }}"
                                   class="block p-4 hover:bg-white/5 transition-colors {{ is_null($notif->read_at) ? 'bg-crimson-500/5' : '' }}">
                                    <div class="text-xs font-semibold text-white mb-1">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                                    <div class="text-xs text-gray-400 line-clamp-2">{{ $notif->data['message'] ?? '' }}</div>
                                    <div class="text-[10px] text-gray-500 mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="p-6 text-center text-xs text-gray-500">Belum ada notifikasi.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-3 pl-3 border-l border-white/10 group">
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-semibold text-white group-hover:text-crimson-400 transition-colors">{{ $user->name }}</div>
                            <div class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">{{ $user->role->label() }}</div>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-crimson-500/20 border border-crimson-500/40 flex items-center justify-center text-crimson-400 font-display text-sm">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <iconify-icon icon="lucide:chevron-down" class="text-gray-500 text-sm"></iconify-icon>
                    </button>

                    <div x-show="open" x-transition
                         class="absolute right-0 mt-3 w-52 bg-surface border border-white/10 rounded-2xl shadow-2xl overflow-hidden z-50"
                         style="display: none;">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-3 text-sm text-gray-300 hover:bg-white/5 hover:text-white">
                            <iconify-icon icon="lucide:user"></iconify-icon>
                            Profil &amp; Kata Sandi
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-3 text-sm text-red-400 hover:bg-red-500/10 text-left border-t border-white/5">
                                <iconify-icon icon="lucide:log-out"></iconify-icon>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="no-print px-4 sm:px-8 lg:px-10 pt-6 space-y-3">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between gap-3 px-5 py-3.5 rounded-xl bg-green-500/10 border border-green-500/30 text-green-300 text-sm">
                    <div class="flex items-center gap-2.5">
                        <iconify-icon icon="lucide:check-circle-2" class="text-lg text-green-400"></iconify-icon>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-400 hover:text-white"><iconify-icon icon="lucide:x"></iconify-icon></button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between gap-3 px-5 py-3.5 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-sm">
                    <div class="flex items-center gap-2.5">
                        <iconify-icon icon="lucide:alert-circle" class="text-lg text-red-400"></iconify-icon>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-red-400 hover:text-white"><iconify-icon icon="lucide:x"></iconify-icon></button>
                </div>
            @endif

            @if($errors->any())
                <div class="px-5 py-3.5 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-sm">
                    <div class="font-semibold mb-1">Terdapat kesalahan pada input Anda:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-4 sm:p-8 lg:p-10">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
