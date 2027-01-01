# Laporan Kesiapan Pra-Implementasi (Pre-Implementation Safety Check)

**Tanggal Pemeriksaan:** 2027-01-01  
**Dokumen Acuan:** [`docs/academic-portfolio-enhancement-prd.md`](academic-portfolio-enhancement-prd.md), [`docs/07-ADR.md`](07-ADR.md), [`docs/academic-portfolio-enhancement-audit.md`](academic-portfolio-enhancement-audit.md)  
**Status Keseluruhan:** **READY WITH CONDITIONS**

---

## 1. Keputusan ADR yang Telah Disetujui

Pemilik proyek telah menyetujui seluruh rancangan produk dan arsitektur per **2027-01-01**:
- **ADR-011 (`Disetujui`):** Pertahankan `featured` pada 8 tabel existing untuk Beranda (tanpa menambah `featured` pada `editorial_experiences` dan `certifications`); tambahkan `featured_in_brief_cv` pada 11 tabel kegiatan CV Ringkas dengan mekanisme fallback otomatis.
- **ADR-012 (`Disetujui`):** Mode **CV Ringkas** (`?mode=brief`) dan **CV Lengkap** (`?mode=full`, default `'full'`) pada `/{locale}/curriculum-vitae`, cetak/PDF A4 via browser `window.print()`, serta mempertahankan `/cv` dan `Profile::public_cv_path` tanpa perubahan.
- **ADR-013 (`Disetujui`):** Statistik Beranda 8 metrik faktual (termasuk **Sertifikasi & Pelatihan** sebagai metrik ke-8) melalui `AcademicStatsService`, toggle `show_home_statistics` di `site_settings`, dan cache per `profile_id` dengan invalidasi otomatis di `HasPublicationStatus`.

---

## 2. Ringkasan Kondisi Git

| Item | Hasil Pemeriksaan Aktual |
|---|---|
| **Branch Aktif** | `main` |
| **Status Working Tree** | **Tidak bersih (uncommitted changes present)** |
| **Jumlah Perubahan Lokal** | **189 entri** (`156` modified files + `33` untracked files), berasal dari pekerjaan redesign/bilingual/CV/social-media sebelumnya serta 3 dokumen perencanaan/audit baru. |
| **Dampak** | Perubahan fitur baru akan bercampur dengan 189 perubahan lokal yang belum di-commit apabila tidak di-commit atau di-stash/branching terlebih dahulu. |

---

## 3. Kondisi Backup dan Storage

| Komponen | Hasil Pemeriksaan Aktual |
|---|---|
| **`storage/app/public`** | Direktori ada, berisi **6 berkas**. |
| **`storage/app/private`** | Direktori ada, berisi **4 berkas** (CV/SK/dokumen privat). |
| **`database/database.sqlite`** | Berkas ada (timestamp `30-Dec-26`). |
| **Direktori Backup (`storage/backups` / `backups/`)** | **Tidak ditemukan** di workspace. Belum ada cadangan database `mysqldump` maupun arsip `storage/` yang terverifikasi untuk database lokal aktif `db_suhadip`. |

---

## 4. Kondisi Environment & Database

*(Seluruh nilai sensitif seperti password, APP_KEY, token, atau kredensial tidak ditampilkan).*

| Komponen | Nilai Terverifikasi |
|---|---|
| **PHP Version** | `8.6.1` (CLI, OPcache aktif) |
| **Laravel Version** | `13.50.0` |
| **Filament Version** | `v5.12.7` |
| **Composer Version** | `2.9.5` |
| **APP_ENV / APP_DEBUG** | `local` / `ENABLED` |
| **Database Aktif** | `mysql` (`127.0.0.1:3306`, database `db_suhadip`) |
| **Versi Server Database Lokal** | **`10.4.32-MariaDB`** (XAMPP lokal) |
| **Status Migrasi (`migrate:status`)** | **13 migrasi berstatus `[Ran]`** (Batch 1–10), **0 pending migrations**. |
| **Kompatibilitas MySQL 8.0 / 8.4** | Rancangan migration *additive* hanya memakai `TINYINT(1)` (`boolean`), `VARCHAR(20)` (`string`), dan `INDEX` standar. Panjang nama indeks terpanjang adalah 50 karakter (`intellectual_properties_featured_in_brief_cv_index`), aman di bawah batas 64 karakter MySQL 8.0/8.4. |

---

## 5. Hasil Test Baseline

- **Perintah:** `php artisan test` (berjalan terisolasi menggunakan `sqlite` `:memory:` sesuai `phpunit.xml`).
- **Hasil:** **53 passed (582 assertions)** dalam **20.27s** — 0 failures, 0 skipped.

---

## 6. Risiko Teknis yang Ditemukan

1. **Working Tree Git Tidak Bersih (MEDIUM):** Terdapat 156 file termodifikasi dan 33 file untracked di branch `main`. Memulai implementasi tanpa titik checkpoint (commit/branch) akan menyulitkan isolasi diff fitur baru dan rollback bila diperlukan.
2. **Belum Ada Backup Database Lokal `db_suhadip` & Storage (HIGH sebelum migrasi):** Database lokal `db_suhadip` aktif menyimpan data dan `storage/app/private` memiliki 4 file, sementara belum ada dump backup terverifikasi.
3. **Database Lokal Masih MariaDB 10.4.32 (INFO/REMINDER):** Sesuai **ADR-009**, MariaDB 10.4.32 hanya untuk lokal XAMPP sementara; production wajib memakai **MySQL 8.0 / 8.4** (`app:verify-production --strict` akan menolak MariaDB `< 10.6`).
4. **Risiko Regresi `/cv`, Private Storage, & Bilingual (LOW jika sesuai PRD):**
   - `/cv` dan `Profile::public_cv_path` tidak disentuh.
   - `private_*_path` tetap terisolasi di disk `local` (`PrivateFileController`).
   - `?mode=brief|full` otomatis dipertahankan oleh language switcher di `header-controls.blade.php`.

---

## 7. Prasyarat Wajib Sebelum Migration Dijalankan

1. Buat checkpoint Git (commit atau branch terpisah atas perubahan existing setelah direview pemilik) agar diff implementasi fitur baru bersih.
2. Lakukan backup database `db_suhadip` (`mysqldump --single-transaction`) dan salin cadangan `storage/app/public` + `storage/app/private` ke lokasi aman sebelum menjalankan `php artisan migrate`.
3. Untuk environment production nantinya, ikuti penuh checklist pada [`docs/08-DEPLOYMENT-CHECKLIST.md`](08-DEPLOYMENT-CHECKLIST.md).

---

## 8. Rekomendasi Urutan Implementasi & Status Kesiapan per Tahap

| Tahap | Ruang Lingkup | Status Kesiapan | Catatan Prasyarat |
|---|---|---|---|
| **Tahap 1 — Database & Model** | 1 migration *additive* (`site_settings` + `featured_in_brief_cv` pada 11 tabel) dan update Model | **READY WITH CONDITIONS** | Wajib backup `db_suhadip` & checkpoint Git sebelum menjalankan `php artisan migrate`. |
| **Tahap 2 — Service Layer & Cache** | `AcademicStatsService`, invalidasi di `HasPublicationStatus`, update `HomeController` & `CurriculumVitaeService` | **READY** | Desain & scope model sudah terverifikasi. |
| **Tahap 3 — Filament CMS** | `FeaturedSchema`, update 13 Resource (termasuk `FundingGrantResource`), dan `SiteSettingResource` | **READY** | Pola `PublicationStatusSchema` siap ditiru. |
| **Tahap 4 — Public UI, CSS & Bilingual** | `home.blade.php`, `cv.blade.php`, `app.css`, `profile/index.blade.php`, `lang/{id,en}/*` | **READY** | Wajib ikuti `DESIGN.md` dan review `antislop-ui`. |
| **Tahap 5 — Pengujian & Verifikasi Akhir** | Tambah feature test baru & jalankan `php artisan test` penuh | **READY** | Baseline 53 test (582 assertions) terverifikasi lulus. |
