# Portfolio Maker

Portfolio Maker adalah aplikasi berbasis website yang dirancang khusus untuk membantu mahasiswa, *fresh graduate*, pencari magang, dan profesional di awal karier untuk membuat portofolio profesional secara otomatis, cepat, dan tanpa perlu keahlian *coding* maupun desain.

## 🚀 Fitur Utama

- **Pembuat Portofolio Otomatis**: Form interaktif untuk mengisi data diri, pengalaman, pendidikan, dan keahlian.
- **Template Profesional**: Pilihan template modern yang siap pakai dan responsif.
- **Dukungan Guest Mode**: Pengguna dapat mencoba membuat portofolio tanpa harus mendaftar (login) terlebih dahulu.
- **Live Preview**: Lihat pratinjau portofolio secara langsung (Internal Preview).
- **Public URL**: Bagikan portofolio Anda dengan mudah menggunakan tautan unik yang di-*generate* secara otomatis (Misal: `/portfolio/nama-anda-123`). *(Fitur Premium)*
- **Export to PDF & HTML**: Unduh portofolio Anda dalam bentuk PDF atau file HTML untuk di-host secara mandiri. *(Fitur Premium)*
- **Integrasi Pembayaran (Midtrans)**: Sistem pembayaran *pay-per-use* yang aman dan terotomatisasi.
- **Admin Dashboard**: Panel admin lengkap untuk mengelola pengguna, portofolio, dan template.

## 💼 Model Bisnis

Aplikasi ini menggunakan model bisnis **Freemium + Pay-per-use**:
- **Gratis**: Pengguna dapat membuat portofolio dan melihat *preview* secara internal melalui *dashboard*.
- **Berbayar (Unlock)**: Pengguna hanya membayar per portofolio (misal: Rp 10.000) untuk membuka akses publik (link yang bisa dibagikan) serta fitur *export* ke PDF dan HTML.

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12 (PHP 8.2.36+ / 8.3.37+ / 8.4.28+ / 8.5.13+)
- **Frontend**: Blade Templating, Vanilla CSS, JavaScript
- **Database**: MySQL
- **Payment Gateway**: Midtrans
- **Asset Bundler**: Vite

## 📋 Persyaratan Sistem

Pastikan sistem Anda memenuhi persyaratan berikut sebelum melakukan instalasi:
- PHP dengan versi yang sudah dipatch (wajib, lihat [Keamanan PHP](#-keamanan-php-advisory-19-november-2026)):
  - PHP 8.2.36 atau lebih baru, **atau**
  - PHP 8.3.37 atau lebih baru, **atau**
  - PHP 8.4.28 atau lebih baru (disarankan), **atau**
  - PHP 8.5.13 atau lebih baru
- Composer
- Node.js & NPM
- MySQL / MariaDB

## ⚙️ Instalasi & Konfigurasi

1. **Clone repositori**
   ```bash
   git clone <url-repo-anda>
   cd PortofolioMaker
   ```

2. **Install dependensi PHP dan Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Atur konfigurasi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portofoliomaker
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Tambahkan konfigurasi Midtrans Anda (dapatkan dari *dashboard* Midtrans):
   ```env
   MIDTRANS_SERVER_KEY=your_server_key_here
   MIDTRANS_CLIENT_KEY=your_client_key_here
   MIDTRANS_IS_PRODUCTION=false
   ```

4. **Generate App Key & Migrasi Database**
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. **Build Assets**
   ```bash
   npm run build
   # atau untuk mode development:
   # npm run dev
   ```

6. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui `http://localhost:8000`.

## 📂 Struktur Utama Aplikasi

- `app/Http/Controllers/PortfolioController.php`: Logika utama pembuatan, *preview*, *export*, dan integrasi pembayaran.
- `app/Http/Controllers/TemplateController.php`: Pengelolaan *template* portofolio.
- `app/Http/Controllers/DashboardController.php`: Logika *dashboard* untuk pengguna dan admin.
- `resources/views/`: Berisi semua tampilan antar muka aplikasi (Blade templates).

## 🔒 Proteksi dan Akses (Premium)

Beberapa endpoint seperti URL publik (`/portfolio/{slug}`), *download* PDF, dan HTML secara otomatis dilindungi oleh sistem. Jika status portofolio belum `is_paid = true`, sistem akan memblokir akses atau mengarahkan pengguna ke halaman pembayaran, kecuali diakses oleh Admin.

## 🔐 Keamanan

Proyek ini sudah di-hardening mengikuti rilis keamanan PHP 19 November 2026:

- PHP versi yang sudah dipatch wajib (`8.2.36+`, `8.3.37+`, `8.4.28+`, atau `8.5.13+`; disarankan 8.4.28+)
- Dependensi sudah bebas advisory (`composer audit` bersih)
- `APP_DEBUG=false` untuk akses publik
- Docker image dipin ke `php:8.4.28-apache`

Baca **[SECURITY.md](SECURITY.md)** untuk checklist deploy lengkap, dan
verifikasi dengan:

```bash
php artisan security:check
composer check-php
```

## 🔐 Keamanan PHP (Advisory 19 November 2026)

Pada 19 November 2026, tim PHP merilis pembaruan keamanan yang menambal 18 kerentanan, termasuk beberapa RCE kritis. Project ini **mewajibkan** PHP yang sudah dipatch.

| Branch | Versi minimal yang aman |
| --- | --- |
| 8.2 | 8.2.36 |
| 8.3 | 8.3.37 |
| 8.4 | 8.4.28 |
| 8.5 | 8.5.13 |

Kerentanan utama:

- `CVE-2026-129289` — PHP-FPM request smuggling, RCE tanpa autentikasi (CVSS 9.2). Dapat dieksploitasi jika front-end memakai koneksi FastCGI persisten.
- `CVE-2026-126714` — session file corruption ("phpAfterShell"), RCE lewat file sesi yang tertimpa sebagian.
- `CVE-2026-115560` — session serializer mismatch, object injection lewat session upload progress.

### Cek versi PHP

```bash
php scripts/check-php-security.php
# atau
composer check-php
```

`composer install` juga akan menolak berjalan pada PHP yang rentan, karena `composer.json` sudah mensyaratkan versi yang dipatch.

### Cara update

- **XAMPP / Laragon (Windows)**: unduh PHP 8.2.36+ (disarankan 8.4.28+) dari [windows.php.net](https://windows.php.net/download/), ganti isi folder `php`, lalu restart Apache.
- **Linux (Debian/Ubuntu)**: `sudo apt update && sudo apt upgrade php8.4-fpm` (sesuaikan branch), lalu `sudo systemctl restart php8.4-fpm nginx`.
- **Hosting**: hubungi penyedia hosting dan pastikan versi PHP di panel hosting minimal 8.2.36 / 8.3.37 / 8.4.28 / 8.5.13.
- **PHP 8.2** mencapai EOL pada 31 Desember 2026 — segera rencanakan migrasi ke 8.3 atau 8.4.

### Mitigasi sementara (jika belum bisa update)

1. **Matikan reuse koneksi FastCGI** (mitigasi CVE-2026-129289):
   - Nginx: hapus baris `fastcgi_keep_conn on;`
   - Apache: hapus `enablereuse=on` pada `mod_proxy_fcgi`
   ```bash
   sudo grep -rn "fastcgi_keep_conn" /etc/nginx/
   ```
2. **Matikan session upload progress** (mitigasi CVE-2026-126714 & CVE-2026-115560) di `php.ini`, bukan lewat `ini_set()`:
   ```ini
   session.upload_progress.enabled = 0
   ```
3. Pastikan `session.serialize_handler` konsisten di semua aplikasi yang berbagi session store.

> Catatan: aplikasi ini memakai `SESSION_DRIVER=database` (bukan handler file bawaan PHP), sehingga CVE session di atas tidak menyerang file sesi aplikasi ini secara langsung. Tetap update PHP karena CVE-2026-129289 tidak bergantung pada driver session.

## 🗂️ Template CV Bawaan & Deploy

Template CV bawaan (`Modern Sidebar`, `ATS Clean`, `Corporate Blue`) disimpan sebagai file HTML di `database/templates/cv/` (ikut repo), lalu disinkronkan ke storage + tabel `templates` secara otomatis lewat migration `2026_12_22_000000_seed_default_cv_templates`.

- Render memakai `Template::html()`: file di storage diutamakan, dan otomatis fallback ke file repo jika storage kosong/ephemeral.
- Sinkronisasi bersifat idempotent (`firstOrCreate`) — perubahan admin (judul/status/file) tidak tertimpa saat deploy.
- Template juga memproses blok kondisional `{{#if key}}...{{/if}}` sehingga section kosong tidak ikut tampil di PDF.

Perintah deploy (mis. Wasmer):

```bash
php artisan migrate --force
php artisan view:clear
# opsional, jika ingin sinkronisasi ulang tanpa migrate:
php artisan db:seed --class=TemplateSeeder --force
```

`php artisan db:seed` juga memanggil `TemplateSeeder` lewat `DatabaseSeeder`.

> Catatan: template yang di-upload manual lewat panel admin tetap disimpan di `storage/app/templates`. Supaya ikut permanen, gunakan storage persisten (S3/volume) atau masukkan file HTML-nya ke repo.

## 👥 Kontributor

- Dikembangkan oleh CVora development.

---
*Dokumentasi ini diperbarui secara berkala sesuai dengan perkembangan aplikasi.*
