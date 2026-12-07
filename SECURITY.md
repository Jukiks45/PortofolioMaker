# Panduan Keamanan — CVora / PortofolioMaker

Dokumen ini merangkum hardening yang sudah diterapkan di repo ini dan langkah
yang **wajib** dilakukan saat deploy, mengacu pada rilis darurat PHP
19 November 2026.

---

## 1. Ringkasan insiden

Pada 19 November 2026 tim PHP merilis patch keamanan untuk cabang 8.2–8.6.
Beberapa celah yang relevan untuk aplikasi Laravel:

| CVE | Komponen | Dampak |
| --- | --- | --- |
| CVE-2026-129289 | PHP-FPM | Request smuggling lewat body request yang tidak dibaca |
| CVE-2026-126714 | Session | File session yang tertimpa sebagian dapat berujung RCE |
| CVE-2026-115560 | Session | Ketidakcocokan serializer session dapat berujung RCE |
| CVE-2026-129481 | Session | Use-after-free saat shutdown session terinterupsi |
| CVE-2026-129474 | Core / backtrace | Use-after-free pada backtrace magic method → RCE |
| CVE-2026-129182 | Core / backtrace | Use-after-free pada `last_fatal_error_backtrace` |
| CVE-2026-129291 | PHP-FPM | Use-after-free epoll → local privilege escalation |
| CVE-2026-129292 | PHP-FPM status | XSS pada field user/script |

Risiko di Laravel bertambah karena gadget chain dari dependensi umum
(**Guzzle** dan **Monolog**) dapat dirangkai menjadi RCE bila ada celah
deserialisasi/backtrace di runtime PHP. Karena itu patch PHP **dan** update
dependensi harus dilakukan bersamaan.

---

## 2. Versi PHP yang aman

Gunakan minimal salah satu:

| Cabang | Versi minimum |
| --- | --- |
| PHP 8.6 | 8.6.0 |
| PHP 8.5 | 8.5.13 |
| PHP 8.4 | 8.4.28 |
| PHP 8.3 | 8.3.37 |
| PHP 8.2 | 8.2.36 (EOL 31 Desember 2026) |

`composer.json` proyek ini sekarang mensyaratkan `php: ^8.2.36`, sehingga
Composer akan menolak instalasi di versi yang belum ditambal.

> **Penting:** mesin lokal proyek ini masih memakai **PHP 8.2.12** (XAMPP).
> Versi tersebut **di bawah batas aman**. Upgrade ke 8.4.x sebelum menjalankan
> `composer install/update` atau `php artisan` lagi.

---

## 3. Yang sudah diperbaiki di repo

### Runtime & dependensi

- `composer.json` → `php: ^8.2.36`.
- `composer.lock` diperbarui. Hasil `composer audit`:
  **60 advisory pada 12 paket → 0 advisory**.
  Paket utama naik ke Laravel `12.74.0`, Guzzle `7.17.0`, Monolog `3.13.0`,
  Symfony `7.4.25`.
- Script `composer update` tidak lagi gagal karena `boost:update`.

### Deployment

- `Dockerfile` baru memakai base image **`php:8.4.28-apache`** (bukan `latest`,
  bukan versi lama), plus `docker/php.ini` produksi
  (`display_errors=Off`, `expose_php=Off`, OPcache, session hardening).
- `docker/entrypoint.sh` mengikuti variabel `PORT` milik Render/PaaS.
- `.dockerignore` memastikan `.env`, `vendor`, `node_modules`, dan log tidak
  ikut ke dalam image.
- `.env.production.example` berisi template produksi:
  `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_ENCRYPT=true`,
  `SESSION_SECURE_COOKIE=true`, `LOG_LEVEL=warning`.
- `php artisan security:check` (atau `composer security:check`) memeriksa
  versi PHP, `APP_DEBUG`, `APP_KEY`, session, dan menjalankan `composer audit`.
  Command ini mengembalikan exit code 1 bila ada masalah kritis, sehingga bisa
  dipakai di pipeline deploy.

### Aplikasi (celah tanpa autentikasi)

- Endpoint `POST /portfolio/{id}/mark-paid` **dihapus**. Endpoint lama bisa
  dipanggil siapa saja untuk membuka fitur premium tanpa membayar.
  Penggantinya: `POST /portfolio/{id}/verify-payment`, yang memverifikasi
  status transaksi ke API Midtrans dan hanya membuka akses bila statusnya
  `settlement`/`capture`.
- Callback Midtrans sekarang memakai `hash_equals()` dan validasi format
  `order_id`. Route callback juga dikecualikan dari CSRF secara spesifik
  (bukan global), karena request berasal dari server Midtrans.
- IDOR pada `edit`, `update`, `preview`, `download`, `print`, `render`,
  `snap-token`, dan partial preview ditutup. Akses hanya untuk pemilik,
  admin, atau guest yang membuat portfolio di sesi browser yang sama.
- `template_id` dan `website_template` dari query string divalidasi/whitelist,
  sehingga tidak bisa dipakai untuk memilih view sembarangan.
- Login/register diberi rate limit; logout wajib login.
- Header keamanan dasar ditambahkan (`X-Content-Type-Options`,
  `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS saat HTTPS).
- `.htaccess` root memblokir akses langsung ke `.env`, `vendor`, `storage`,
  dan file sensitif lain bila document root salah diarahkan.
- `public/uploads/.htaccess` melarang eksekusi PHP di folder upload.
- Seeder admin tidak lagi memakai password default di production; wajib
  mengisi `ADMIN_EMAIL` dan `ADMIN_PASSWORD`.
- `.env` lokal dirapikan dan `APP_DEBUG` diubah ke `false` karena aplikasi
  pernah diekspos lewat ngrok.

---

## 4. Checklist deploy

### Docker / Render / PaaS

1. Set environment variable produksi (jangan commit):
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...
   APP_URL=https://domain-anda
   SESSION_ENCRYPT=true
   SESSION_SECURE_COOKIE=true
   LOG_LEVEL=warning
   MIDTRANS_IS_PRODUCTION=true
   ```
2. Build image dari `Dockerfile` (sudah pinned ke `php:8.4.28-apache`).
3. Setelah deploy, jalankan:
   ```bash
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan security:check
   php -v
   ```
4. Pastikan `php -v` menampilkan **8.4.28** atau versi aman lain.
5. Daftarkan URL callback Midtrans ke `https://domain-anda/midtrans/callback`.

### Shared hosting (cPanel)

1. Buka **Select PHP Version**.
2. Pilih cabang **8.3** atau **8.4**, lalu pastikan patch minimal
   **8.3.37 / 8.4.28**.
3. Jangan memakai PHP 8.1 atau lebih lama (sudah EOL).
4. Set document root ke folder `public/`, bukan root proyek.
   File `.htaccess` di root hanya jaring pengaman; tetap arahkan ke `public/`.
5. Isi `.env` produksi dan pastikan `APP_DEBUG=false`.
6. Hapus `public/hot` (penanda Vite dev server) dan jalankan `npm run build`.
7. Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` sebelum menjalankan `php artisan db:seed`.

### Lokal (XAMPP)

1. Unduh PHP 8.4.x Thread Safe dari windows.php.net.
2. Ganti isi `C:\xampp\php` (backup dulu `php.ini`).
3. Salin `php.ini-development` menjadi `php.ini`, aktifkan ekstensi yang
   dipakai Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`,
   `zip`, `intl`).
4. Verifikasi:
   ```bash
   php -v
   composer install
   php artisan security:check
   ```

---

## 5. Verifikasi cepat

```bash
php -v                          # harus >= 8.2.36 (disarankan 8.4.28)
composer audit --locked         # harus "No security vulnerability advisories found"
php artisan security:check      # harus LULUS
```

Jika `composer audit` masih menemukan advisory, jalankan:

```bash
composer update --with-all-dependencies
```

---

## 6. Catatan operasional

- **Rotasi kredensial** Midtrans dan `APP_KEY` bila file `.env` pernah
  ter-commit, terkirim, atau dibagikan. File `.env` sudah masuk `.gitignore`,
  tetapi rotasi tetap disarankan untuk kredensial yang pernah terekspos.
- Jangan pernah menyalakan `APP_DEBUG=true` di server publik/tunnel.
- Setelah mengganti `APP_KEY`, semua session lama otomatis tidak valid.
- Pantau `composer audit` minimal setiap kali deploy dan jalankan
  `php artisan security:check` di pipeline.
