# EVENTLOGIX — QA & Security Audit Report

## 1. Halaman yang Sudah Diuji
- **Publik & Autentikasi**: `/`, `/login`, `/forgot-password`, `/reset-password/{token}`
- **Admin Gudang**: `/admin-gudang/dashboard`, `/inventory`, `/inventory/create`, `/inventory/{id}`, `/inventory/{id}/edit`, `/admin-gudang/categories`, `/admin-gudang/users`, `/events`, `/logistics`, `/borrowings`, `/distributions`, `/conditions`, `/reports`, `/activity-logs`, `/notifications`, `/profile`
- **Koordinator Event**: `/koordinator-event/dashboard`, `/inventory`, `/events`, `/events/create`, `/logistics`, `/logistics/create`, `/borrowings`, `/distributions`, `/notifications`, `/profile`
- **Petugas Lapangan**: `/petugas-lapangan/dashboard`, `/distributions`, `/distributions/{id}`, `/distributions/{id}/surat-jalan`, `/distributions/{id}/surat-jalan/pdf`, `/conditions`, `/notifications`, `/profile`
- **Manajer**: `/manajer/dashboard`, `/logistics`, `/reports`, `/activity-logs`, `/notifications`, `/profile`

## 2. Role & Permission yang Diverifikasi
- `admin_gudang`: Akses penuh inventaris, kategori, penyesuaian stok, manajemen user, verifikasi permintaan, pembuatan distribusi, inspeksi pengembalian, laporan, dan audit log.
- `koordinator_event`: Hanya dapat mengelola event & permintaan miliknya sendiri (IDOR diblokir 403), melihat ketersediaan stok, dan memantau distribusi event miliknya. Diblokir dari `/admin-gudang/*`, `/reports/*`, `/activity-logs`.
- `petugas_lapangan`: Hanya dapat melihat & memperbarui distribusi serta peminjaman yang ditugaskan kepadanya (IDOR diblokir 403), mencetak Surat Jalan, dan mencatat inspeksi kondisi.
- `manajer`: Akses executive analytics dashboard, antrian persetujuan, laporan & export PDF/Excel, dan audit log.
- Pengguna dengan `is_active = false` ditolak saat login dan otomatis dikeluarkan oleh middleware `EnsureUserIsActive`.

## 3. CRUD & Workflow Bisnis yang Diuji
- **CRUD**: Kategori (termasuk proteksi hapus jika masih ada item), Inventaris & upload gambar, Event (validasi rentang tanggal), Permintaan Logistik (multi-item), User (create/edit/toggle active), Kondisi Barang, Notifikasi, Profil & Password.
- **Workflow A (Pengajuan Logistik)**: Draft -> Submitted -> Stock Check -> Approved/Rejected -> Preparation -> Ready for Distribution -> Completed. Transaksi database dengan `lockForUpdate()`, menolak approval ganda dan menolak stok kurang.
- **Workflow B & D (Peminjaman & Pengembalian)**: Alokasi otomatis saat approval, pengembalian sebagian (`partial_returned`) & penuh (`returned`), barang rusak masuk ke `damaged_stock` + `condition_logs` dan tidak pernah kembali ke `available_stock`.
- **Workflow C (Distribusi & Surat Jalan)**: Guard pencegahan distribusi ganda per request, transisi status berurutan (`preparing -> ready -> picked_up -> in_transit -> delivered -> received -> returned`), imutabilitas distribusi selesai, cetak A4 & download PDF Surat Jalan.
- **Laporan & Export**: Seluruh 8 jenis laporan teruji dengan filter server-side (`start_date`, `end_date`, `event_id`, `item_id`, `category_id`, `user_id`, `status`), export PDF (DomPDF), dan export Excel `.xlsx` (OpenSpout).

## 4. Temuan Bug & Perbaikan yang Dilakukan
1. **Duplicate Distribution Guard (`DistributionService` & `DistributionController`)**:
   - *Temuan*: Sistem belum memblokir pembuatan distribusi kedua untuk `logistic_request_id` yang sama.
   - *Perbaikan*: Menambahkan validasi `$lockedRequest->distributions()->exists()` di dalam transaksi `DistributionService::createFromRequest()` serta memfilter `whereDoesntHave('distributions')` pada dropdown `DistributionController::create()`.
2. **IDOR Scope Peminjaman untuk Petugas Lapangan (`BorrowingController`)**:
   - *Temuan*: `BorrowingController::index()`, `show()`, dan `processReturn()` belum membatasi akses `petugas_lapangan` hanya pada peminjaman yang terkait dengan distribusi yang ditugaskan kepadanya.
   - *Perbaikan*: Menambahkan filter query & guard `403` pada `BorrowingController`.
3. **Filter Laporan Lengkap di UI (`resources/views/reports/index.blade.php`)**:
   - *Temuan*: Backend `ReportController` mendukung filter `category_id`, `user_id`, dan `status`, namun UI baru menampilkan 4 filter.
   - *Perbaikan*: Menambahkan dropdown Kategori, User/Petugas, dan input Status/Kondisi pada form filter laporan.
4. **Validasi Event Dibatalkan & Auto-fill Tujuan Distribusi**:
   - *Temuan*: Pengajuan logistik perlu memblokir event berstatus `cancelled`, dan form pembuatan distribusi perlu auto-fill `destination` & `delivery_date`.
   - *Perbaikan*: Menambahkan guard status `cancelled` di `LogisticRequestController::store()` dan Alpine auto-sync di `distributions/create.blade.php`.
5. **Broken Image pada Landing Page (`resources/views/landing/index.blade.php`)**:
   - *Temuan*: Playwright browser QA mendeteksi 1 gambar showcase Unsplash (`photo-1586528116311-ad8ed7c15e53`) mengembalikan HTTP `404`.
   - *Perbaikan*: Mengganti URL tersebut dengan aset gambar gudang yang terverifikasi `200 OK` dan memverifikasi ulang seluruh viewport.
6. **Bug Tersisa**: Tidak ada bug kritis yang tersisa.

## 5. Responsive & Browser QA (Playwright + Google Chrome)
- **Script**: `tests/Browser/qa-browser.mjs`
- **Viewports diuji**: `320px`, `375px`, `430px`, `768px`, `1024px`, `1280px`, `1440px`, `1920px` (publik) serta `1280px` & `375px` (seluruh halaman terautentikasi 4 role).
- **Hasil**: **173 passed, 0 failed** (`issues: []`) — 0 horizontal overflow, 0 broken images, 0 console errors, 0 uncaught page errors, 0 HTTP 4xx/5xx errors.

## 6. Security Audit Summary
- **CSRF**: Aktif pada seluruh form POST/PUT/PATCH/DELETE.
- **XSS**: Blade auto-escaping (`{{ ... }}`) digunakan secara konsisten.
- **SQL Injection**: Query menggunakan Eloquent ORM dan parameterized bindings.
- **IDOR & Authorization**: Middleware `auth`, `active`, `role`, serta Policies (`EventPolicy`, `LogisticRequestPolicy`, `DistributionPolicy`, `ItemPolicy`, `UserPolicy`) terverifikasi di backend.
- **Mass Assignment**: Seluruh model mendefinisikan `$fillable`.
- **File Upload**: Validasi MIME (`jpg,jpeg,png,webp`), ukuran maks, dan verifikasi isi file dengan `getimagesize()`.
- **Rate Limiting & Session**: Login dibatasi 5 percobaan per menit per email+IP, session diregenerasi saat login/logout, password di-hash dengan Bcrypt.

## 7. Perintah Pengujian & Hasil Aktual
- `npm run build` -> **Berhasil** (`public/build/manifest.json`, CSS & JS terkompilasi).
- `php artisan test` -> **21 passed, 0 failed** (109 assertions) pada database MySQL `eventlogix_testing`.
- `node tests/Browser/qa-browser.mjs` -> **173 passed, 0 failed** (Chrome headless via `playwright-core`).
- `php -l` pada seluruh file PHP di `app/`, `routes/`, `database/` -> **0 syntax errors**.
