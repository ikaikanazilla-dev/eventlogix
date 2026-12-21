# EVENTLOGIX

**Sistem Manajemen Inventaris dan Logistik Peralatan Event**

EVENTLOGIX adalah aplikasi web untuk membantu pengelolaan inventaris
peralatan dan kebutuhan logistik kegiatan event. Aplikasi ini
menghubungkan proses pendataan barang, pengelolaan event, pengajuan
kebutuhan logistik, persetujuan dan alokasi stok, peminjaman, distribusi
ke lokasi acara, pengembalian, pemantauan kondisi barang, hingga
pelaporan operasional.

🌐 **Website:** https://eventlogix.site.je/

## Daftar Isi

-   [Fitur Utama](#fitur-utama)
-   [Peran Pengguna](#peran-pengguna)
-   [Alur Operasional](#alur-operasional)
-   [Teknologi](#teknologi)
-   [Akun Demo](#akun-demo)
-   [Menjalankan Project Secara
    Lokal](#menjalankan-project-secara-lokal)
-   [Pengujian](#pengujian)
-   [Keamanan](#keamanan)

## Fitur Utama

### Inventaris dan Stok

-   Pengelolaan data barang dan kategori inventaris.
-   Pencatatan jumlah stok total, tersedia, dipinjam, dan rusak.
-   Penyesuaian stok dan histori pergerakan barang.
-   Pencarian, filter, pengurutan, dan pagination data inventaris.
-   Pemantauan kondisi barang serta dokumentasi foto.

### Event dan Permintaan Logistik

-   Pengelolaan data event oleh koordinator.
-   Pengajuan kebutuhan logistik dengan banyak item dalam satu
    permintaan.
-   Pemeriksaan ketersediaan stok.
-   Proses persetujuan atau penolakan permintaan.
-   Alokasi stok melalui transaksi database untuk menjaga konsistensi
    data.

### Peminjaman, Pengembalian, dan Distribusi

-   Pencatatan peminjaman barang berdasarkan permintaan yang disetujui.
-   Pengembalian barang secara sebagian maupun keseluruhan.
-   Pemisahan barang baik dan barang rusak saat proses pengembalian.
-   Pengelolaan distribusi barang dan penugasan petugas lapangan.
-   Pembaruan status pengiriman secara bertahap.
-   Surat jalan format A4 yang dapat dicetak atau diunduh sebagai PDF.

### Monitoring dan Laporan

-   Dashboard berbeda sesuai peran pengguna.
-   Monitoring kondisi dan pergerakan inventaris.
-   Notifikasi dan activity log.
-   Delapan jenis laporan operasional.
-   Filter laporan, cetak, ekspor PDF, dan ekspor Excel (`.xlsx`).

## Peran Pengguna

  -----------------------------------------------------------------------
  Role                                Tanggung Jawab
  ----------------------------------- -----------------------------------
  **Admin Gudang**                    Mengelola inventaris, kategori,
                                      pengguna, stok, persetujuan
                                      permintaan, peminjaman, dan
                                      distribusi.

  **Koordinator Event**               Mengelola event serta mengajukan
                                      kebutuhan logistik untuk event yang
                                      ditangani.

  **Petugas Lapangan**                Menjalankan tugas distribusi,
                                      memperbarui status pengiriman, dan
                                      membantu proses pengembalian
                                      barang.

  **Manajer / Pimpinan**              Memantau dashboard eksekutif,
                                      kondisi operasional, dan laporan.
  -----------------------------------------------------------------------

## Alur Operasional

1.  Admin Gudang mendata barang, kategori, dan jumlah stok inventaris.
2.  Koordinator Event membuat event dan mengajukan kebutuhan logistik.
3.  Admin Gudang memeriksa ketersediaan stok, lalu menyetujui atau
    menolak permintaan.
4.  Permintaan yang disetujui diproses menjadi peminjaman dan
    dialokasikan untuk distribusi.
5.  Petugas Lapangan menerima tugas dan memperbarui status pengiriman
    hingga barang diterima.
6.  Setelah kegiatan, barang dikembalikan dan diperiksa kondisinya.
7.  Manajer memantau ringkasan operasional dan laporan melalui
    dashboard.

## Teknologi

  Teknologi        Kegunaan
  ---------------- ---------------------------------------
  Laravel 13       Framework aplikasi backend
  PHP 8.3+         Bahasa pemrograman
  MySQL 8          Database aplikasi
  Blade            Template antarmuka
  Tailwind CSS 4   Styling antarmuka
  Vite 8           Build asset frontend
  Alpine.js        Interaksi antarmuka
  Chart.js         Visualisasi data dan grafik
  GSAP             Animasi antarmuka
  Lenis            Pengalaman scrolling
  DomPDF           Pembuatan dokumen PDF dan surat jalan
  OpenSpout        Ekspor laporan Excel

## Akun Demo

Akun berikut disediakan untuk demonstrasi pada database development.
Berdasarkan konfigurasi bawaan project, password default seeder adalah
**`password`** untuk seluruh akun di bawah ini, kecuali nilai
`DEMO_USER_PASSWORD` di environment diubah.

  Role                 Email                          Password Default
  -------------------- ------------------------------ ------------------
  Admin Gudang         `admin@eventlogix.com`         `password`
  Koordinator Event    `koordinator@eventlogix.com`   `password`
  Petugas Lapangan     `petugas@eventlogix.com`       `password`
  Manajer / Pimpinan   `manajer@eventlogix.com`       `password`

**Website:** https://eventlogix.site.je/

> **Catatan:** Kredensial di atas mengikuti konfigurasi seeder
> development. Akun pada website online dapat berbeda atau belum
> tersedia, tergantung database dan konfigurasi deployment. Jangan
> gunakan password demo untuk akun produksi. Sebelum repository dibuat
> publik, pastikan akun demo tidak memiliki akses ke data atau operasi
> penting pada lingkungan produksi.

## Menjalankan Project Secara Lokal

### Persyaratan

-   PHP 8.3 atau lebih baru yang kompatibel dengan dependency project.
-   Composer.
-   Node.js dan npm.
-   MySQL 8.
-   Ekstensi PHP yang dibutuhkan Laravel dan dependency project.

### 1. Clone repository

Ganti `URL_REPOSITORY` dengan alamat repository GitHub project ini.

``` bash
git clone URL_REPOSITORY
cd EVENTLOGIX
```

### 2. Install dependency

``` bash
composer install
npm install
```

### 3. Siapkan file environment

**Windows PowerShell:**

``` powershell
Copy-Item .env.example .env
```

**macOS/Linux:**

``` bash
cp .env.example .env
```

### 4. Konfigurasi database

Buat database MySQL, misalnya `eventlogix`, kemudian sesuaikan bagian
berikut pada file `.env`:

``` env
APP_NAME=EVENTLOGIX
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventlogix
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL lokal
masing-masing.

### 5. Generate application key

``` bash
php artisan key:generate
```

### 6. Jalankan migration dan seeder

``` bash
php artisan migrate --seed
```

Seeder akan membuat data demonstrasi, termasuk akun untuk empat role
yang tercantum pada bagian Akun Demo.

### 7. Siapkan storage dan build frontend

``` bash
php artisan storage:link
npm run build
```

### 8. Jalankan aplikasi

``` bash
php artisan serve
```

Buka aplikasi melalui browser:

``` text
http://127.0.0.1:8000
```

Halaman login dapat dibuka melalui:

``` text
http://127.0.0.1:8000/login
```

Untuk pengembangan frontend, jalankan Vite pada terminal terpisah:

``` bash
npm run dev
```

## Pengujian

Jalankan automated test dengan perintah:

``` bash
php artisan test
```

Pemeriksaan frontend untuk build production:

``` bash
npm run build
```

Dokumentasi project juga menyediakan panduan demo dan laporan verifikasi
pada folder `docs/`.

## Keamanan

-   Jangan mengunggah file `.env` ke repository GitHub.
-   Pastikan `.env` tercantum di `.gitignore`.
-   Jangan membagikan `APP_KEY`, password database, token, atau
    kredensial rahasia.
-   Gunakan `APP_DEBUG=false` pada environment production.
-   Gunakan password yang kuat dan berbeda untuk akun produksi.
-   Batasi akun demo agar tidak dapat mengubah atau menghapus data
    penting pada website publik.
-   Jika file `.env` atau kredensial pernah terunggah ke repository
    publik, segera rotasi secret dan password yang terdampak.

## Pengembang

**EVENTLOGIX**\
Sistem Manajemen Inventaris dan Logistik Peralatan Event
