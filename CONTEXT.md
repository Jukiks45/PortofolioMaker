# CONTEXT — Portfolio Maker

Dokumen ini adalah "peta" aplikasi: tujuan produk, arsitektur, alur, skema data, route,
aturan keamanan, cara menjalankan, dan utang teknis yang diketahui. Gunakan sebagai
onboarding untuk kontributor baru atau sebagai konteks saat meminta bantuan AI.

> Terakhir disusun: 7 Desember 2026 · Status: perubahan hardening keamanan belum di-commit.

---

## 1. Ringkasan Produk

**Portfolio Maker** adalah aplikasi web untuk membuat portofolio/CV profesional secara
otomatis. Target pengguna: mahasiswa, fresh graduate, pencari magang, dan profesional
awal karier yang tidak ingin repot desain atau coding.

**Model bisnis: Freemium + Pay-per-use**

| Fitur | Gratis | Premium |
|---|:---:|:---:|
| Isi form & buat portofolio | ✅ | ✅ |
| Pilih template | ✅ | ✅ |
| Live preview internal | ✅ | ✅ |
| Link publik `/portfolio/{slug}` | ❌ | ✅ |
| Download PDF | ❌ | ✅ |
| Download file HTML | ❌ | ✅ |

Harga saat ini **Rp 7.500 per portofolio** (di-hardcode di `getSnapToken()`), bayar sekali
per portofolio lewat Midtrans Snap. Status disimpan di kolom `portfolios.is_paid`.

Filosofi akses:
- **Guest mode** — bisa membuat portofolio tanpa akun; kepemilikan diikat ke sesi browser.
- **User** — portofolio tersimpan di akun, bisa dikelola dari dashboard.
- **Admin** — bisa melihat/mengelola semua user, portofolio, dan template.

---

## 2. Stack & Versi

| Lapisan | Teknologi |
|---|---|
| Framework | Laravel 12.74 (`laravel/framework`) |
| Bahasa | PHP `^8.2.36` (disarankan **8.4.28+** karena patch keamanan 19 Nov 2026) |
| Database | MySQL/MariaDB (produksi), SQLite in-memory (test) |
| View | Blade + Vanilla CSS/JS; landing page memakai theme Bootstrap lokal |
| Dashboard/guest | Bootstrap 5.3 + Font Awesome via CDN |
| Pembayaran | Midtrans Snap (`midtrans/midtrans-php ^2.6.2`) |
| Asset bundler | Vite 7 + Tailwind 4 (hanya untuk aset dasar; UI utama pakai CSS manual) |
| Test | Pest 3 + PHPUnit, `RefreshDatabase` |
| Deploy | Docker (`php:8.4.28-apache` + build Node 22) atau shared hosting |

---

## 3. Peta Direktori

```
app/
  Console/Commands/SecurityCheck.php   # php artisan security:check
  Http/Controllers/
    AuthController.php                 # login, register, logout, klaim guest portfolio
    DashboardController.php            # dashboard user + admin (users, templates, portfolios)
    HomeController.php                 # landing page
    PortfolioController.php            # inti: CRUD, preview, render, download, Midtrans
    TemplateController.php             # CRUD template HTML (admin) + render engine {{...}}
  Http/Middleware/
    AdminMiddleware.php                # role === 'admin'
    SecurityHeaders.php                # X-Frame-Options, nosniff, referrer, permissions
  Models/{User,Portfolio,Template}.php
  Services/TemplateService.php         # normalisasi data form -> struktur untuk view
config/midtrans.php                    # server_key, client_key, is_production
database/migrations/                   # 12 migrasi (users, portfolios, templates, dll.)
database/seeders/UserSeeder.php        # admin + user demo (demo hanya local/testing)
resources/views/
  pages/            # landing page + section
  layouts/          # app (landing), auth, dashboard
  portfolio/        # flow guest (create, template, preview, download)
  dashboard/         # flow user + admin
  templates/        # template1..3 (website publik, Blade)
docker/             # entrypoint, apache vhost, php.ini
public/             # assets theme, css, js, uploads, storage symlink
storage/app/private/templates/*.html  # template HTML admin (untuk CV/PDF)
```

---

## 4. Alur Pengguna

### 4.1 Guest (tanpa akun)

1. `GET /create-portfolio` → form builder (`PortfolioController@create`).
2. `POST /portfolio` → simpan `Portfolio` dengan `user_id = null`, generate
   `slug = Str::slug(name).'-'.$id`, dan simpan ID ke `session('guest_portfolios')`
   (maksimal 20 ID terakhir).
3. `GET /portfolio-template/{id}` → pilih template website (`template1..3`).
4. `GET /portfolio-preview/{id}?template_id=..&website_template_id=..` → preview.
5. `GET /{id}/edit` dan `PUT /{id}` → edit data (tetap dalam sesi yang sama).
6. Setelah bayar → `GET /portfolio-download/{id}` → pilih PDF/website.

**Penting:** kepemilikan guest hanya berlaku di browser/sesi yang membuatnya. Membuka
link edit di perangkat lain akan menghasilkan 403.

### 4.2 User (login)

1. `POST /register` atau `POST /login` (throttle 5/menit dan 6/menit).
2. Saat login/register, `claimGuestPortfolios()` memindahkan portofolio guest di sesi
   menjadi milik user.
3. `GET /dashboard` → statistik; `GET /portfolio` → daftar portofolio **yang sudah lunas**.
4. `GET /portfolio/create` → form; setelah simpan diarahkan ke pilih template/preview.
5. `GET /portfolio/{id}/preview`, `/edit`, `/template`, `/download`.
6. Profil: `GET/POST /profile`; keamanan akun: `GET /settings`,
   `POST /settings/password`, `POST /settings/delete`.

### 4.3 Admin (`role = admin`)

- `GET /admin` — statistik total user/portfolio/template/“download”.
- `GET /admin/users` — daftar user; `GET/PUT/DELETE /admin/users/{id}`.
- `GET /admin/templates` — CRUD template HTML (upload `.html` + gambar).
- `GET /admin/portfolios` — daftar semua portofolio; `GET/DELETE /admin/portfolios/{id}`.
- Admin melewati gate pembayaran (`is_paid`) pada preview publik, print, dan download.

### 4.4 Pengunjung publik

- `GET /portfolio/{slug}` → website portofolio; **403** jika `is_paid = false`
  (kecuali admin yang login).
- Template website dipilih dari `website_template` (`template1|template2|template3`);
  nilai lain otomatis jatuh ke `template1`.

---

## 5. Skema Data

### `users`
`id, name, job_title, phone, location, website, bio, avatar, email (unique),
email_verified_at, password (hashed), role (default 'user'), remember_token, timestamps`

Relasi: `hasMany(Portfolio)`.

### `portfolios`
`id, user_id (nullable, FK → users, nullOnDelete), title, slug (unique, nullable),
data (JSON), template_id (nullable FK → templates, nullOnDelete),
website_template (string nullable), is_paid (bool, default false), timestamps`

- `data` menyimpan **seluruh isi form** apa adanya (nama, kontak, pendidikan[],
  pengalaman[], skill[], project[], referensi[], sertifikasi[], bahasa[], foto).
- `slug` dibuat sekali saat create: `nama-portfolio-{id}`; rename judul tidak
  mengubah slug.
- `template_id` → template HTML (dipakai CV/PDF), `website_template` → template
  website Blade. Dua hal ini independen.

### `templates`
`id, title, slug (unique), file_path (HTML di storage), image_path, category_name,
status (1 aktif / 0 nonaktif), timestamps`

### Tabel pendukung Laravel
`password_reset_tokens`, `sessions` (driver session = database), `cache`,
`cache_locks`, `jobs`, `job_batches`, `failed_jobs`.

Relasi:
- `User 1—N Portfolio`
- `Template 1—N Portfolio`

---

## 6. Daftar Route (48)

### Publik / guest
| Method | URI | Name | Keterangan |
|---|---|---|---|
| GET | `/` | `home` | Landing page |
| GET | `/create-portfolio` | `guest.portfolio.create` | Form guest |
| POST | `/portfolio` | `portfolio.store` | Simpan (throttle 20/menit) |
| GET | `/portfolio-template/{id}` | `guest.portfolio.template` | Pilih template |
| GET | `/portfolio-preview/{id}` | `guest.portfolio.preview` | Preview |
| GET | `/portfolio-download/{id}` | `guest.portfolio.download` | Halaman download |
| GET | `/{id}/edit` | `guest.portfolio.edit` | Edit guest (numeric) |
| PUT | `/{id}` | `guest.portfolio.update` | Update guest |
| GET | `/portfolio/{slug}` | `portfolio.website` | Website publik (harus lunas) |

### Auth (login/register/logout)
| Method | URI | Name |
|---|---|---|
| GET | `/login`, `/register` | `login`, `register` |
| POST | `/login` (6/menit), `/register` (5/menit) | — |
| POST | `/logout` | `logout` |

### User (middleware `auth`)
| Method | URI | Name |
|---|---|---|
| GET | `/dashboard` | `dashboard` |
| GET/POST | `/profile` | `profile`, `profile.update` |
| GET | `/settings` | `settings` |
| POST | `/settings/password`, `/settings/delete` | `settings.password`, `settings.delete` |
| GET | `/portfolio-templates` | `portfolio.templates` |
| GET | `/portfolio` | `portfolio.index` |
| GET | `/portfolio/create` | `portfolio.create` |
| GET/PUT/DELETE | `/portfolio/{id}/edit`, `/portfolio/{id}` | `portfolio.edit`, `portfolio.update`, `portfolio.destroy` |
| GET | `/portfolio/{id}/template` | `portfolio.template` |
| GET | `/portfolio/{id}/preview` | `portfolio.preview` |
| GET | `/portfolio/{id}/download` | `portfolio.download.page` |
| GET | `/portfolio/{id}/edit-partial` | `portfolio.edit.partial` |

### Render / pembayaran
| Method | URI | Name | Catatan |
|---|---|---|---|
| GET | `/portfolio/{id}/render` | `portfolio.render` | HTML CV dari template DB |
| GET | `/portfolio/{id}/print` | `portfolio.print` | Wajib `is_paid` |
| GET | `/portfolio/{id}/download-html` | `portfolio.download.html` | Lihat utang teknis #1 |
| GET | `/portfolio/{id}/snap-token` | `portfolio.snap-token` | Throttle 10/menit |
| POST | `/portfolio/{id}/verify-payment` | `portfolio.verify-payment` | Cek status ke Midtrans |
| POST | `/midtrans/callback` | `midtrans.callback` | Dikecualikan dari CSRF |

### Admin (middleware `auth` + `admin`)
`GET /admin` (`admin.index`), `GET /admin/templates`, `POST /admin/templates`,
`PUT|DELETE /admin/templates/{id}`, `GET /admin/users`, `GET|PUT|DELETE /admin/users/{id}`,
`GET /admin/portfolios`, `GET|DELETE /admin/portfolios/{id}`.

---

## 7. Dua Sistem Template (penting)

Aplikasi punya **dua jenis template** yang sering tertukar:

1. **Website template (Blade)** — `resources/views/templates/template1..3.blade.php`.
   - Dipakai oleh `PortfolioController@website` (`/portfolio/{slug}`).
   - Data diakses langsung sebagai variabel Blade (`$name`, `$education`, dst.).
   - Dipilih lewat kolom `website_template`; daftar putih di
     `PortfolioController::allowedWebsiteTemplates()`.
   - Template ini juga dipakai untuk halaman "download website".

2. **HTML template (database)** — file `.html` yang di-upload admin ke
   `storage/app/private/templates/`.
   - Dipakai oleh `render()` / `print()` untuk CV/PDF (buka HTML → print to PDF).
   - Placeholder `{{nama_field}}`, loop `{{#education}}...{{/education}}`, dan
     `{{.}}` untuk array of string, diproses `TemplateController::renderTemplate()`.
   - Dipilih lewat kolom `template_id`.

`TemplateService::transform()` menormalkan data form (mis. `education_degree[]`,
`education_institution[]`) menjadi array objek `education[]`, `experience[]`,
`skills[]`, `projects[]`, `reference[]`, dan mengubah path foto menjadi URL.

---

## 8. Alur Pembayaran (Midtrans Snap)

1. User klik "Bayar & Unlock Download" di halaman preview
   (`resources/views/portfolio/partials/preview.blade.php`).
2. `GET /portfolio/{id}/snap-token` → server membuat `order_id = PORTO-{id}-{timestamp}`
   dan `gross_amount = 7500`, lalu `Snap::getSnapToken()`.
3. Frontend memanggil `snap.pay(token)` (sandbox: `app.sandbox.midtrans.com`).
4. `onSuccess` → `POST /portfolio/{id}/verify-payment` dengan `order_id`.
   Server memanggil `Transaction::status($order_id)` dan hanya menandai
   `is_paid = true` jika `transaction_status ∈ {capture, settlement}` dan
   `fraud_status = accept`.
5. Callback server-ke-server `POST /midtrans/callback` juga mengubah `is_paid`:
   - `capture` + `fraud_status=accept` → lunas
   - `settlement` → lunas
   - `expire|cancel|deny` → batal
   - Keaslian diverifikasi `sha512(order_id + status_code + gross_amount + server_key)`
     dengan `hash_equals()`.
6. Halaman download/preview akan menampilkan tombol download setelah reload.

**Catatan:** endpoint lama `POST /portfolio/{id}/mark-paid` sudah dihapus karena bisa
dipanggil siapa saja untuk membuka fitur premium gratis.

---

## 9. Aturan Otorisasi & Keamanan

- `PortfolioController::canAccessPortfolio()`:
  - login → pemilik (`user_id`) **atau** admin;
  - guest → ID harus ada di `session('guest_portfolios')`.
- Semua endpoint sensitif memakai `authorizePortfolio()` (403 jika bukan pemilik).
- Gate `is_paid` diterapkan di `website()`, `print()`, `downloadHtml()`; admin dikecualikan.
- `SecurityHeaders` dipasang global di group `web`.
- CSRF aktif; hanya `midtrans/callback` yang dikecualikan.
- Throttle: login 6/menit, register 5/menit, store 20/menit, snap-token & verify 10/menit.
- Upload: foto `image|mimes:jpeg,png,jpg,gif|max:2048`; template `mimes:html` + gambar.
- `public/uploads/.htaccess` mematikan eksekusi PHP di folder upload.
- `php artisan security:check` memeriksa versi PHP, `APP_DEBUG`, `APP_KEY`, dan
  `composer audit`.
- Seeder admin: `ADMIN_EMAIL`/`ADMIN_PASSWORD` wajib di production (tanpa password
  default).

---

## 10. Menjalankan Secara Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build        # atau: npm run dev
php artisan serve
```

`.env` penting:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
DB_CONNECTION=mysql
DB_DATABASE=portofoliomaker
DB_USERNAME=root
DB_PASSWORD=
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

Akun hasil seeder (local/testing):
- Admin: `admin@gmail.com` / `admin123`
- User demo: `user1@gmail.com` … `user4@gmail.com` / `user123`

> Di production, set `APP_DEBUG=false`, `SESSION_ENCRYPT=true`,
> `SESSION_SECURE_COOKIE=true`, dan isi `ADMIN_EMAIL`/`ADMIN_PASSWORD` sebelum seeding.

---

## 11. Deployment

### Docker
```bash
docker build -t portofolio-maker .
docker run -p 8080:80 --env-file .env portofolio-maker
```
- Base image dipin ke `php:8.4.28-apache`; stage Node 22 untuk `npm run build`.
- `docker/entrypoint.sh` menangani `$PORT` (PaaS), `config:cache`, `route:cache`,
  `view:cache`.
- Dokument root Apache diarahkan ke `public/`.

### Shared hosting / VPS
1. Arahkan document root ke `public/`. Root `.htaccess` hanya jaring pengaman.
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --force`
4. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
5. Pastikan `storage/` dan `bootstrap/cache/` writable; buat `storage:link`.
6. Set callback Midtrans ke `https://domain-anda/midtrans/callback`.
7. Verifikasi: `php -v`, `php artisan security:check`.

Checklist lengkap ada di `SECURITY.md`.

---

## 12. Testing & Quality Gate

```bash
php artisan test          # 7 test, 12 assertion
vendor/bin/pint --test    # gaya kode
composer audit --locked   # harus "No security vulnerability advisories found"
php artisan security:check
```

Test yang ada (`tests/Feature/SecurityTest.php`):
- endpoint `mark-paid` lama sudah tidak ada;
- guest tidak bisa edit portofolio guest lain;
- guest tidak bisa memverifikasi pembayaran milik orang lain;
- callback Midtrans tanpa signature ditolak;
- header keamanan terpasang.

---

## 13. Utang Teknis / Hal yang Perlu Diketahui

1. **`downloadHtml()` rusak** — memanggil `view('templates.website')` yang tidak ada
   (yang tersedia `templates.template1..3`). Route `portfolio.download.html` akan error
   jika dipanggil; UI saat ini memakai `portfolio.render` sehingga bug tidak terlihat.
2. **Dashboard hanya menampilkan portofolio lunas** — `portfolioIndex()` memfilter
   `is_paid = true`, jadi portofolio yang belum dibayar tidak bisa dikelola dari daftar.
3. **Harga hardcoded** Rp 7.500 di `getSnapToken()`; sebaiknya pindah ke config/env.
4. **Halaman download untuk guest** memakai `route('portfolio.destroy')` dan
   `route('portfolio.index')` yang butuh login, sehingga tombol hapus/kembali gagal
   untuk guest.
5. **Dua sistem template** (lihat §7) membingungkan; admin hanya mengelola template HTML,
   sedangkan template website di-hardcode.
6. **`renderTemplate()` tidak meng-escape** hasil `str_replace`, sehingga data user bisa
   menyuntikkan HTML ke CV/PDF. Risiko dibatasi karena butuh kepemilikan portofolio,
   tetapi perlu di-escape untuk produksi.
7. **Statistik dashboard tidak nyata** — "download" = jumlah portofolio lunas,
   "preview" = jumlah portofolio.
8. **Belum ada verifikasi email / reset password** meski tabel `password_reset_tokens`
   sudah ada.
9. **`deleteAccount()` tidak meminta password** (hanya sesi login); `updateProfile()`
   hanya mengubah nama/email, field profil lain belum dipakai.
10. **PHP lokal 8.2.12** masih di bawah minimum, jadi `security:check` gagal di mesin dev;
    Docker belum pernah di-build di mesin ini.
11. **Aset landing page** memakai file statis di `public/assets`, sedangkan dashboard
    memakai CDN; template website memakai Tailwind CDN sehingga ekspor HTML butuh internet.
12. **Slug tidak ikut berubah** saat judul diubah.
13. **Tidak ada pencatatan transaksi** — hanya flag `is_paid`; tidak ada tabel order/log
    pembayaran untuk audit.

---

## 14. Konvensi untuk Kontributor

- Ikuti gaya Laravel 12 + Pint; jangan tambah dependensi tanpa alasan.
- Semua akses portofolio **wajib** lewat `authorizePortfolio()`; jangan pernah
  `findOrFail()` lalu langsung render.
- Jangan menambah endpoint yang mengubah status pembayaran tanpa verifikasi ke Midtrans.
- Validasi input baru di controller (bukan hanya di JavaScript).
- Perubahan skema harus berupa migrasi baru, bukan edit migrasi lama.
- Setelah mengubah route/config/view, bersihkan cache: `php artisan optimize:clear`.
- Jalankan `php artisan test` + `vendor/bin/pint --test` sebelum commit.
