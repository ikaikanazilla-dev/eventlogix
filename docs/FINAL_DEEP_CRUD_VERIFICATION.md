# EVENTLOGIX — Laporan Verifikasi CRUD Mendalam (Final Deep CRUD Verification)

**Tanggal:** 19 Desember 2026  
**Database Pengujian:** `eventlogix_testing` (MySQL, `RefreshDatabase`)  

---

## 1. Matriks Verifikasi CRUD Aktual

| Modul | Create | Read | Update | Delete / Arsip |
|---|---|---|---|---|
| **Pengguna** | **PASS** (`users.store`) | **PASS** (`users.index`, `users.edit`) | **PASS** (`users.update`) | **PASS** (`toggle-active` + proteksi nonaktifkan diri sendiri) |
| **Kategori Barang** | **PASS** (`categories.store`) | **PASS** (`categories.index`, `categories.edit`) | **PASS** (`categories.update`) | **PASS** (`categories.destroy` berhasil saat kosong, ditolak saat ada barang) |
| **Inventaris & Stok** | **PASS** (`inventory.store` + upload gambar + `stock_movements`) | **PASS** (`inventory.index` + filter, `inventory.show`) | **PASS** (`inventory.update`, `inventory.adjust-stock`) | **PASS** (`inventory.destroy` soft-delete saat `borrowed_stock=0`, ditolak saat dipinjam) |
| **Event** | **PASS** (`events.store` + validasi role koordinator) | **PASS** (`events.index`, `events.show`) | **PASS** (`events.update`) | **PASS** (`events.destroy` ditolak saat ada pengajuan logistik) |
| **Pengajuan Logistik** | **PASS** (`logistics.store` draf & submit) | **PASS** (`logistics.index`, `logistics.show`) | **PASS** (`logistics.update` draf, `submit`, `stock-check`, `approve`, `reject`) | *Audit Trail* (tidak ada route delete; draf diedit atau ditolak via `reject`) |
| **Peminjaman** | **PASS** (otomatis saat `approve` via transaksi `lockForUpdate`) | **PASS** (`borrowings.index`, `borrowings.show`) | **PASS** (status `active` &rarr; `partial_returned` &rarr; `returned`) | *Audit Trail* (riwayat peminjaman dipertahankan) |
| **Pengembalian** | **PASS** (`borrowings.return` penuh & sebagian) | **PASS** (riwayat di `borrowings.show`) | *Imutabel* (riwayat pengembalian tidak diubah ulang) | *Audit Trail* (riwayat pengembalian dipertahankan) |
| **Distribusi & Surat Jalan** | **PASS** (`distributions.store` + guard anti-duplikat) | **PASS** (`index`, `show`, `surat-jalan`, `surat-jalan.pdf`) | **PASS** (`distributions.status` sesuai transisi + imutabilitas selesai) | *Audit Trail* (riwayat status di `distribution_status_histories`) |
| **Kondisi Barang** | **PASS** (`conditions.store` + potong `available_stock` jika rusak) | **PASS** (`conditions.index`) | *Append-only Audit Log* | *Audit Trail* (riwayat kondisi tidak dihapus) |
| **Notifikasi** | **PASS** (`EventLogixNotification` ke database) | **PASS** (`notifications.index`) | **PASS** (`notifications.read` tunggal & `read-all`) | *Sesuai Aturan* (ditandai dibaca, tidak dihapus) |
| **Profil Pengguna** | *Dikelola lewat User CRUD* | **PASS** (`profile.edit`) | **PASS** (`profile.update`, `profile.password` + cek `current_password`) | *Sesuai Aturan* (akun tidak dapat menghapus dirinya sendiri) |

---

## 2. Skenario Kegagalan & Edge Cases yang Diuji (**PASS**)
1. **Stok Negatif & Pengurangan Berlebih**: `InventoryAndStockTest::test_stock_cannot_become_negative` — ditolak dengan pesan error tanpa mengubah stok.
2. **Alokasi Melebihi Stok & Approval Ganda**: `LogisticsBorrowingReturnTest::test_two_requests_cannot_allocate_beyond_available_stock_and_no_double_approval` — request ke-2 gagal dan approval kedua ditolak.
3. **Over-Return & Double-Return**: `DeepCrudAndE2eVerificationTest::test_over_return_double_return_notifications_and_profile_password_guards` — pengembalian melebihi sisa pinjaman maupun pengembalian ulang setelah `Returned` ditolak tanpa perubahan parsial.
4. **Distribusi Ganda**: `FullModulesAuditTest::test_duplicate_distribution_is_prevented_and_field_officer_borrowing_is_scoped` — pembuatan distribusi ke-2 untuk request yang sama ditolak.
5. **Manipulasi Role / Relasi Tidak Valid**:
   - Penunjukan `petugas_lapangan` sebagai `coordinator_id` pada event ditolak (`coordinator_id` error).
   - `quantity_affected > total_stock` pada catatan kondisi ditolak (`quantity_affected` error).
   - Pengajuan logistik pada event berstatus `cancelled` ditolak.
   - Pengubahan draf setelah berstatus `submitted` dan submit ulang ditolak `403`.
   - Password saat ini yang salah pada `profile.password` ditolak (`current_password` error).
6. **Penghapusan Data Berelasi**:
   - Kategori yang memiliki barang ditolak saat dihapus.
   - Barang dengan `borrowed_stock > 0` ditolak saat dihapus.
   - Event yang memiliki pengajuan logistik ditolak saat dihapus.

---

## 3. Alur Bisnis End-to-End 10 Langkah (**PASS**)
`DeepCrudAndE2eVerificationTest::test_complete_end_to_end_10_step_operational_cycle` memverifikasi siklus penuh:
1. Admin Gudang membuat barang `BRG-E2E-1` (stok awal `10`, tersedia `10`).
2. Koordinator Event membuat event `EVT-E2E-1`.
3. Koordinator mengajukan logistik `6` unit (`action=submit`).
4. Admin Gudang menyetujui pengajuan &rarr; `available_stock = 4`, `borrowed_stock = 6`.
5. Admin Gudang membuat distribusi ke Petugas Lapangan dan mengubah status ke `ready`.
6. Petugas Lapangan memproses `picked_up` &rarr; `in_transit` &rarr; `delivered` &rarr; `received` (request otomatis `completed`).
7. Pengembalian tahap 1 (`4` unit `baik`) &rarr; `available_stock = 8`, `borrowed_stock = 2`.
8. Pengembalian tahap 2 (`2` unit `rusak_ringan`) &rarr; `available_stock = 8`, `borrowed_stock = 0`, `damaged_stock = 2`.
9. Invarian stok terverifikasi: `total_stock (10) === available_stock (8) + borrowed_stock (0) + damaged_stock (2)`.
10. Manajer mengakses dasbor eksekutif, laporan inventaris, ekspor PDF kondisi, dan ekspor Excel pergerakan stok (`200 OK`).

---

## 4. Pemeriksaan Keamanan Role & IDOR (**PASS**)
- Koordinator Event tidak dapat melihat/mengubah event koordinator lain (`403`) dan ditolak di route Admin Gudang & Laporan (`403`).
- Petugas Lapangan tidak dapat memperbarui distribusi maupun melihat peminjaman yang tidak ditugaskan kepadanya (`403`).
- Manajer ditolak saat mencoba melakukan mutasi data inventaris, kategori, pengguna, maupun event (`403`).
- Pengguna nonaktif ditolak saat login (`inactive user`).

---

## 5. Area yang Belum Diuji (**NOT TESTED**)
- Uji beban konkurensi paralel nyata (multi-proses/thread simultan terhadap endpoint `approve` secara bersamaan) — saat ini diverifikasi pada level transaksi berurutan dengan `lockForUpdate()`.
- Pengiriman email SMTP nyata untuk fitur lupa/reset kata sandi (menggunakan driver `log`).

---

## 6. Hasil Regression Testing Akhir (Post-Edit)
| Pengujian | Perintah | Status | Hasil Aktual |
|---|---|---|---|
| Automated PHPUnit | `php artisan test` | **PASS** | **28 passed, 0 failed** (**218 assertions**) |
| Vite Production Build | `npm run build` | **PASS** | Berhasil (`722ms`) |
| Playwright Browser & Responsive QA | `node tests/Browser/qa-browser.mjs` | **PASS** | **1,072 passed, 0 failed** (`issues: []`), 35 halaman, 12 viewport (`320px`–`1920px`), 90 screenshot |
