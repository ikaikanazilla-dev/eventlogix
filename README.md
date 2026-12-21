<p align="center">
  <img src="public/images/brand/logo-horizontal-dark.svg" width="240" alt="EVENTLOGIX Logo">
</p>

<h3 align="center">Every Asset. Every Event. Under Control.</h3>

<p align="center">
  Sistem Manajemen Inventaris Gudang, Pengajuan Logistik, Peminjaman, Distribusi, dan Monitoring Kondisi Peralatan Event berbasis Laravel &amp; MySQL.
</p>

---

## Tentang EVENTLOGIX

**EVENTLOGIX** adalah platform terpusat untuk mengelola siklus hidup aset produksi event secara menyeluruh — mulai dari pencatatan stok gudang, pengajuan kebutuhan logistik oleh koordinator event, verifikasi dan alokasi stok berbasis transaksi database, penerbitan Surat Jalan A4 &amp; pelacakan pengiriman oleh petugas lapangan, inspeksi pengembalian (baik maupun rusak), hingga pelaporan analitik eksekutif.

---

## Teknologi yang Digunakan

### Backend
- **PHP**: `^8.3`
- **Framework**: Laravel `^13.17`
- **Database**: MySQL 8.0+ (Eloquent ORM, Migrations, Seeders, `DB::transaction` &amp; `lockForUpdate()`)
- **PDF &amp; Surat Jalan**: `barryvdh/laravel-dompdf` (`^3.1`)
- **Excel Export (`.xlsx`)**: `openspout/openspout` (`^5.3`)

### Frontend
- **Templating**: Laravel Blade
- **Styling**: Tailwind CSS `^4.0` (`@tailwindcss/vite`)
- **Interaktivitas &amp; Grafik**: Alpine.js `^3.17`, Chart.js `^4.6`
- **Animasi &amp; Ikon**: GSAP `^3.15` + ScrollTrigger, Lenis `^1.3`, Iconify / Lucide
- **Bundler**: Vite `^8.0`

### Testing &amp; QA
- **Automated Backend/Unit/Feature**: PHPUnit `^12.5`
- **Browser &amp; Responsive QA**: `playwright-core` `^1.66` + Google Chrome headless

---

## Role Pengguna &amp; Fitur Utama

| Role | Identifier | Tanggung Jawab &amp; Fitur Utama |
|---|---|---|
| **Admin Gudang** | `admin_gudang` | Mengelola inventaris barang, kategori, penyesuaian stok (audit trail `stock_movements`), manajemen akun user, verifikasi/approval permintaan logistik, pembuatan distribusi, inspeksi pengembalian, laporan &amp; export. |
| **Koordinator Event** | `koordinator_event` | Mengelola data event miliknya, melihat ketersediaan stok gudang, mengajukan permintaan logistik multi-item, memantau status permintaan dan distribusi untuk event miliknya. |
| **Petugas Lapangan** | `petugas_lapangan` | Melihat tugas distribusi yang ditugaskan kepadanya, mengakses &amp; mencetak Surat Jalan A4, memperbarui status pengiriman (`ready` &rarr; `picked_up` &rarr; `in_transit` &rarr; `delivered` &rarr; `received` &rarr; `returned`), dan mencatat inspeksi kondisi alat. |
| **Manajer / Pimpinan** | `manajer` | Mengakses Executive Overview dashboard (utilisasi aset, fulfillment rate, tren bulanan), meninjau antrian persetujuan, melihat 8 jenis laporan operasional (Print, PDF, Excel), dan mengaudit Activity Logs. |

---

## Demo Access (Click to Fill)

Halaman login (`/login`) menyediakan panel **Demo Access (Click to Fill)** dengan empat tombol role untuk mempercepat pengujian di environment pengembangan:

1. **Admin Gudang** (`admin@eventlogix.com`) — *Warehouse overview*
2. **Koordinator Event** (`koordinator@eventlogix.com`) — *Logistics planning*
3. **Petugas Lapangan** (`petugas@eventlogix.com`) — *Field operations*
4. **Manajer** (`manajer@eventlogix.com`) — *Executive analytics*

### Cara Penggunaan
1. Buka halaman login (`/login`).
2. Klik salah satu tombol pada bagian **Demo Access (Click to Fill)**.
3. Field **Email Address** dan **Password** akan terisi otomatis sesuai role yang dipilih (dan tetap dapat diedit).
4. Tekan tombol **Sign In** untuk masuk melalui proses autentikasi standar Laravel.
5. Anda akan diarahkan secara otomatis ke dashboard sesuai role akun tersebut.

### Ketentuan Keamanan Demo Access
- Panel **Demo Access** hanya dirender pada environment `local` dan `testing`.
- Pada environment `production`, panel dan skrip pengisian otomatis **tidak dirender sama sekali**.
- Sumber konfigurasi tunggal akun dan password demo didefinisikan di [`config/demo.php`](config/demo.php) yang membaca variabel environment `DEMO_USER_PASSWORD` dan disinkronkan langsung dengan [`database/seeders/DatabaseSeeder.php`](database/seeders/DatabaseSeeder.php).
- Tidak ada endpoint login bypass; seluruh login tetap melalui validasi, CSRF protection, rate limiting, pengecekan akun aktif (`is_active`), dan verifikasi hash password.

---

## Persyaratan Sistem

- **PHP** >= 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, `intl`, `fileinfo`)
- **Composer** >= 2.x
- **Node.js** >= 20.x &amp; **npm**
- **MySQL** >= 8.0

---

## Instalasi &amp; Konfigurasi Lokal

1. **Clone / masuk ke direktori proyek dan instal dependensi:**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Konfigurasi Database MySQL &amp; Demo Password di `.env`:**
   ```env
   APP_NAME=EVENTLOGIX
   APP_ENV=local

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=eventlogix
   DB_USERNAME=root
   DB_PASSWORD=

   # Opsional: atur password untuk akun demo seeder pada environment local/testing
   DEMO_USER_PASSWORD=
   ```
   *(Pastikan database MySQL `eventlogix` dan `eventlogix_testing` untuk pengujian PHPUnit sudah dibuat.)*

4. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Kompilasi asset frontend (Vite):**
   ```bash
   # Untuk production build lokal
   npm run build

   # Atau untuk development server dengan hot reload
   npm run dev
   ```

6. **Jalankan server pengembangan Laravel:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.

---

## Pengujian &amp; Hasil QA Terbaru

### Menjalankan Pengujian
- **PHPUnit (Unit &amp; Feature Tests pada database `eventlogix_testing`):**
  ```bash
  php artisan test
  ```
- **Playwright Browser &amp; Responsive QA** *(memerlukan `playwright-core` &amp; Google Chrome terpasang dan server berjalan di `http://127.0.0.1:8765`)*:
  ```bash
  php artisan serve --host=127.0.0.1 --port=8765 &
  node tests/Browser/qa-browser.mjs
  ```

### Hasil Verifikasi Terakhir
- **Vite Production Build (`npm run build`)**: Passed (`942ms`).
- **PHPUnit (`php artisan test`)**: **23 passed, 0 failed** (`125 assertions`), termasuk validasi visibilitas Demo Access di `testing` dan penyembunyiannya di `production`, serta batas otorisasi & validasi CRUD.
- **Playwright Browser QA (`tests/Browser/qa-browser.mjs`)**: **1,072 passed, 0 failed** (`issues: []`):
  - **35 halaman** diuji (publik, autentikasi, 4 dashboard role, seluruh CRUD, Surat Jalan, laporan, notifikasi, activity logs, profil).
  - **12 viewport** diuji (`320px`, `360px`, `375px`, `390px`, `430px`, `768px`, `820px`, `1024px`, `1280px`, `1366px`, `1440px`, `1920px`).
  - **4 akun Demo Access** berhasil diuji end-to-end (klik tombol Demo Access &rarr; email &amp; password terisi &rarr; klik Masuk &rarr; redirect ke dashboard masing-masing role &rarr; keluar berhasil).

*Catatan:* Hasil QA di atas mencerminkan cakupan skenario yang telah diautomasi pada environment lokal dan belum mencakup uji beban produksi atau audit deployment server/HTTPS.

---

## Struktur Proyek

```text
EVENTLOGIX/
├── app/
│   ├── Enums/              # Status & role enums beserta transisi state
│   ├── Http/
│   │   ├── Controllers/    # Controller per modul & 4 role dashboard
│   │   └── Middleware/     # EnsureRole & EnsureUserIsActive
│   ├── Models/             # Eloquent models & relasi
│   ├── Notifications/      # Database notifications
│   ├── Policies/           # Authorization policies (anti-IDOR)
│   └── Services/           # Business logic transaksional (lockForUpdate)
├── config/
│   └── demo.php            # Single source of truth akun demo (local/testing)
├── database/
│   ├── factories/          # Model factories untuk testing
│   ├── migrations/         # Skema MySQL terstandarisasi
│   └── seeders/            # DatabaseSeeder data operasional & demo
├── desain/                 # Referensi desain HTML awal (dipertahankan utuh)
├── docs/                   # Dokumentasi desain, implementasi, QA, & demo
├── public/                 # Asset publik, favicon, manifest, & build Vite
├── resources/
│   ├── css/                # Tailwind CSS v4 & Dark Luxury theme tokens
│   ├── js/                 # Alpine.js, Chart.js, GSAP, Lenis, Iconify
│   └── views/              # Blade templates & shared components
├── routes/
│   └── web.php             # Definisi seluruh route aplikasi
└── tests/
    ├── Browser/            # Playwright QA script (qa-browser.mjs)
    ├── Feature/            # Feature & RBAC/workflow tests
    └── Unit/               # Unit tests transisi & kalkulasi
```

---

## Dokumentasi Terkait

- [DESIGN_MAPPING.md](docs/DESIGN_MAPPING.md) — Pemetaan file `desain/` ke halaman Blade.
- [IMPLEMENTATION_REPORT.md](docs/IMPLEMENTATION_REPORT.md) — Ringkasan arsitektur, migrasi, dan modul.
- [QA_REPORT.md](docs/QA_REPORT.md) — Laporan audit fungsional, keamanan, dan perbaikan bug.
- [RESPONSIVE_AUDIT_REPORT.md](docs/RESPONSIVE_AUDIT_REPORT.md) — Laporan audit responsivitas 12 viewport &amp; optimasi tabel mobile.
- [BRAND_ASSET_REPORT.md](docs/BRAND_ASSET_REPORT.md) — Laporan implementasi logo, favicon, dan PWA manifest.
- [DEMO_GUIDE.md](docs/DEMO_GUIDE.md) — Panduan skenario demo end-to-end.
- [FINAL_ACCEPTANCE_REPORT.md](docs/FINAL_ACCEPTANCE_REPORT.md) — Laporan penerimaan akhir, batasan sistem, dan risiko menuju produksi.
