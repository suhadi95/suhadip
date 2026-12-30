# 08 — Security Hardening & Deployment Checklist

Dokumen ini menjadi panduan persiapan **staging** dan **production** pada Phase 5. Deployment ke server production **hanya dilakukan setelah persetujuan eksplisit pemilik proyek**.

---

## 1. Persyaratan Server & Web Root

- PHP 8.3+ (terverifikasi lokal PHP 8.6.1) dengan ekstensi `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip`.
- Web server (Nginx atau Apache) **wajib mengarahkan DocumentRoot / web root ke direktori `public/`**, bukan ke root repository, agar `.env`, `storage/`, `vendor/`, dan `database/` tidak pernah dapat diakses via HTTP.
- HTTPS aktif (TLS valid) dengan redirect HTTP -> HTTPS di level web server/load balancer.

---

## 2. Konfigurasi Production (`.env`)

Pastikan variabel berikut diterapkan pada lingkungan **staging/production** (jangan pernah menyalin `.env` ke Git):

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://<domain-resmi>`
- `APP_KEY` terisi key unik yang di-generate via `php artisan key:generate`
- `LOG_LEVEL=warning` atau `info`
- `SESSION_DRIVER=database` (atau Redis), `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`
- `DB_CONNECTION=mysql` menggunakan **MySQL 8.0 / 8.4** yang didukung Laravel 13 (`ADR-009`). **Jangan menggunakan MariaDB 10.4.32 XAMPP maupun SQLite untuk production.**

---

## 3. Keamanan Aplikasi & Penyimpanan Privat

- **Security Headers (`SecurityHeaders` middleware):** mengirim `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, dan `Strict-Transport-Security` saat koneksi HTTPS.
- **Private Storage (`local` disk -> `storage/app/private`):**
  - Berkas privat (CV lengkap privat, SK jabatan akademik, kontrak hibah, bukti editorial/HKI/sertifikasi/penghargaan, dan media berstatus privat) disimpan di `storage/app/private` dan hanya dapat diunduh melalui rute terotorisasi `admin.private-files.*` (memerlukan login administrator + Policy `view`).
  - Endpoint `/cv` hanya mengakses `public_cv_path` pada disk `public`.
- **Upload Validation:** seluruh input upload memakai batas ukuran (`maxSize`) dan pembatasan MIME type/ekstensi.
- **Sanitasi HTML & URL:** konten `RichEditor` disanitasi oleh `HtmlSanitizer` (`symfony/html-sanitizer`) dan tautan eksternal divalidasi oleh `SafeUrl::httpUrl()` (`http`/`https`).

---

## 4. Langkah Persiapan Staging / Production

1. Instal dependency production tanpa dev packages:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```
2. Pastikan symlink storage publik aktif:
   ```bash
   php artisan storage:link
   ```
3. Backup database sebelum migrasi, lalu jalankan migrasi:
   ```bash
   php artisan migrate --force
   ```
4. Buat akun administrator pertama (bila belum ada):
   ```bash
   php artisan app:create-admin
   ```
5. Cache konfigurasi, rute, dan view:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
6. Jalankan verifikasi kesiapan:
   ```bash
   php artisan app:verify-production --strict
   ```

---

## 5. Backup, Restore & Monitoring

- **Backup Harian (Automated):**
  - Dump database MySQL terenkripsi (`mysqldump --single-transaction`) dengan retensi minimal 14–30 hari di lokasi terpisah dari server aplikasi.
  - Sinkronisasi cadangan folder `storage/app/private` dan `storage/app/public` beserta `.env` (tersimpan di secret manager/vault terpisah, bukan repo publik).
- **Uji Restore Berkala:** lakukan uji restore database + berkas `storage/` ke lingkungan staging minimal setiap kuartal atau sebelum rilis besar untuk memastikan integritas cadangan.
- **Monitoring & Health Check:**
  - Gunakan endpoint kesehatan Laravel `/up` (`HTTP 200`) untuk uptime monitoring.
  - Pantau `storage/logs/laravel.log` untuk error HTTP 5xx, kegagalan login `/admin`, atau lonjakan rate-limit.
- **Rollback:** simpan rilis sebelumnya (atau tag Git), snapshot database pra-migrasi, dan aktifkan `php artisan down` selama proses restore bila terjadi kegagalan migrasi.
