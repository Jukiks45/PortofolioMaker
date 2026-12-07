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

- **Backend**: Laravel 12 (PHP ^8.2.36; disarankan 8.4.28+)
- **Frontend**: Blade Templating, Vanilla CSS, JavaScript
- **Database**: MySQL
- **Payment Gateway**: Midtrans
- **Asset Bundler**: Vite

## 📋 Persyaratan Sistem

Pastikan sistem Anda memenuhi persyaratan berikut sebelum melakukan instalasi:
- PHP >= 8.2.36 (disarankan 8.4.28+ karena patch keamanan 19 Nov 2026)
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

- PHP minimum `^8.2.36` (disarankan 8.4.28+)
- Dependensi sudah bebas advisory (`composer audit` bersih)
- `APP_DEBUG=false` untuk akses publik
- Docker image dipin ke `php:8.4.28-apache`

Baca **[SECURITY.md](SECURITY.md)** untuk checklist deploy lengkap, dan
verifikasi dengan:

```bash
php artisan security:check
```

## 👥 Kontributor

- Dikembangkan oleh CVora development.

---
*Dokumentasi ini diperbarui secara berkala sesuai dengan perkembangan aplikasi.*
