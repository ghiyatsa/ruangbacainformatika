# 📖 Ruang Baca Informatika

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4.1-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![React](https://img.shields.io/badge/React-19-61DAFB?style=for-the-badge&logo=react)](https://react.dev)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-v3-9553E9?style=for-the-badge&logo=inertia)](https://inertiajs.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=for-the-badge&logo=tailwindcss)](https://tailwindcss.com)
[![Filament](https://img.shields.io/badge/Filament-v5-F59E0B?style=for-the-badge&logo=laravel)](https://filamentphp.com)

**Ruang Baca Informatika** adalah aplikasi sistem informasi perpustakaan dan layanan mandiri (self-service kiosk) yang dirancang khusus untuk Program Studi Teknik Informatika, Universitas Malikussaleh. Sistem ini mempermudah pencarian katalog buku, manajemen karya ilmiah (skripsi, tesis, laporan magang), kunjungan harian, serta alur peminjaman dan pengembalian buku secara mandiri dan aman.

---

## 🌟 Fitur Utama

Aplikasi ini dirancang dengan arsitektur modern untuk mendukung kebutuhan akademis harian:

- **🔍 Katalog Publik & Pencarian Pintar**: Modul pencarian cepat dan komprehensif untuk buku cetak dan karya ilmiah (Skripsi, Tesis, Laporan Magang).
- **🔑 Google Authentication & Single Sign-On**: Registrasi dan login aman menggunakan Google Account terverifikasi.
- **📱 Layanan Mandiri (Self-Service Kiosk)**: aplikasi desktop ([ruangbaca-kiosk](../ruangbaca-kiosk), Rust + egui) untuk perangkat fisik di perpustakaan, terhubung ke API `/api/kiosk/*`.
  - Pencatatan buku kunjungan harian pengunjung.
  - Klaim dan cetak kartu anggota.
  - Peminjaman dan pengembalian mandiri berbasis pemindaian QR Code.
- **💬 Verifikasi WhatsApp OTP**: Integrasi pengiriman kode OTP melalui WhatsApp (Fonnte API) untuk validasi nomor aktif anggota.
- **🛡️ Panel Admin Filament**:
  - Manajemen katalog terintegrasi (buku, penulis, penerbit).
  - Monitoring riwayat peminjaman aktif, keterlambatan, dan denda.
  - Verifikasi dan persetujuan (approval) pendaftaran anggota baru.
  - Pengaturan hak akses (Filament Shield) untuk petugas dan administrator.

---

## 🛠️ Stack Teknologi

Berikut adalah kombinasi teknologi premium yang digunakan dalam proyek ini:

| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 13 | Framework PHP modern untuk backend & routing aman |
| **Bahasa Backend** | PHP 8.4.1+ | Dukungan pengetikan statis, constructor promotion, & efisiensi memori |
| **Frontend Framework** | React 19 + TypeScript | Library UI dinamis dengan pengetikan aman (static typing) |
| **Glue Layer** | Inertia.js v3 | Menghubungkan Laravel & React tanpa kerumitan REST API tradisional |
| **Styling Engine** | Tailwind CSS v4 | Utilitas CSS modern super cepat dengan performa optimal |
| **Admin Dashboard** | Filament v5 | Panel admin berbasis Livewire yang kaya fitur |
| **Database** | MySQL | Penyimpanan data relasional berkinerja tinggi |
| **Testing Suite** | Pest v4 | Framework testing PHP yang ekspresif dan cepat |

---

## 🚦 Aturan Bisnis Utama (Business Rules)

Untuk memastikan kelancaran pengembangan, harap pahami beberapa aturan alur bisnis berikut:

1. **Autentikasi Utama**: Pengguna hanya dapat masuk dan mendaftar menggunakan akun Google. Tidak disediakan login password lokal reguler untuk anggota biasa.
2. **Hak Peminjaman Buku**: Anggota baru yang berhasil login tidak otomatis mendapatkan hak pinjam. Hak pinjam aktif jika memenuhi syarat berikut:
   - Menggunakan email institusi/eligible.
   - Melengkapi profil pada halaman onboarding.
   - Melakukan verifikasi nomor WhatsApp menggunakan OTP.
   - Mendapatkan persetujuan (approval) dari admin/petugas.
   - Memiliki role `member`.
3. **Modus Kiosk**: Layanan Kiosk dirancang untuk perangkat fisik di perpustakaan. Kiosk dilindungi oleh pembatasan Subnet IP (Allowlist) dan API key bersama (`X-Kiosk-Api-Key`) untuk mencegah akses tidak sah. Aplikasi kiosk (Rust) **tidak** menampilkan layar PIN — PIN hanya dipakai sekali untuk aktivasi perangkat, dan API key bersifat permanen sampai dirotasi/dicabut dari server. Layanan ini mencakup buku tamu pengunjung, klaim akun anggota baru, serta peminjaman dan pengembalian mandiri.
4. **Alur Transaksi & QR Code**: Transaksi peminjaman di kiosk menggunakan verifikasi Member Key dinamis berbasis HMAC (kadaluarsa dalam 1 menit) atau identitas NIM/NIP/email/nomor HP anggota. Seluruh QR Code sistem (Member Key, tautan akun, dan tanda terima penyerahan berkas) dilengkapi dengan logo brand di bagian tengah dan Error Correction Level H.

---

## 🚀 Panduan Instalasi & Setup

Ikuti langkah-langkah di bawah ini untuk menyiapkan lingkungan pengembangan lokal Anda:

### 1. Prasyarat Sistem
Pastikan perangkat Anda sudah terinstal:
- **PHP >= 8.4.1**
- **Composer** (untuk dependensi PHP)
- **Node.js >= 24** & **NPM** (untuk dependensi frontend)
- **MySQL** / MariaDB database server

### 2. Setup Awal Otomatis
Ruang Baca Informatika telah menyediakan script setup untuk mengotomatisasi instalasi:
```bash
composer setup
```
*Script di atas akan melakukan:*
- Instalasi dependensi composer (`composer install`)
- Menyalin `.env.example` menjadi `.env` (jika belum ada)
- Membuat kunci aplikasi baru (`php artisan key:generate`)
- Menjalankan migrasi database (`php artisan migrate --force`)
- Membangkitkan route TypeScript Wayfinder (`composer wayfinder`)
- Menginstal dependensi NPM (`npm install`)
- Melakukan kompilasi aset frontend awal (`npm run build`)

### 3. Konfigurasi Environment (`.env`)
Buka file `.env` dan lengkapi konfigurasi berikut untuk mengaktifkan fitur eksternal:
```ini
# Database Connection
DB_DATABASE=ruangbaca_db
DB_USERNAME=root
DB_PASSWORD=your_password

# Proxy/CDN/Load balancer tepercaya (opsional, dipisah koma).
# Kosong = header X-Forwarded-* diabaikan (aman bila diakses langsung).
TRUSTED_PROXIES=

# Google OAuth (Wajib untuk login/register)
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URL=http://localhost:8000/auth/google/callback

# Fonnte WhatsApp API (Untuk OTP verifikasi WhatsApp)
FONNTE_API_URL=https://api.fonnte.com
FONNTE_API_TOKEN=your_fonnte_token
FONNTE_OTP_SEND_INTERVAL_SECONDS=5

# Cloudflare Turnstile CAPTCHA (untuk keamanan form publik)
TURNSTILE_SITE_KEY=your_turnstile_site_key
TURNSTILE_SECRET_KEY=your_turnstile_secret

# Similarity API (microservice ruangbaca-similarity)
SIMILARITY_API_URL=http://localhost:8181
SIMILARITY_API_SECRET=your_similarity_secret
SIMILARITY_API_TIMEOUT=60

# Antrean database: retry_after harus > timeout job terpanjang (300 dtk)
DB_QUEUE_RETRY_AFTER=420

# Super Admin Awal
APP_SUPER_ADMIN_NAME="Administrator Utama"
APP_SUPER_ADMIN_EMAIL="admin-email@gmail.com" # Ganti dengan email Google Anda untuk login awal
```

Variabel yang mudah salah dan efeknya:

| Variabel | Default | Keterangan |
| :--- | :--- | :--- |
| `TRUSTED_PROXIES` | kosong | Daftar IP/CIDR proxy (CDN/LB), dipisah koma, atau `*`. Dibaca dari `config('app.trusted_proxies')`; kosong berarti header `X-Forwarded-*` diabaikan sehingga IP klien tidak bisa dipalsukan. Isi hanya dengan proxy milik Anda. |
| `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY` | kosong | Nama kanonik sesuai dokumentasi Cloudflare. `TURNSTILE_SECRET` lama masih dibaca sebagai fallback, tetapi jangan dipakai untuk instalasi baru. Turnstile hanya aktif bila site key **dan** secret terisi. |
| `FONNTE_OTP_SEND_INTERVAL_SECONDS` | `5` | Jeda kirim OTP WhatsApp; berbeda dari `FONNTE_SEND_INTERVAL_SECONDS` (15) untuk notifikasi biasa. |
| `SIMILARITY_API_TIMEOUT` | `60` | Timeout per request HTTP ke Similarity API (detik), termasuk saat polling bulk job. Nilai sama dipakai di `.env.example` dan `.env.production.example`. |
| `DB_QUEUE_RETRY_AFTER` | `420` | Harus lebih besar dari timeout job terpanjang (`SyncSkripsiChunkToSimilarity`: 300 dtk) agar job tidak dieksekusi ganda oleh worker lain. |

### 4. Database Seeding & Akun Super Admin
Setelah melengkapi `.env`, jalankan perintah berikut untuk mengisi database dengan data pengujian dan mendaftarkan akun Super Admin:
```bash
php artisan db:seed
```
> [!NOTE]
> Jika environment Anda bernilai `local` atau `development`, seeder secara otomatis akan mengisikan katalog buku contoh, skripsi, tesis, dan penulis fiktif untuk membantu pengujian UI.
>
> [!WARNING]
> Di luar environment `local`/`development`, seeder **tidak melakukan apa-apa** (no-op) demi keamanan — perintah tetap sukses tanpa mengisi data.

### 5. Route TypeScript (Wayfinder)
Fungsi route/controller TypeScript (`resources/js/routes`, `resources/js/actions`) di-gitignore dan dibangkitkan dari definisi route Laravel. Setelah clone atau setiap menambah/mengubah route, jalankan:
```bash
composer wayfinder
```
Tanpa langkah ini, `npm run types:check` dan navigasi IDE akan gagal karena modul belum ada. Saat produksi, plugin Vite (`wayfinder()` di `vite.config.ts`) membangkitkan ulang otomatis pada `npm run build`.

---

## 🧰 Alur Kerja Development

- **Satu perintah untuk semua pemeriksaan** (pint, eslint, prettier, tsc, phpstan, pest):
  ```bash
  composer ci:check
  ```
- **Static analysis PHP (PHPStan/Larastan level 5)**:
  ```bash
  composer analyse
  ```
- **Git hooks**: Husky menjalankan lint-staged pada `pre-commit` (Pint untuk `*.php`, ESLint+Prettier untuk TS/TSX) dan commitlint pada `commit-msg`. Pesan commit wajib Conventional Commits dengan scope terdaftar — lihat `commitlint.config.js`.
- **Parallel testing** (lebih cepat di mesin multi-core):
  ```bash
  php artisan test --parallel --compact
  ```

---

## 💻 Menjalankan Aplikasi

Aplikasi ini menggunakan Vite dan Laravel Server secara bersamaan. Untuk menjalankan server development lengkap:

```bash
composer run dev
```
*Perintah di atas akan menjalankan secara paralel backend server (`php artisan serve`), queue worker (`php artisan queue:listen`), dan Vite dev server.*

Jika Anda ingin menjalankannya secara terpisah:
```bash
# Server Backend saja
php artisan serve

# Queue Worker saja
php artisan queue:listen

# Frontend Vite Server saja
npm run dev
```

---

## 🚢 Deployment Produksi

Deploy produksi memakai `scripts/deploy.sh` di server (Linux, PHP-FPM `php8.4-fpm`):

```bash
scripts/deploy.sh                 # deploy origin/main terbaru
scripts/deploy.sh v1.32.1         # deploy tag/commit tertentu
scripts/deploy.sh --rollback      # kembali ke revisi deploy sebelumnya
```

Yang dilakukan skrip: menolak deploy bila ada perubahan lokal pada file terlacak (tanpa `git reset --hard`), mencatat revisi sebelumnya, maintenance mode, checkout revisi (tag/commit), build client + SSR, `migrate --force`, cache ulang config/route/view, `queue:restart`, reload PHP-FPM (wajib karena OPcache `validate_timestamps=Off`), lalu restart server SSR dan memverifikasi port-nya.

Catatan:
- Revisi sebelumnya disimpan di `storage/deploy/previous_revision`.
- `--rollback` hanya mengembalikan kode; migrasi database tidak di-rollback. Restore dump database bila migrasi terakhir bersifat merusak.
- `PHP_FPM_SERVICE` dapat diubah bila nama service berbeda; `DEPLOY_MAINTENANCE=0` melewati maintenance mode.
- Selalu `mysqldump` sebelum deploy yang membawa migrasi.

---

## 📚 Dokumentasi

- [README.md](README.md) - panduan instalasi, aturan bisnis, dan operasional.
- [AGENTS.md](AGENTS.md) - catatan singkat untuk agent/developer.
- [docs/kiosk-api-spec.md](docs/kiosk-api-spec.md) - kontrak API kiosk (**v1.0, sudah diimplementasikan**).
- [docs/kiosk-api-status.md](docs/kiosk-api-status.md) - status implementasi dan catatan operasional API kiosk.
- [ruangbaca-kiosk](../ruangbaca-kiosk) - aplikasi kiosk desktop (Rust + egui).
- [ruangbaca-similarity](../ruangbaca-similarity) - microservice deteksi kemiripan (FastAPI + ChromaDB).

---

## 🔗 Integrasi Similarity API

Deteksi kemiripan judul karya ilmiah (skripsi & laporan magang) dikerjakan oleh microservice terpisah: **[ruangbaca-similarity](../ruangbaca-similarity)** (FastAPI + ChromaDB, di-deploy sebagai Hugging Face Space). Aplikasi ini tetap menjadi *source of truth*; service tersebut hanya menyimpan vector embedding.

- Konfigurasi koneksi ada di panel admin (section **Integration**) atau via `.env`: `SIMILARITY_API_URL`, `SIMILARITY_API_SECRET`, `SIMILARITY_API_TIMEOUT`.
- Sinkronisasi berjalan otomatis: create/update/delete data karya ilmiah akan meng-upsert/menghapus vector melalui job antrean. Status per dokumen dapat dipantau lewat widget **Similarity Sync** di dashboard admin.
- Reindex penuh manual dari admin atau CLI:
  ```bash
  php artisan skripsi:sync --chunk=50 --reset
  ```

---

## 🧭 Operasional Harian

Perintah yang umum dibutuhkan pengelola setelah aplikasi berjalan:

| Perintah | Fungsi |
| :--- | :--- |
| `php artisan skripsi:sync --reset` | Reindex penuh semua karya ilmiah ke Similarity API |
| `php artisan similarity:clear-cache` | Kosongkan cache hasil pengecekan kemiripan (dipanggil otomatis tiap sync) |
| `php artisan kiosk:api-key show\|generate\|revoke` | Kelola API key kiosk (`X-Kiosk-Api-Key`) untuk aplikasi kiosk |
| `php artisan queue:listen` | Memproses antrean (sinkronisasi similarity, notifikasi, dsb.) |
| `php artisan schedule:work` | Menjalankan task terjadwal (lokal); di produksi gunakan cron `schedule:run` |

> [!NOTE]
> Scheduler produksi dipantau lewat [spatie/laravel-schedule-monitor](https://spatie.be/docs/laravel-schedule-monitor) — halaman **Monitor Schedule** tersedia di panel admin.

---

## 🧪 Pengujian & Standar Kode

Harap pastikan semua pengujian lulus dan kode terformat dengan baik sebelum melakukan commit perubahan:

- **Menjalankan PHP Test Suite (Pest)**:
  ```bash
  php artisan test --compact
  ```
- **Type Checking Frontend (TypeScript)**:
  ```bash
  npm run types:check
  ```
- **Linting Frontend**:
  ```bash
  npm run lint:check
  ```
- **Formatting PHP (Laravel Pint)**:
  ```bash
  vendor/bin/pint
  ```

---

*Dibuat dengan ❤️ untuk kemajuan akademis Program Studi Teknik Informatika Universitas Malikussaleh.*
