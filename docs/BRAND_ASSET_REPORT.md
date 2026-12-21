# EVENTLOGIX — Brand Asset & Favicon Report

**Tanggal:** 19 Desember 2026  

---

## 1. Sumber & Identitas Logo
- **Referensi Desain Asli (`desain/*.html`)**: Mengadopsi identitas brand dari ke-6 desain HTML asli EVENTLOGIX — simbol kubus logistik 3D isometrik putih di dalam kotak membulat gradien Crimson (`#E11D48` ke `#BE123C`), dipadukan dengan wordmark uppercase `EVENTLOGIX`.
- **Komponen Bersama**:
  - `resources/views/components/brand-logo.blade.php` (`variant`: `light`, `dark`, `icon`; `size`: `sm`, `md`, `lg`)
  - `resources/views/components/favicon-head.blade.php`

---

## 2. File Logo, Favicon & PWA yang Dibuat
| File | Ukuran / Format | Kegunaan |
|---|---|---|
| `public/images/brand/logo-horizontal-light.svg` | SVG (`240×48`) | Logo horizontal (simbol + wordmark putih) untuk background gelap |
| `public/images/brand/logo-horizontal-dark.svg` | SVG (`240×48`) | Logo horizontal (simbol + wordmark `#0A0A0A`) untuk background terang / cetak |
| `public/images/brand/logo-icon.svg` | SVG (`64×64`) | Simbol icon-only (dipakai juga pada header PDF via `php-svg-lib`) |
| `public/favicon.svg` | SVG (`64×64`) | Favicon vektor modern untuk browser tab |
| `public/favicon.ico` | Multi-size ICO (`16×16`, `32×32`, `48×48`) | Favicon standar & kompatibilitas browser |
| `public/apple-touch-icon.png` | PNG (`180×180`) | Ikon home screen iOS / Safari |
| `public/web-app-manifest-192x192.png` | PNG (`192×192`) | Ikon PWA Android / Chrome |
| `public/web-app-manifest-512x512.png` | PNG (`512×512`) | Ikon PWA resolusi tinggi / splash |
| `public/site.webmanifest` | Web App Manifest | Metadata PWA (`theme_color: #0A0A0A`, `background_color: #0A0A0A`) |

---

## 3. Daftar Implementasi Halaman
- **Public Website**: `resources/views/landing/index.blade.php` (Sticky Header & Footer menggunakan `variant="light"`).
- **Authentication**: `resources/views/auth/login.blade.php` (`light` di panel kiri gelap, `dark` di header mobile putih), `forgot-password.blade.php`, `reset-password.blade.php`.
- **Dashboard & Sidebar (4 Role)**: `resources/views/layouts/app.blade.php` (Sidebar Admin Gudang, Koordinator Event, Petugas Lapangan, Manajer, serta Mobile Drawer).
- **Dokumen & PDF**: `resources/views/distributions/surat-jalan.blade.php` (`variant="dark"` + `<x-favicon-head />`), `surat-jalan-pdf.blade.php`, dan `reports/pdf.blade.php` (`logo-icon.svg` base64).
- **HTML `<head>` Favicon**: Terpasang melalui `<x-favicon-head />` di `layouts/guest.blade.php`, `layouts/app.blade.php`, dan `distributions/surat-jalan.blade.php` tanpa konflik referensi lama.

---

## 4. Hasil Verifikasi Browser & Teknis
- **HTTP 200 Asset Check (Chrome Request)**: Seluruh 9 asset (`/favicon.ico`, `/favicon.svg`, `/apple-touch-icon.png`, `/web-app-manifest-192x192.png`, `/web-app-manifest-512x512.png`, `/site.webmanifest`, `/images/brand/logo-icon.svg`, `/images/brand/logo-horizontal-light.svg`, `/images/brand/logo-horizontal-dark.svg`) mengembalikan **HTTP 200**.
- **DOM & Favicon Check (Fresh Chrome Context)**: `{"ico":true,"svg":true,"apple":true,"manifest":true,"theme":"#0A0A0A","logoLoaded":true}`.
- **`npm run build`**: Passed (`938ms`).
- **`php artisan test`**: **21 passed, 0 failed** (109 assertions).
- **`node tests/Browser/qa-browser.mjs`**: **1,064 passed, 0 failed** (`issues: []`) across 35 pages & 12 viewports.
