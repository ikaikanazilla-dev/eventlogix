@extends('layouts.guest')

@section('title', 'EVENTLOGIX - Kendali Penuh Logistik & Inventaris Event')
@section('body_class', 'bg-offblack text-white font-sans antialiased')

@section('content')
<div class="min-h-screen bg-offblack flex flex-col w-full relative overflow-x-hidden" x-data="{ mobileNav: false }">
    <!-- Header Kaca Tetap -->
    <header class="fixed top-0 left-0 right-0 h-20 glass-header z-50 flex items-center justify-between px-6 md:px-12 lg:px-16 transition-all duration-300 premium">
        <a href="{{ route('landing') }}" class="flex items-center shrink-0">
            <x-brand-logo variant="light" size="md" class="h-8 sm:h-10" />
        </a>

        <nav class="hidden lg:flex items-center gap-8 text-[12px] font-semibold tracking-widest uppercase text-gray-300">
            <a href="#home" class="hover:text-white transition-colors duration-300 premium">Beranda</a>
            <a href="#platform" class="hover:text-white transition-colors duration-300 premium">Platform</a>
            <a href="#features" class="hover:text-white transition-colors duration-300 premium">Fitur</a>
            <a href="#workflow" class="hover:text-white transition-colors duration-300 premium">Alur Kerja</a>
            <a href="#about" class="hover:text-white transition-colors duration-300 premium">Tentang</a>
        </nav>

        <div class="flex items-center gap-4 sm:gap-6">
            <div class="hidden md:flex items-center gap-2 text-xs font-medium text-gray-400">
                <div class="w-2 h-2 rounded-full bg-green-500 pulse-green"></div>
                <span>SISTEM SIAP</span>
            </div>
            @auth
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-lg bg-crimson-500 text-sm font-semibold hover:bg-crimson-400 transition-all duration-300 premium">
                    Buka Dasbor
                </a>
            @else
                <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-white transition-colors duration-300 text-gray-300">Masuk</a>
                <a href="{{ route('login') }}" class="hidden sm:flex px-5 py-2.5 rounded-lg bg-surface border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all duration-300 premium">
                    Buka Dasbor
                </a>
            @endauth
            <button @click="mobileNav = !mobileNav" aria-label="Buka menu navigasi" class="lg:hidden w-10 h-10 rounded-lg bg-surface border border-white/10 flex items-center justify-center text-gray-300">
                <iconify-icon icon="lucide:menu" class="text-xl"></iconify-icon>
            </button>
        </div>
    </header>

    <!-- Menu Navigasi Mobile -->
    <div x-show="mobileNav" x-transition class="fixed top-20 inset-x-0 bg-deepblack/95 backdrop-blur-xl border-b border-white/10 p-6 z-40 lg:hidden space-y-4" style="display: none;">
        <a @click="mobileNav = false" href="#home" class="block text-sm font-semibold uppercase tracking-wider text-gray-300 hover:text-white">Beranda</a>
        <a @click="mobileNav = false" href="#platform" class="block text-sm font-semibold uppercase tracking-wider text-gray-300 hover:text-white">Platform</a>
        <a @click="mobileNav = false" href="#features" class="block text-sm font-semibold uppercase tracking-wider text-gray-300 hover:text-white">Fitur</a>
        <a @click="mobileNav = false" href="#workflow" class="block text-sm font-semibold uppercase tracking-wider text-gray-300 hover:text-white">Alur Kerja</a>
        <a @click="mobileNav = false" href="{{ route('login') }}" class="block w-full text-center py-3 rounded-xl bg-crimson-500 text-white font-semibold text-sm">Masuk / Buka Dasbor</a>
    </div>

    <main>
        <!-- Bagian Hero -->
        <section id="home" class="relative min-h-[95vh] pt-32 pb-20 px-6 md:px-12 lg:px-16 flex flex-col justify-center">
            <div class="absolute inset-0 z-0 overflow-hidden">
                <div class="absolute inset-0 bg-deepblack z-10 opacity-60"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-deepblack/80 to-offblack z-10"></div>
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070&auto=format&fit=crop" alt="Produksi Event" class="w-full h-full object-cover object-center opacity-40 scale-105">
            </div>

            <div class="relative z-20 max-w-6xl mx-auto w-full">
                <div class="gsap-hero-element mb-8 inline-flex items-center gap-3 px-4 py-2 rounded-full border border-white/10 glass-panel">
                    <div class="w-2 h-2 rounded-full bg-green-500 pulse-green"></div>
                    <span class="text-xs font-semibold tracking-wider text-gray-300 uppercase">OPERASIONAL LANGSUNG / SISTEM SIAP</span>
                </div>

                <h1 class="font-display text-5xl md:text-7xl lg:text-8xl leading-[0.9] tracking-tight mb-8">
                    <div class="gsap-hero-text overflow-hidden"><span class="block">SETIAP <span class="text-crimson-400">ASET.</span></span></div>
                    <div class="gsap-hero-text overflow-hidden"><span class="block">SETIAP <span class="text-crimson-400">EVENT.</span></span></div>
                    <div class="gsap-hero-text overflow-hidden"><span class="block">DALAM <span class="text-crimson-400">KENDALI.</span></span></div>
                </h1>

                <p class="gsap-hero-element text-lg md:text-xl text-gray-400 max-w-2xl mb-12 font-medium leading-relaxed">
                    Satu platform terpusat untuk mengendalikan inventaris gudang, mengoordinasikan logistik event, dan memantau setiap pergerakan operasional secara akurat.
                </p>

                <div class="gsap-hero-element flex flex-col sm:flex-row gap-4">
                    <a href="#features" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl bg-crimson-500 text-white font-semibold text-lg hover:bg-crimson-400 transition-all duration-300 shadow-[0_4px_20px_rgba(225,29,72,0.3)] hover:shadow-[0_8px_30px_rgba(225,29,72,0.5)] transform hover:-translate-y-1 premium group">
                        Jelajahi Platform
                        <iconify-icon icon="lucide:arrow-up-right" class="text-xl group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform premium"></iconify-icon>
                    </a>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-transparent border border-white/20 text-white font-semibold text-lg hover:bg-white/5 transition-all duration-300 premium">
                        Buka Dasbor
                    </a>
                </div>
            </div>
        </section>

        <!-- Pilar Platform -->
        <section id="platform" class="relative z-20 px-6 md:px-12 lg:px-16 py-16 border-y border-white/5 bg-deepblack">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12">
                <div class="gsap-trust-item group">
                    <div class="w-12 h-12 rounded-xl bg-surface border border-white/10 flex items-center justify-center mb-6 group-hover:border-crimson-500/50 group-hover:bg-crimson-500/10 transition-all duration-300 premium">
                        <iconify-icon icon="lucide:package" class="text-2xl text-gray-400 group-hover:text-crimson-400 transition-colors"></iconify-icon>
                    </div>
                    <h3 class="font-display tracking-wide uppercase text-lg mb-2">INVENTARIS TERPUSAT</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Sumber data tunggal dan akurat untuk seluruh aset pergudangan.</p>
                </div>

                <div class="gsap-trust-item group">
                    <div class="w-12 h-12 rounded-xl bg-surface border border-white/10 flex items-center justify-center mb-6 group-hover:border-crimson-500/50 group-hover:bg-crimson-500/10 transition-all duration-300 premium">
                        <iconify-icon icon="lucide:truck" class="text-2xl text-gray-400 group-hover:text-crimson-400 transition-colors"></iconify-icon>
                    </div>
                    <h3 class="font-display tracking-wide uppercase text-lg mb-2">LOGISTIK TERKENDALI</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Pengajuan terstruktur dan pelacakan pengiriman yang dapat diverifikasi.</p>
                </div>

                <div class="gsap-trust-item group">
                    <div class="w-12 h-12 rounded-xl bg-surface border border-white/10 flex items-center justify-center mb-6 group-hover:border-crimson-500/50 group-hover:bg-crimson-500/10 transition-all duration-300 premium">
                        <iconify-icon icon="lucide:activity" class="text-2xl text-gray-400 group-hover:text-crimson-400 transition-colors"></iconify-icon>
                    </div>
                    <h3 class="font-display tracking-wide uppercase text-lg mb-2">PEMANTAUAN REAL-TIME</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Catatan kondisi peralatan langsung dan pembaruan status seketika.</p>
                </div>

                <div class="gsap-trust-item group">
                    <div class="w-12 h-12 rounded-xl bg-surface border border-white/10 flex items-center justify-center mb-6 group-hover:border-crimson-500/50 group-hover:bg-crimson-500/10 transition-all duration-300 premium">
                        <iconify-icon icon="lucide:bar-chart-2" class="text-2xl text-gray-400 group-hover:text-crimson-400 transition-colors"></iconify-icon>
                    </div>
                    <h3 class="font-display tracking-wide uppercase text-lg mb-2">PELAPORAN BERBASIS DATA</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Analitik menyeluruh untuk pengawasan dan keputusan manajemen.</p>
                </div>
            </div>
        </section>

        <!-- Fitur Utama -->
        <section id="features" class="py-24 px-6 md:px-12 lg:px-16 bg-offblack relative z-20">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-[1fr_1.5fr] gap-16">
                <div class="relative">
                    <div class="lg:sticky lg:top-32">
                        <h2 class="font-display text-4xl md:text-5xl leading-tight mb-6">
                            <span class="block">SATU PLATFORM.</span>
                            <span class="text-gray-500 block">KENDALI PENUH.</span>
                        </h2>
                        <p class="text-gray-400 mb-10 text-lg leading-relaxed max-w-md">
                            EVENTLOGIX menghadirkan visibilitas menyeluruh. Dari rak gudang hingga panggung event, setiap siklus hidup aset tercatat dan terkelola dengan rapi.
                        </p>

                        <div class="space-y-4 max-w-md">
                            <details class="group bg-surface border border-white/10 rounded-xl p-4 cursor-pointer hover:border-white/20 transition-colors">
                                <summary class="flex justify-between items-center font-semibold uppercase text-sm tracking-wider">
                                    Ruang Kerja Berbasis Peran
                                    <iconify-icon icon="lucide:plus" class="text-xl text-gray-500 group-open:rotate-45 transition-transform duration-300"></iconify-icon>
                                </summary>
                                <div class="mt-4 text-sm text-gray-400 leading-relaxed">
                                    Dasbor khusus untuk Admin Gudang, Koordinator Event, Petugas Lapangan, dan Manajer guna memastikan alur kerja yang fokus dan aman.
                                </div>
                            </details>
                            <details class="group bg-surface border border-white/10 rounded-xl p-4 cursor-pointer hover:border-white/20 transition-colors">
                                <summary class="flex justify-between items-center font-semibold uppercase text-sm tracking-wider">
                                    Audit &amp; Akuntabilitas
                                    <iconify-icon icon="lucide:plus" class="text-xl text-gray-500 group-open:rotate-45 transition-transform duration-300"></iconify-icon>
                                </summary>
                                <div class="mt-4 text-sm text-gray-400 leading-relaxed">
                                    Jejak audit lengkap untuk setiap pergerakan stok, laporan kondisi alat, serta bukti serah terima pengiriman.
                                </div>
                            </details>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="gsap-feature-card group relative overflow-hidden rounded-[32px] bg-crimson-gradient p-8 sm:p-10 shadow-lg">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-12">
                                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30">
                                    <iconify-icon icon="lucide:package" class="text-3xl text-white"></iconify-icon>
                                </div>
                                <span class="text-white/60 font-display text-4xl">01</span>
                            </div>
                            <h3 class="text-2xl font-display uppercase tracking-wide text-white mb-3">Inteligensi Inventaris</h3>
                            <p class="text-white/80 text-base mb-6 leading-relaxed">
                                Pantau ketersediaan stok gudang, kategori barang, dan kondisi unit secara langsung untuk mencegah kekurangan alat sebelum event dimulai.
                            </p>
                            <div class="mt-auto flex gap-2 flex-wrap">
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-medium text-white">Pelacakan Stok</span>
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-medium text-white">Audit Kondisi</span>
                            </div>
                        </div>
                    </div>

                    <div class="gsap-feature-card group relative overflow-hidden rounded-[32px] bg-surface border border-white/5 p-8 sm:p-10 hover:border-white/20 transition-all duration-500 premium">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-12">
                                <div class="w-14 h-14 rounded-2xl bg-elevated border border-white/10 flex items-center justify-center group-hover:bg-white/5 transition-colors">
                                    <iconify-icon icon="lucide:calendar" class="text-3xl text-gray-400 group-hover:text-white transition-colors"></iconify-icon>
                                </div>
                                <span class="text-white/20 font-display text-4xl group-hover:text-white/40 transition-colors">02</span>
                            </div>
                            <h3 class="text-2xl font-display uppercase tracking-wide text-white mb-3">Operasional Event</h3>
                            <p class="text-gray-400 text-base mb-6 leading-relaxed">
                                Perencanaan kebutuhan event secara terpusat. Hubungkan aset gudang langsung ke jadwal event agar pelaksanaan berjalan lancar.
                            </p>
                            <div class="mt-auto flex gap-2 flex-wrap">
                                <span class="px-3 py-1 rounded-full bg-elevated border border-white/5 text-xs font-medium text-gray-300">Sinkronisasi Jadwal</span>
                            </div>
                        </div>
                    </div>

                    <div class="gsap-feature-card group relative overflow-hidden rounded-[32px] bg-surface border border-white/5 p-8 sm:p-10 hover:border-white/20 transition-all duration-500 premium">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-12">
                                <div class="w-14 h-14 rounded-2xl bg-elevated border border-white/10 flex items-center justify-center group-hover:bg-white/5 transition-colors">
                                    <iconify-icon icon="lucide:truck" class="text-3xl text-gray-400 group-hover:text-white transition-colors"></iconify-icon>
                                </div>
                                <span class="text-white/20 font-display text-4xl group-hover:text-white/40 transition-colors">03</span>
                            </div>
                            <h3 class="text-2xl font-display uppercase tracking-wide text-white mb-3">Pengajuan Logistik</h3>
                            <p class="text-gray-400 text-base mb-6 leading-relaxed">
                                Alur persetujuan yang tertib bagi koordinator saat mengajukan peralatan. Pengecekan stok otomatis mencegah alokasi ganda.
                            </p>
                        </div>
                    </div>

                    <div class="gsap-feature-card group relative overflow-hidden rounded-[32px] bg-crimson-gradient p-8 sm:p-10 shadow-lg">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-12">
                                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30">
                                    <iconify-icon icon="lucide:arrow-down-up" class="text-3xl text-white"></iconify-icon>
                                </div>
                                <span class="text-white/60 font-display text-4xl">04</span>
                            </div>
                            <h3 class="text-2xl font-display uppercase tracking-wide text-white mb-3">Peminjaman &amp; Pengembalian</h3>
                            <p class="text-white/80 text-base mb-6 leading-relaxed">
                                Akuntabilitas di setiap tahap. Serah terima terdokumentasi dan protokol inspeksi pengembalian menjaga kelayakan seluruh aset.
                            </p>
                            <div class="mt-auto flex gap-2 flex-wrap">
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-medium text-white">Surat Jalan A4</span>
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-medium text-white">Pengembalian Bertahap</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Etalase Operasional -->
        <section id="workflow" class="py-24 bg-deepblack border-y border-white/5 relative z-20 overflow-hidden">
            <div class="px-6 md:px-12 lg:px-16 mb-12">
                <h2 class="font-display text-3xl md:text-4xl uppercase tracking-wide max-w-7xl mx-auto">
                    Etalase <span class="text-gray-500">Operasional</span>
                </h2>
            </div>

            <div class="flex overflow-x-auto hide-scrollbar gap-6 px-6 md:px-12 lg:px-16 pb-12 snap-x snap-mandatory">
                <div class="gsap-showcase flex-none w-[85vw] sm:w-[500px] h-[560px] rounded-[32px] border border-white/10 shadow-2xl relative overflow-hidden group snap-center bg-surface">
                    <img src="{{ asset('images/warehouse-management.jpg') }}" alt="Manajemen Gudang - Fasilitas Inventaris EVENTLOGIX" class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105 premium">
                    <div class="absolute inset-0 bg-gradient-to-t from-deepblack via-deepblack/60 to-transparent"></div>
                    <div class="absolute top-6 right-6 px-3 py-1.5 rounded-full bg-black/50 backdrop-blur-md border border-white/10 flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-500"></div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-white">Aktif</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 flex flex-col justify-end">
                        <h3 class="font-display text-2xl uppercase tracking-wide text-white mb-2">Manajemen Gudang</h3>
                        <p class="text-gray-300 text-sm mb-6">Kategorisasi inventaris dan pemantauan jumlah stok secara langsung.</p>
                        <div class="glass-panel rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex gap-4">
                                <div>
                                    <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Total Aset</div>
                                    <div class="font-display text-xl tabular-nums">{{ number_format($stats['total_assets']) }}</div>
                                </div>
                                <div class="w-px bg-white/10"></div>
                                <div>
                                    <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tersedia</div>
                                    <div class="font-display text-xl text-green-400 tabular-nums">{{ number_format($stats['available_assets']) }}</div>
                                </div>
                            </div>
                            <a href="{{ route('login') }}" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-colors">
                                <iconify-icon icon="lucide:arrow-right" class="text-xl"></iconify-icon>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="gsap-showcase flex-none w-[85vw] sm:w-[500px] h-[560px] rounded-[32px] relative overflow-hidden group snap-center">
                    <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?q=80&w=2070&auto=format&fit=crop" alt="Distribusi Peralatan" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 premium">
                    <div class="absolute inset-0 bg-gradient-to-t from-deepblack via-deepblack/60 to-transparent"></div>
                    <div class="absolute top-6 right-6 px-3 py-1.5 rounded-full bg-black/50 backdrop-blur-md border border-white/10 flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-white">Dalam Perjalanan</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 flex flex-col justify-end">
                        <h3 class="font-display text-2xl uppercase tracking-wide text-white mb-2">Distribusi Peralatan</h3>
                        <p class="text-gray-300 text-sm mb-6">Pelacakan pengiriman petugas lapangan dan konfirmasi serah terima.</p>
                        <div class="glass-panel rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex gap-4">
                                <div>
                                    <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Pengiriman</div>
                                    <div class="font-display text-xl tabular-nums">{{ number_format($stats['deliveries_total']) }}</div>
                                </div>
                                <div class="w-px bg-white/10"></div>
                                <div>
                                    <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Selesai</div>
                                    <div class="font-display text-xl text-blue-400 tabular-nums">{{ number_format($stats['deliveries_completed']) }}</div>
                                </div>
                            </div>
                            <a href="{{ route('login') }}" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-colors">
                                <iconify-icon icon="lucide:arrow-right" class="text-xl"></iconify-icon>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="gsap-showcase flex-none w-[85vw] sm:w-[500px] h-[560px] rounded-[32px] relative overflow-hidden group snap-center">
                    <img src="https://images.unsplash.com/photo-1587293852726-70cdb56c2866?q=80&w=2072&auto=format&fit=crop" alt="Inspeksi Kondisi" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 premium">
                    <div class="absolute inset-0 bg-gradient-to-t from-deepblack via-deepblack/60 to-transparent"></div>
                    <div class="absolute top-6 right-6 px-3 py-1.5 rounded-full bg-black/50 backdrop-blur-md border border-white/10 flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-white">Inspeksi</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 flex flex-col justify-end">
                        <h3 class="font-display text-2xl uppercase tracking-wide text-white mb-2">Pengembalian &amp; Kondisi</h3>
                        <p class="text-gray-300 text-sm mb-6">Pemeriksaan kondisi peralatan secara ketat saat barang kembali ke gudang.</p>
                        <div class="glass-panel rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex gap-4">
                                <div>
                                    <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Unit Bermasalah</div>
                                    <div class="font-display text-xl text-yellow-400 tabular-nums">{{ number_format($stats['damaged_assets']) }}</div>
                                </div>
                            </div>
                            <a href="{{ route('login') }}" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-colors">
                                <iconify-icon icon="lucide:arrow-right" class="text-xl"></iconify-icon>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Keunggulan -->
        <section id="about" class="py-24 px-6 md:px-12 lg:px-16 bg-offblack relative z-20">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-surface rounded-[24px] p-8 border border-white/5 hover:border-white/10 transition-colors">
                    <div class="w-12 h-12 rounded-full bg-elevated flex items-center justify-center mb-6">
                        <iconify-icon icon="lucide:check-circle-2" class="text-2xl text-green-500"></iconify-icon>
                    </div>
                    <h4 class="font-display text-xl uppercase mb-3">Akurasi Operasional</h4>
                    <p class="text-sm text-gray-400 leading-relaxed mb-6">
                        Hilangkan risiko peralatan tercecer dan selisih stok. Pencatatan presisi memastikan Anda selalu mengetahui jumlah dan lokasi aset.
                    </p>
                    <div class="flex items-end gap-2">
                        <span class="font-display text-4xl text-white">99.9%</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wide mb-1">Akurasi Inventaris</span>
                    </div>
                </div>

                <div class="bg-surface rounded-[24px] p-8 border border-white/5 hover:border-white/10 transition-colors">
                    <div class="w-12 h-12 rounded-full bg-elevated flex items-center justify-center mb-6">
                        <iconify-icon icon="lucide:zap" class="text-2xl text-blue-500"></iconify-icon>
                    </div>
                    <h4 class="font-display text-xl uppercase mb-3">Koordinasi Lebih Cepat</h4>
                    <p class="text-sm text-gray-400 leading-relaxed mb-6">
                        Percepat alur pengajuan antara koordinator event dan admin gudang tanpa komunikasi berulang yang memakan waktu.
                    </p>
                    <div class="flex items-end gap-2">
                        <span class="font-display text-4xl text-white">-40%</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wide mb-1">Waktu Proses</span>
                    </div>
                </div>

                <div class="bg-surface rounded-[24px] p-8 border border-white/5 hover:border-white/10 transition-colors">
                    <div class="w-12 h-12 rounded-full bg-elevated flex items-center justify-center mb-6">
                        <iconify-icon icon="lucide:eye" class="text-2xl text-crimson-400"></iconify-icon>
                    </div>
                    <h4 class="font-display text-xl uppercase mb-3">Visibilitas Manajemen</h4>
                    <p class="text-sm text-gray-400 leading-relaxed mb-6">
                        Pimpinan memperoleh akses langsung terhadap tingkat utilisasi aset, laporan kerusakan, dan analitik efisiensi operasional.
                    </p>
                    <div class="flex items-end gap-2">
                        <span class="font-display text-4xl text-white">Langsung</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wide mb-1">Akses Data</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Akhir -->
        <section class="py-24 px-4 sm:px-8 md:px-12 lg:px-16 bg-offblack relative z-20">
            <div class="max-w-7xl mx-auto bg-crimson-gradient rounded-[32px] p-10 md:p-20 relative overflow-hidden text-center">
                <div class="absolute -inset-10 flex items-center justify-center opacity-10 pointer-events-none select-none overflow-hidden">
                    <span class="font-display text-[10rem] md:text-[15rem] leading-none whitespace-nowrap text-black">EVENTLOGIX</span>
                </div>

                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="font-display text-3xl md:text-6xl text-white mb-6 uppercase tracking-tight">
                        SIAP MENGENDALIKAN OPERASIONAL EVENT ANDA?
                    </h2>
                    <p class="text-white/80 text-lg mb-10">
                        Kelola inventaris gudang, pengajuan logistik, distribusi lapangan, dan pelaporan manajemen dalam satu sistem terpadu.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-white text-black font-semibold text-lg hover:bg-gray-100 transition-all duration-300 premium shadow-xl transform hover:-translate-y-1">
                            Masuk ke EVENTLOGIX
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-transparent border border-white/30 text-white font-semibold text-lg hover:bg-white/10 transition-all duration-300 premium">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-deepblack border-t border-white/5 pt-20 pb-10 px-6 md:px-12 lg:px-16 relative z-20">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">
            <div class="lg:col-span-2">
                <div class="mb-6">
                    <x-brand-logo variant="light" size="sm" />
                </div>
                <p class="text-sm text-gray-500 leading-relaxed max-w-sm mb-6">
                    Sistem manajemen inventaris dan logistik terpadu yang dirancang khusus untuk operasional event berskala profesional.
                </p>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface border border-white/5">
                    <div class="w-1.5 h-1.5 rounded-full bg-green-500 pulse-green"></div>
                    <span class="text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Semua Sistem Beroperasi</span>
                </div>
            </div>

            <div>
                <h5 class="font-display text-sm tracking-widest uppercase mb-6 text-white">Platform</h5>
                <ul class="space-y-4 text-sm text-gray-500">
                    <li><a href="#features" class="hover:text-white transition-colors">Fitur Utama</a></li>
                    <li><a href="#workflow" class="hover:text-white transition-colors">Alur Kerja</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Ruang Kerja Peran</a></li>
                </ul>
            </div>

            <div>
                <h5 class="font-display text-sm tracking-widest uppercase mb-6 text-white">Modul</h5>
                <ul class="space-y-4 text-sm text-gray-500">
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Kontrol Inventaris</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Pengajuan Logistik</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Distribusi</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Laporan &amp; Analitik</a></li>
                </ul>
            </div>

            <div>
                <h5 class="font-display text-sm tracking-widest uppercase mb-6 text-white">Akses</h5>
                <ul class="space-y-4 text-sm text-gray-500">
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk</a></li>
                    <li><a href="{{ route('password.request') }}" class="hover:text-white transition-colors">Reset Kata Sandi</a></li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto pt-8 border-t border-white/5 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-gray-600 font-medium">
            <div>&copy; {{ date('Y') }} EVENTLOGIX. Seluruh hak cipta dilindungi.</div>
            <div class="flex gap-6">
                <span>Setiap Aset. Setiap Event. Dalam Kendali.</span>
            </div>
        </div>
    </footer>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.Lenis) {
        const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
    }

    if (window.gsap && window.ScrollTrigger) {
        const tl = gsap.timeline();
        tl.fromTo('.gsap-hero-text span',
            { y: 100, opacity: 0 },
            { y: 0, opacity: 1, duration: 1, stagger: 0.15, ease: "power4.out", delay: 0.15 }
        ).fromTo('.gsap-hero-element',
            { y: 30, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: "power3.out" },
            "-=0.5"
        );

        gsap.fromTo('.gsap-trust-item',
            { y: 40, opacity: 0 },
            {
                y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: "power3.out",
                scrollTrigger: { trigger: '.gsap-trust-item', start: "top 85%" }
            }
        );

        gsap.utils.toArray('.gsap-feature-card').forEach((card) => {
            gsap.fromTo(card,
                { y: 50, opacity: 0 },
                {
                    y: 0, opacity: 1, duration: 0.8, ease: "power3.out",
                    scrollTrigger: { trigger: card, start: "top 85%" }
                }
            );
        });

        gsap.fromTo('.gsap-showcase',
            { opacity: 0, scale: 0.95 },
            {
                opacity: 1, scale: 1, duration: 1, stagger: 0.1, ease: "power3.out",
                scrollTrigger: { trigger: '.gsap-showcase', start: "top 80%" }
            }
        );
    }
});
</script>
@endpush
