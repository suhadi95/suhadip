# Audit Perubahan Git & Strategi Checkpoint

**Tanggal Audit:** 2027-01-01  
**Branch Aktif:** `main`  
**Status Audit:** Read-only (tidak ada perintah mutasi Git, file aplikasi, atau database yang dijalankan)

---

## 1. Ringkasan Status Git

| Metrik | Jumlah / Status | Keterangan |
|---|---:|---|
| **Branch Aktif** | `main` | Semua perubahan berada langsung di `main`. |
| **Staged Changes** | `0` | Tidak ada perubahan di staging area (`git diff --cached`). |
| **Unstaged Modified (`M`)** | `156` | Seluruhnya modifikasi file existing (`0` deleted, `0` renamed). |
| **Untracked (`git status --short`)** | `34` entri | Terdiri atas file dan direktori baru yang belum di-track Git (sebelum dokumen ini dibuat). |
| **Untracked (Expanded Files)** | `47` berkas | Total berkas individual via `git ls-files --others --exclude-standard`. |
| **Total Berkas Terdampak** | `203` berkas | `156` modified + `47` untracked (menjadi `204` dengan dokumen ini). |

---

## 2. Klasifikasi Perubahan (203 Berkas)

### Kelompok 1 — Fitur Aplikasi yang Sudah Selesai & Dipertahankan (57 berkas)
Mencakup pembaruan desain *Contemporary Academic Editorial*, tab navigasi subhalaman, penguatan `HandleSlugRedirects` & `SitemapController`, `ScholarPublicationSeeder`, serta pembaruan test terkait.
- **Konfigurasi & Desain (3):** `DESIGN.md`, `config/filesystems.php` (ubah URL disk `public` ke `/storage` relatif agar portabel antar-host/port), `routes/web.php`.
- **Controllers, Middleware, Provider, Service (12):** `app/Http/Middleware/HandleSlugRedirects.php`, `app/Models/Concerns/HasPublicationStatus.php`, `app/Providers/AppServiceProvider.php`, `app/Services/PublicSiteContext.php`, dan 9 public controllers (`ArticleController`, `ContactController`, `DigitalProjectController`, `HomeController`, `ProfessionalPortfolioController`, `ProfileController`, `PublicationController`, `SitemapController`, `TridarmaController`).
- **Seeder (1):** `database/seeders/ScholarPublicationSeeder.php`.
- **Frontend Assets & Layouts/Components (9):** `resources/css/app.css`, `resources/js/app.js`, `resources/views/components/layouts/public.blade.php`, `empty-state.blade.php`, `footer.blade.php`, `header.blade.php`, `page-header.blade.php`, `status-badge.blade.php`, `subpage-tabs.blade.php`.
- **Public Views (28):** `articles/{index,show}`, `contact`, `digital-works/{index,show}`, `home`, `professional/{index,awards,certifications,editorial,hki,_tabs}`, `profile/{index,educations,experiences,expertises,positions,_tabs}`, `publications/{index,show}`, `tridarma/{index,teaching,research-index,research-show,service-index,service-show,grants-index,grant-show,_tabs}`.
- **Tests (4):** `tests/Feature/ExampleTest.php`, `PublicPagesTest.php`, `SecurityHardeningTest.php`, `SeoAndRedirectsTest.php`.

### Kelompok 2 — Perubahan Bilingual (125 berkas)
Mencakup infrastruktur terjemahan Bahasa Indonesia (`id`) & English (`en`), `content_translations`, trait `HasTranslations`, helper Filament `TranslatableFields`, dan seluruh Resource/Model/Enum yang disesuaikan.
- **Konfigurasi & Migrasi (2):** `config/localization.php`, `database/migrations/2026_12_31_000002_create_content_translations_table.php`.
- **Enums (15):** `app/Enums/Concerns/HasLocalizedLabel.php`, `app/Enums/TranslationStatus.php`, dan 13 enum domain (`AccessMode`, `CertificationRecordType`, `ContentStatus`, `DeploymentEnvironment`, `DevelopmentStatus`, `DigitalProjectType`, `EditorialRole`, `GrantStatus`, `GrantType`, `IpLegalStatus`, `IpType`, `PortfolioVisibility`, `PublicationType`).
- **Models & Middleware (25):** `app/Http/Middleware/SetPublicLocale.php`, `app/Models/Concerns/HasTranslations.php`, `app/Models/ContentTranslation.php`, serta 22 model (`AcademicPosition`, `Article`, `Award`, `Category`, `Certification`, `CommunityService`, `Course`, `DigitalProject`, `DigitalProjectMedia`, `EditorialExperience`, `Education`, `Experience`, `Expertise`, `FundingGrant`, `IntellectualProperty`, `Profile`, `Publication`, `Research`, `SiteSetting`, `SocialLink`, `Tag`, `TeachingActivity`).
- **Filament CMS (66):** `app/Filament/Pages/Concerns/InteractsWithTranslations.php`, `app/Filament/Support/TranslatableFields.php`, 21 Resource, 42 halaman `Create*`/`Edit*`, serta `DigitalProjectResource/RelationManagers/MediaRelationManager.php`.
- **File Bahasa & Komponen (14):** `lang/en/{common,cv,enums,nav,pages,pagination}.php`, `lang/id/{common,cv,enums,nav,pages,pagination}.php`, `resources/views/components/public/{header-controls,translation-fallback-notice}.blade.php`.
- **Tests (1):** `tests/Feature/BilingualPortfolioTest.php`.
*(Catatan: Beberapa Resource/Controller di Kelompok 1 dan 2 saling bersinggungan karena pembaruan desain dan bilingual dilakukan bersama).*

### Kelompok 3 — Perubahan CV Online & Social Media (15 berkas)
- **CV Online & PDF (6):** `app/Http/Controllers/Public/CvController.php`, `app/Http/Controllers/Public/CurriculumVitaeController.php`, `app/Services/CurriculumVitaeService.php`, `resources/views/public/cv.blade.php`, `resources/views/public/cv-unavailable.blade.php`, `tests/Feature/CurriculumVitaeTest.php`.
- **Social Media Accounts (9):** `app/Enums/SocialMediaPlatform.php`, `app/Models/SocialMediaAccount.php`, `database/migrations/2026_12_31_000001_create_social_media_accounts_table.php`, `app/Filament/Resources/SocialMediaAccountResource.php` (+ `Pages/{Create,Edit,List}SocialMediaAccount.php`), `resources/views/components/public/social-media-icon.blade.php`, `tests/Feature/SocialMediaAccountCmsTest.php`.

### Kelompok 4 — Dokumentasi Proyek (5 berkas + dokumen ini)
- `docs/07-ADR.md` (modified)
- `docs/DESIGN-REDESIGN-PROPOSAL.md` (untracked)
- `docs/academic-portfolio-enhancement-audit.md` (untracked)
- `docs/academic-portfolio-enhancement-prd.md` (untracked)
- `docs/academic-portfolio-pre-implementation-check.md` (untracked)
- `docs/git-checkpoint-audit.md` (dokumen audit ini)

### Kelompok 5 — File Generated, Cache, Log, atau Temporary (0 berkas)
- Tidak ada file generated (`public/build`, `vendor`, `node_modules`, `*.log`, `.phpunit.result.cache`) yang masuk daftar perubahan Git karena sudah ditangani `.gitignore`.

### Kelompok 6 — File Sensitif (0 berkas)
- **Aman:** `.env`, `storage/app/private/*` (`storage/app/private/.gitignore`), `storage/app/public/*` (`storage/app/public/.gitignore`), dan `database/database.sqlite` (`database/.gitignore`) terverifikasi **diabaikan oleh Git** (`git check-ignore -v`).
- Pemindaian pola kredensial (`APP_KEY`, `DB_PASSWORD`, `AWS_SECRET`, `MAIL_PASSWORD`, `PRIVATE KEY`) pada `git diff` menghasilkan **0 temuan**.

### Kelompok 7 — Perubahan yang Belum Jelas & Membutuhkan Konfirmasi (1 berkas)
- **`public/_prototype/index.html`** (untracked, 1.085 baris): Halaman prototipe internal (*"Prototype Internal: Tipografi & Homepage Editorial"* dengan meta `noindex, nofollow`). Karena berada di dalam `public/`, file ini dapat diakses langsung lewat HTTP `/_prototype/index.html` jika ikut di-deploy. Perlu konfirmasi pemilik untuk **dihapus**, **dipindahkan ke luar `public/`** (misalnya ke `docs/`), atau **tidak ikut di-commit**.

---

## 3. Temuan Risiko

1. **Tercampurnya 203 Berkas Existing dengan Fitur Baru (HIGH):** Jika pengembangan Statistik Beranda, CV Ringkas/Lengkap, dan Featured langsung dimulai di atas working tree saat ini, `git diff` fitur baru tidak akan bisa dipisahkan dari pekerjaan redesign/bilingual/CV sebelumnya.
2. **Eksposur File Prototipe di `public/_prototype/index.html` (LOW-MEDIUM):** Berkas internal berada di web root publik `public/`.
3. **Database & Storage Lokal Belum Punya Checkpoint Fisik:** Sebelum migration Tahap 1 dijalankan, backup database `db_suhadip` dan folder `storage/app/{public,private}` tetap wajib dilakukan terpisah dari Git (karena file upload & database memang di-ignore oleh Git).

---

## 4. Rekomendasi Strategi Checkpoint & Branch Pengembangan

1. **Tangani `public/_prototype/index.html` terlebih dahulu** sesuai keputusan pemilik (hapus atau pindahkan keluar `public/`).
2. **Buat Checkpoint Commit pada `main` (setelah verifikasi `php artisan test` lulus 53/53):**
   - Kelompokkan menjadi commit yang rapi (atau 1–2 commit baseline checkpoint terverifikasi) untuk mengamankan seluruh pekerjaan existing (Redesign, Bilingual, CV, Social Media, dan Dokumentasi PRD/ADR).
   - Pastikan `.env` dan `storage/` tetap tidak pernah di-stage.
3. **Buat Branch Fitur Terpisah dari `main`:**
   - Contoh nama branch: `feat/academic-stats-cv-featured` (atau per fase bila diinginkan).
   - Dengan checkpoint di `main` dan pengembangan di branch baru, seluruh perubahan fitur baru (migration, `AcademicStatsService`, `FeaturedSchema`, `cv.blade.php`, `home.blade.php`, dan test baru) akan terlihat bersih 100% melalui `git diff main...feat/academic-stats-cv-featured`.

---

## 5. Daftar Tindakan yang Membutuhkan Persetujuan Pemilik

1. Keputusan atas **`public/_prototype/index.html`** (hapus, pindahkan ke `docs/`, atau kecualikan).
2. Persetujuan untuk melakukan **checkpoint commit** seluruh perubahan existing di `main`.
3. Persetujuan untuk membuat branch pengembangan **`feat/academic-stats-cv-featured`** setelah checkpoint selesai.
4. Konfirmasi pelaksanaan **backup database `db_suhadip` dan `storage/`** sebelum implementasi Tahap 1 (migration).
