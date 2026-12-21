# EVENTLOGIX — Demo & Operational Guide

## 1. Cara Menjalankan Aplikasi Lokal

1. Pastikan MySQL berjalan dan database `eventlogix` sudah terkonfigurasi di `.env`.
2. Pastikan storage symlink dan build asset tersedia:
   ```bash
   php artisan storage:link
   npm run build
   ```
3. Jalankan server pengembangan Laravel:
   ```bash
   php artisan serve
   ```
4. Buka browser dan akses `http://127.0.0.1:8000` (Landing Page) atau `http://127.0.0.1:8000/login` (Halaman Sign In).

## 2. Akun Demonstrasi (Environment Development)

Aplikasi memiliki 4 role pengguna pada database development:

| Role | Email | Dashboard |
|---|---|---|
| **Admin Gudang** | `admin@eventlogix.com` | `/admin-gudang/dashboard` |
| **Koordinator Event** | `koordinator@eventlogix.com` | `/koordinator-event/dashboard` |
| **Petugas Lapangan** | `petugas@eventlogix.com` | `/petugas-lapangan/dashboard` |
| **Manajer / Pimpinan** | `manajer@eventlogix.com` | `/manajer/dashboard` |

*Catatan Keamanan:* Password tidak dicantumkan dalam dokumentasi publik maupun source code frontend. Gunakan kredensial development yang diatur saat seeding lokal atau atur password baru secara aman melalui `php artisan tinker`.

## 3. Data Demonstrasi yang Tersedia

Database development (`eventlogix`) telah diisi data relasional yang konsisten:
- **5 Kategori Barang**: Audio Equipment, Lighting System, Stage & Rigging, Visual & LED Display, Power & Cabling.
- **8 Item Inventaris**: Dilengkapi stok awal, stok tersedia, stok dipinjam, stok rusak, ambang minimum stok, dan histori pergerakan stok.
- **4 Event dengan Status Berbeda**:
  - `EVT-2026-001` — Annual Tech Summit 2026 (*In Preparation*)
  - `EVT-2026-002` — Corporate Gala Dinner (*Planned*)
  - `EVT-2026-003` — Indie Music Festival (*Ongoing*)
  - `EVT-2026-004` — Jakarta Digital Forum 2026 (*Completed*)
- **3 Permintaan Logistik**: `REQ-2026-0001` (*Submitted* — siap diverifikasi), `REQ-2026-0002` (*Ready for Distribution*), `REQ-2026-0003` (*Completed*).
- **2 Peminjaman & 1 Pengembalian (`RET-2026-0001`)**: Mencakup pengembalian kondisi *Baik* dan *Rusak Ringan*.
- **2 Distribusi**: `DST-2026-0001` (*Ready* — siap pickup oleh petugas lapangan) dan `DST-2026-0002` (*Returned*).
- **Notifikasi & Log Aktivitas**: Tersedia untuk setiap role.

## 4. Skenario Demo End-to-End (Dari Awal Sampai Akhir)

1. **Public Landing Page (`/`)**: Tunjukkan desain Dark Luxury EVENTLOGIX, hero section, trust bar, features grid, operational showcase (mengambil angka aktual dari database), dan responsive menu.
2. **Koordinator Event (`koordinator@eventlogix.com`)**:
   - Login dan tinjau dashboard Koordinator (`/koordinator-event/dashboard`).
   - Buka **Data Event** -> buat event baru atau lihat `EVT-2026-002`.
   - Buka **Permintaan Logistik** -> buat pengajuan multi-item baru dengan pengecekan stok tersedia secara langsung, lalu klik **Ajukan Permintaan**.
3. **Admin Gudang (`admin@eventlogix.com`)**:
   - Login dan tinjau **Warehouse Overview** (`/admin-gudang/dashboard`), grafik kondisi alat, low stock alerts, dan recent requests.
   - Buka **Permintaan Logistik** -> buka permintaan `REQ-2026-0001` (atau permintaan baru) -> klik **Setujui & Alokasikan Stok** (otomatis membuat Peminjaman `BRW-*` dan mengurangi `available_stock`).
   - Buka **Buat Distribusi** -> pilih permintaan yang disetujui, tugaskan ke **Andi Pratama** (`Petugas Lapangan`), ubah status menjadi **Ready**.
4. **Petugas Lapangan (`petugas@eventlogix.com`)**:
   - Login dan tinjau **Field Operations** (`/petugas-lapangan/dashboard`).
   - Buka tugas `DST-2026-0001` -> klik **Preview / Print Surat Jalan** (layout A4) atau **Download PDF**.
   - Perbarui status pengiriman bertahap: `Picked Up` -> `In Transit` -> `Delivered` -> `Received` (isi nama penerima & upload foto opsional).
5. **Pengembalian & Kondisi Barang (`admin@eventlogix.com`)**:
   - Buka **Peminjaman & Return** -> pilih peminjaman aktif -> catat pengembalian sebagian atau penuh, tandai sebagian unit sebagai *Baik* (kembali ke `available_stock`) dan sebagian sebagai *Rusak Ringan/Berat* (masuk ke `damaged_stock` dan `condition_logs`).
6. **Manajer / Pimpinan (`manajer@eventlogix.com`)**:
   - Login dan tinjau **Executive Overview** (`/manajer/dashboard`) dengan filter periode (`This Month`, `Last Quarter`, `YTD`), grafik tren bulanan, dan tingkat utilisasi aset.
   - Buka **Laporan & Export** (`/reports`) -> uji filter, cetak, **Export PDF**, dan **Export Excel (.xlsx)**.
   - Buka **Activity Logs** (`/activity-logs`) untuk audit trail seluruh operasi.

## 5. Batasan Sistem yang Masih Ada

- Gambar hero dan showcase pada landing page menggunakan URL Unsplash eksternal sehingga membutuhkan koneksi internet saat diakses di browser.
- Pengiriman email reset password pada environment lokal menggunakan `MAIL_MAILER=log` (tersimpan di `storage/logs/laravel.log`), belum terhubung ke SMTP server produksi.
- Aplikasi belum dikonfigurasi untuk deployment server produksi (HTTPS, Nginx/Apache hardening, automated backup, queue worker daemon).
