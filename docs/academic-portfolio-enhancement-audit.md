# Audit Menyeluruh Aplikasi — Rencana Pengembangan Beranda, CV Ringkas/Lengkap, dan Konten Unggulan (Featured)

**Tanggal Audit:** 2027-01-01  
**Cakupan:** Source code aktual (`app/`, `routes/`, `resources/`, `config/`, `lang/`), skema migrasi database (`database/migrations/`), Filament CMS (`app/Filament/`), dan automated test (`tests/`).  
**Status:** Read-only audit. Tidak ada source code, konfigurasi, maupun database yang diubah.

---

## 1. Ringkasan Kondisi Aplikasi

Aplikasi **Academic Portfolio CMS** dibangun sebagai aplikasi monolitik Laravel (`laravel/framework` `^13.0`, PHP `^8.3`, Filament `5.*`, Livewire `4`, Tailwind CSS `4.x`) yang menyatukan situs publik berbasis Blade dan panel admin Filament di `/admin`.

### Temuan Tingkat Tinggi
1. **Aplikasi berjalan sehat dan teruji:** Seluruh **53 test** (`582` assertions) pada `php artisan test` lulus menggunakan SQLite `:memory:`.
2. **Arsitektur Bilingual sudah mapan:** Seluruh rute publik berada di bawah prefiks `{locale}` (`id` dan `en`) melalui middleware `SetPublicLocale`, dengan fallback otomatis ke Bahasa Indonesia (`HasTranslations::t()`) dan tabel polimorfik `content_translations`.
3. **Kontrol Visibilitas & Privasi sangat ketat:** Entitas utama independen menggunakan trait `HasPublicationStatus` (`status` = `draft|published|archived`, `published_at <= now()`). Dokumen sensitif disimpan di disk `local` (private) dan dilayani hanya lewat `PrivateFileController` (`/admin/private-files/...`) yang dilindungi middleware `auth` + `EnsureUserIsAdmin`.
4. **Kesiapan untuk 3 rencana pengembangan baru:**
   - **Statistik aktivitas akademik di Beranda:** Pondasi query count sudah ada sebagian di `HomeController` (`$tridarmaCounts`) dan `TridarmaController` (`$counts`), serta di admin (`AdminCmsStatsWidget`), namun di Beranda baru 1 angka yang benar-benar dirender di Blade (`courses_count`).
   - **CV Ringkas & CV Lengkap:** CV Online (`/id/curriculum-vitae` & `/en/curriculum-vitae`) dan unduh PDF (`/cv`) sudah berjalan baik dan terpisah dari berkas privat (`private_cv_path`). Namun saat ini **CV Online selalu memuat seluruh record published tanpa opsi mode Ringkas/Lengkap**, dan **PDF statis publik hanya 1 berkas (`public_cv_path`)** tanpa opsi unduh/cetak CV Ringkas vs CV Lengkap.
   - **Pengaturan Konten Unggulan (`featured`):** Kolom `featured` (`boolean`) sudah tersedia di **8 tabel** (`researches`, `community_services`, `funding_grants`, `publications`, `intellectual_properties`, `awards`, `digital_projects`, `articles`), tetapi **belum tersedia di 8 modul kegiatan lain** yang juga masuk Beranda/CV (seperti `educations`, `experiences`, `academic_positions`, `expertises`, `courses`, `teaching_activities`, `editorial_experiences`, `certifications`), serta belum membedakan antara unggulan **Beranda** dan pilihan **CV Ringkas**.

---

## 2. Kondisi Beranda Saat Ini

**Controller:** `app/Http/Controllers/Public/HomeController.php` (`__invoke`)  
**View:** `resources/views/public/home.blade.php`  
**Route:** `/{locale}` (`name('home')`, `/id` dan `/en`; `/` me-redirect 301 ke `/id`).

### 2.1 Struktur & Section yang Tersedia Saat Ini

`resources/views/public/home.blade.php` terdiri atas **6 section visual utama** (dari rancangan editorial 6-band pada `docs/DESIGN-REDESIGN-PROPOSAL.md`):

| No | Section di `home.blade.php` | Data yang Ditampilkan | Sumber Query (`HomeController`) | Mekanisme Filter/Urutan & Limit |
|---|---|---|---|---|
| 1 | **Identitas Akademik (Hero)** | `affiliation`, `department`, `faculty`, `display_name`, `headline`, `short_bio`, `photo_path`, CTA ke Profil, Publikasi, dan `/cv` (jika `hasPublicCv()`). | `PublicSiteContext::primaryProfile()` (`Profile::published()->orderByDesc('is_primary')->orderByDesc('published_at')`) | 1 profil utama (`is_primary`). |
| 2 | **Fokus Keahlian** | Daftar nama keahlian (`name`) dan kategori (`category`). Disembunyikan jika kosong. | `Expertise::published()->where('profile_id', ...)` | `orderBy('sort_order')->limit(8)`. |
| 3 | **Sorotan Tridarma** | Kolom 1: jumlah mata kuliah (`courses_count`). Kolom 2: maks. 2 penelitian + maks. 1 pengabdian. Kolom 3: maks. 2 hibah + badge `grant_status`. Disembunyikan jika `$hasTridarmaItems` false. | `$tridarmaCounts` (`Course`, `Research`, `CommunityService`, `FundingGrant::awarded()`), `$featuredResearches`, `$featuredServices`, `$featuredGrants`. | `Research`: `orderByDesc('featured')->orderByDesc('start_year')->limit(3)` (view `take(2)`).<br>`CommunityService`: `orderByDesc('featured')->orderByDesc('start_year')->limit(2)` (view `take(1)`).<br>`FundingGrant`: `orderByDesc('featured')->orderByDesc('award_year')->limit(3)` (view `take(2)`). |
| 4 | **Publikasi Pilihan** | Tahun, jenis publikasi, badge indeksasi (jika `is_indexing_verified`), judul asli, `translated_title` (jika locale != `id`), daftar penulis (`formattedAuthorList()`), jurnal/penerbit, DOI. Menampilkan `empty-state` jika kosong. | `Publication::published()->with('authors')` | `orderByDesc('featured')->orderByDesc('publication_year')->limit(4)`. |
| 5 | **Karya Digital Unggulan** | Grid 3 kolom: `featured_image_path`, `project_type`, `release_year`, `title`, `summary` (limit 140), badge `deployment_environment` & `access_mode`, tombol detail & `Buka Aplikasi` (jika `canShowOpenAppButton()`). Disembunyikan jika kosong. | `DigitalProject::publiclyListed()` (`published()` + `portfolio_visibility = 'public'`) | `orderByDesc('featured')->orderByDesc('release_year')->limit(3)`. |
| 6 | **Portofolio Profesional & Artikel Terbaru** | Kolom kiri: maks. 2 editorial, maks. 2 HKI, maks. 1 sertifikasi. Kolom kanan: maks. 3 artikel (`published_at`, `category`, `title`). Disembunyikan jika keduanya kosong. | `EditorialExperience::published()`, `IntellectualProperty::published()`, `Certification::published()`, `Award::published()`, `Article::published()->with('category')`. | Editorial: `orderByDesc('is_current')->orderByDesc('start_year')->limit(3)` (view `take(2)`).<br>HKI: `orderByDesc('featured')->orderByDesc('grant_date')->limit(3)` (view `take(2)`).<br>Sertifikasi: `orderByDesc('issue_date')->limit(3)` (view `take(1)`).<br>Artikel: `orderByDesc('featured')->orderByDesc('published_at')->limit(3)`. |

### 2.2 Kondisi Statistik, Featured, dan Bilingual di Beranda

1. **Mekanisme Penghitungan Statistik:**
   - `HomeController` sudah menghitung `$tridarmaCounts`:
     ```php
     $tridarmaCounts = [
         'courses' => Course::published()->count(),
         'researches' => Research::published()->count(),
         'community_services' => CommunityService::published()->count(),
         'awarded_grants' => FundingGrant::published()->awarded()->count(),
     ];
     ```
   - **Temuan Penting:** Dari 4 kunci pada `$tridarmaCounts`, **hanya `courses` yang ditampilkan** di `home.blade.php` (`line 156`). Nilai `researches`, `community_services`, dan `awarded_grants` dikirim ke view tetapi **tidak dirender sama sekali**.
   - Belum ada section **Statistik Aktivitas Akademik** khusus di beranda (misalnya ringkasan angka total Publikasi, Penelitian, Pengabdian, Hibah Didanai, HKI, Karya Digital, Mata Kuliah, Sertifikasi/Penghargaan).
   - **Catatan Inkonsistensi Scope:** `$tridarmaCounts` dan query daftar di `HomeController` (kecuali `$expertises`) **tidak memfilter `where('profile_id', $profile->id)`**, berbeda dengan `CurriculumVitaeService` yang memfilter seluruh query dengan `where('profile_id', $profileId)`. Selain itu, `HomeController` juga mengirim `$awards` (`limit(2)`) dan `$contactLinks` (`limit(4)`), yang keduanya **dicek/dikirim di controller tetapi tidak dirender di `home.blade.php`** (`$awards` hanya dicek pada `$hasProfessionalItems`, tidak diloop di daftar Portofolio Profesional).

2. **Mekanisme Featured di Beranda:**
   - `HomeController` menggunakan `orderByDesc('featured')` sebagai **prioritas pengurutan**, bukan `where('featured', true)`. Artinya, record yang berstatus `featured = true` muncul paling atas, namun jika jumlah item `featured` kurang dari batas `limit()`, sisa slot otomatis diisi oleh record `published` non-featured terbaru.
   - Modul `Expertise`, `EditorialExperience`, dan `Certification` di beranda **belum memiliki kolom `featured`**, sehingga hanya mengandalkan `sort_order`, `is_current`, atau tanggal.

3. **Dukungan Bilingual di Beranda:**
   - Beranda mendukung penuh `/id` dan `/en`: seluruh query di `HomeController` memanggil `->withTranslationsForLocale()`, dan view memanggil `$model->t('field')`, enum `getLabel()` (via `HasLocalizedLabel`), serta `__('pages.home.*')` dari `lang/id/pages.php` dan `lang/en/pages.php`.
   - Catatan kecil di `HomeController`: `$contactLinks = SocialLink::visible()->where('show_in_contact', true)->limit(4)->get();` belum memanggil `withTranslationsForLocale()` (dan memang belum dirender di `home.blade.php`).

---

## 3. Kondisi CV Online dan PDF Saat Ini

### 3.1 Route CV (Indonesia & English)

| Tujuan | URL Pattern | Route Name | Middleware / Controller | Keterangan |
|---|---|---|---|---|
| **CV Online (ID)** | `/id/curriculum-vitae` | `cv.show` | `SetPublicLocale` -> `CurriculumVitaeController` | Merender HTML A4 siap cetak (`resources/views/public/cv.blade.php`). |
| **CV Online (EN)** | `/en/curriculum-vitae` | `cv.show` | `SetPublicLocale` -> `CurriculumVitaeController` | Merender HTML A4 versi English (`app()->getLocale() === 'en'`). |
| **Legacy Redirect** | `/curriculum-vitae` | `legacy.redirect` | Closure di `routes/web.php` | HTTP `301` redirect ke `/id/curriculum-vitae` (mempertahankan query string). |
| **Unduh PDF Publik** | `/cv` | `cv.download` | `CvController` | Melayani download file `Profile::public_cv_path` dari disk `public` dengan `Content-Type: application/pdf`. Mendukung query `?locale=id|en` untuk halaman error `404` (`public.cv-unavailable`). |
| **CV Privat (Admin)** | `/admin/private-files/profiles/{profile}/cv` | `admin.private-files.profile-cv` | `auth`, `EnsureUserIsAdmin` -> `PrivateFileController` | Melayani `Profile::private_cv_path` dari disk `local` (`private/profiles/cv`). Tidak pernah terekspos ke `/cv`. |

### 3.2 Controller & Service Penangan CV

1. **`App\Http\Controllers\Public\CurriculumVitaeController`:**
   - Single-action controller (`__invoke`) yang memanggil `$cvService->build()` dan mengembalikan `view('public.cv', ...)`.
2. **`App\Services\CurriculumVitaeService`:**
   - Mengambil `$profile = $this->siteContext->primaryProfile()` dan `$settings = $this->siteContext->settings()`.
   - Jika `$profile === null`, mengembalikan array koleksi kosong agar halaman `/curriculum-vitae` tetap merender HTTP 200 dengan pesan `empty_profile_title`.
   - Jika `$profile` ada, seluruh query difilter berdasarkan `where('profile_id', $profile->id)` dan scope `published()` (untuk entitas konten) / `visible()` / `active()`.
   - Khusus `FundingGrant`, ditambahkan filter `whereIn('grant_status', [GrantStatus::Awarded->value, GrantStatus::Completed->value])` sehingga proposal yang belum/tidak didanai tidak masuk CV.
3. **`App\Http\Controllers\Public\CvController`:**
   - Memeriksa `$profile?->public_cv_path` pada `Storage::disk('public')`.
   - Jika kosong atau file fisik tidak ada, merender view `public.cv-unavailable` dengan status HTTP `404` (mematuhi ADR-002).

### 3.3 Struktur Section & Seluruh Kategori Kegiatan pada CV Online (`cv.blade.php`)

Seluruh section pada `resources/views/public/cv.blade.php` menggunakan kondisi `@if ($collection->isNotEmpty())` (otomatis disembunyikan bila kosong):

| Urutan | Section di `cv.blade.php` | Sumber Data (`CurriculumVitaeService`) | Pengurutan Saat Ini | Batas / Pagination |
|---|---|---|---|---|
| A | **Identitas Header** | `$profile` (`display_name`, `headline`, `department`, `faculty`, `affiliation`, `public_email`, `office_location`, `orcid_id`, `scopus_id`, `sinta_id`, `google_scholar_url`, `photo_path`) | 1 profil utama (`is_primary`) | Tidak ada |
| B | **Ringkasan & Bidang Keahlian** | `$profile->t('short_bio')` + `$expertises` (`Expertise::published()`) | `sort_order` ASC, `name` ASC | **Semua record tampil** (tanpa limit/pagination) |
| C | **Riwayat Pendidikan** | `$educations` (`Education::published()`) | `sort_order` ASC, `start_year` DESC | **Semua record tampil** |
| D1 | **Jabatan Akademik** | `$academicPositions` (`AcademicPosition::published()`) | `sort_order` ASC, `tmt_date` DESC | **Semua record tampil** |
| D2 | **Riwayat Pengalaman** | `$experiences` (`Experience::published()`) | `sort_order` ASC, `start_date` DESC | **Semua record tampil** |
| D3 | **Pengalaman Editorial & Mitra Bestari** | `$editorialExperiences` (`EditorialExperience::published()`) | `is_current` DESC, `start_year` DESC | **Semua record tampil** |
| E1 | **Pengajaran & Mata Kuliah** | `$teachingActivities` (`TeachingActivity::published()->with('course')`) atau fallback ke `$courses` (`Course::published()`) jika aktivitas pengajaran kosong | `academic_year` DESC, `semester` ASC (fallback: `name` ASC) | **Semua record tampil** |
| E2 | **Penelitian** | `$researches` (`Research::published()`) | `start_year` DESC | **Semua record tampil** |
| E3 | **Pengabdian kepada Masyarakat** | `$communityServices` (`CommunityService::published()`) | `start_year` DESC | **Semua record tampil** |
| F | **Publikasi Ilmiah** | `$publications` (`Publication::published()->with('authors')`) | `publication_year` DESC, `publication_date` DESC | **Semua record tampil** (bernomor `<ol>`) |
| G | **Hibah & Pendanaan** | `$fundingGrants` (`FundingGrant::published()->whereIn('grant_status', ['awarded', 'completed'])`) | `award_year` DESC | **Semua record tampil** |
| H1 | **Hak Kekayaan Intelektual (HKI)** | `$intellectualProperties` (`IntellectualProperty::published()`) | `grant_date` DESC, `application_date` DESC | **Semua record tampil** |
| H2 | **Sertifikasi & Pengembangan Profesional** | `$certifications` (`Certification::published()`) | `issue_date` DESC | **Semua record tampil** |
| H3 | **Penghargaan** | `$awards` (`Award::published()`) | `award_year` DESC | **Semua record tampil** |
| I | **Tautan Akademik & Media Sosial** | `$academicLinks` (`SocialLink::visible()`) + `$socialMediaAccounts` (`SocialMediaAccount::active()`) | `sort_order` ASC, `id` ASC | **Semua record tampil** |

**Catatan Penting Modul yang Tidak Ada di CV Online:**
- `DigitalProject` (Karya Digital) dan `Article` (Artikel) **tidak dimasukkan** dalam `CurriculumVitaeService` maupun `cv.blade.php` saat ini.
- **Pengaturan pemilihan konten CV:** **Belum ada**. Seluruh record `published` milik profil utama otomatis dimuat tanpa filter `featured`, tanpa batas jumlah item, dan tanpa pilihan mode CV Ringkas vs CV Lengkap.
- **Sumber data:** CV Online **menggunakan tabel database dan model Eloquent yang sama persis** dengan halaman portofolio publik (single source of truth), dengan pengecualian bahwa halaman portofolio publik memiliki pagination (`paginate(9|10|12)`) dan pencarian/filter per halaman, sedangkan CV menampilkan seluruh record tanpa pagination.

### 3.4 Fitur Cetak, Simpan PDF, Styling A4, dan Page Break

1. **Tombol Aksi di `cv.blade.php` (`.no-print`):**
   - Tombol **"Cetak / Simpan PDF" (`window.print()`)**: mengandalkan dialog print native browser (Print / Save as PDF) pada tampilan `cv.blade.php`.
   - Tombol **"Unduh Berkas PDF"** (`route('cv.download')`): hanya muncul jika `$siteContext->hasPublicCv()` bernilai `true` (file PDF statis yang diunggah admin di `Profile::public_cv_path`).
   - **Catatan:** Tidak ada library server-side PDF generator (`dompdf`, `snappy`, `browsershot`) di `composer.json`. Fitur "Simpan PDF" dari halaman CV Online sepenuhnya berbasis CSS `@media print`.
2. **Styling A4 & Page Break (`resources/css/app.css` baris 331–469):**
   - Di layar (`.cv-sheet`): `max-width: 210mm`, latar putih `#ffffff` (tetap putih meskipun situs memakai Dark Mode), border `#ded8cc`, `padding: 15mm 16mm` di `lg:`.
   - `@page`: `size: A4 portrait; margin: 14mm 15mm;`.
   - `@media print`:
     - Menyembunyikan `body > header`, `body > footer`, `.no-print`, dan `.cv-screen-only`; menampilkan `.cv-print-only` (misalnya URL lengkap Google Scholar agar terlihat saat dicetak).
     - Mengatur `font-size: 10.5pt; line-height: 1.45; background: #ffffff;`.
     - Page break control:
       - `.cv-header { break-inside: avoid; page-break-inside: avoid; }`
       - `.cv-section-heading { break-after: avoid; page-break-after: avoid; }` (mencegah heading yatim di akhir halaman)
       - `.cv-entry { break-inside: avoid; page-break-inside: avoid; }` (mencegah satu item riwayat/publikasi terpotong di tengah halaman)
     - Menghilangkan dekorasi underline link (`a.cv-link { text-decoration: none !important; color: #1f242b !important; }`).

---

## 4. Inventaris Seluruh Modul Kegiatan

Berikut inventaris lengkap seluruh modul sesuai kondisi aktual di model, database, Filament Resource, dan halaman publik:

| Modul | Tabel DB | Model | Filament Resource | Rute / Halaman Publik | Status Publikasi & Visibilitas | Status Aktif / Tanggal | `featured` Saat Ini | Pengaturan Tampilan / Urutan |
|---|---|---|---|---|---|---|---|---|
| **Profil** | `profiles` | `Profile` | `ProfileResource` | `/profil`, `/`, `/curriculum-vitae`, `/cv` | `status` (`draft\|published\|archived`), `published_at`, `public_cv_path` vs `private_cv_path` | `is_primary` (`boolean`) | Tidak ada | `orderByDesc('is_primary')->orderByDesc('published_at')` |
| **Pendidikan** | `educations` | `Education` | `EducationResource` | `/profil/pendidikan`, `/profil`, CV | `status`, `published_at` | `start_year`, `end_year`, `is_current` | **Tidak ada** | `sort_order`, `start_year` DESC |
| **Pengalaman** | `experiences` | `Experience` | `ExperienceResource` | `/profil/pengalaman`, `/profil`, CV | `status`, `published_at` | `start_date`, `end_date`, `is_current` | **Tidak ada** | `sort_order`, `start_date` DESC |
| **Jabatan Akademik** | `academic_positions` | `AcademicPosition` | `AcademicPositionResource` | `/profil/jabatan-akademik`, `/profil`, CV | `status`, `published_at`, `private_decree_path` (privat) | `tmt_date`, `end_date`, `is_current` | **Tidak ada** | `sort_order`, `tmt_date` DESC |
| **Keahlian** | `expertises` | `Expertise` | `ExpertiseResource` | `/profil/keahlian`, `/profil`, `/`, CV | `status`, `published_at` | Tidak ada tanggal | **Tidak ada** | `sort_order`, `name` ASC |
| **Pengajaran** | `courses`, `teaching_activities` | `Course`, `TeachingActivity` | `CourseResource`, `TeachingActivityResource` | `/tridarma/pengajaran`, `/tridarma`, `/` (count), CV | Keduanya punya `status`, `published_at` | `TeachingActivity`: `academic_year`, `semester` | **Tidak ada** di kedua tabel | `Course`: `name` ASC. `TeachingActivity`: `academic_year` DESC, `course_title`/`semester` |
| **Penelitian** | `researches` (+ `research_members`) | `Research`, `ResearchMember` | `ResearchResource` (+ `MembersRelationManager`) | `/tridarma/penelitian`, `/tridarma/penelitian/{slug}`, `/tridarma`, `/`, CV | Induk: `status`, `published_at`. Anak: ikut induk | `start_year`, `end_year`, `start_date`, `end_date`, `is_ongoing` | **Ada** (`featured` boolean) | Beranda & `/tridarma`: `featured` DESC -> `start_year` DESC |
| **Pengabdian** | `community_services` (+ `service_members`) | `CommunityService`, `ServiceMember` | `CommunityServiceResource` (+ `MembersRelationManager`) | `/tridarma/pengabdian`, `/tridarma/pengabdian/{slug}`, `/tridarma`, `/`, CV | Induk: `status`, `published_at`. Anak: ikut induk | `start_year`, `end_year`, `start_date`, `end_date`, `is_ongoing` | **Ada** (`featured` boolean) | Beranda & `/tridarma`: `featured` DESC -> `start_year` DESC |
| **Hibah** | `funding_grants` | `FundingGrant` | `FundingGrantResource` | `/tridarma/hibah`, `/tridarma/hibah/{slug}`, `/tridarma`, `/`, CV | `status`, `published_at`, `show_amount_publicly`, `private_contract_path` & `private_contract_number` (privat) | `award_year`, `proposal_submitted_at`, `awarded_at`, `start_date`, `end_date`, `grant_status` (`proposal_submitted\|under_review\|awarded\|rejected\|completed`) | **Ada** (`featured` boolean) | Beranda & `/tridarma`: `featured` DESC -> `award_year` DESC. CV: hanya `awarded`/`completed` |
| **Publikasi** | `publications`, `authors`, `publication_authors` | `Publication`, `Author`, `PublicationAuthor` | `PublicationResource` (+ `AuthorsRelationManager`), `AuthorResource` | `/publikasi`, `/publikasi/{slug}`, `/`, CV | `Publication`: `status`, `published_at`, `show_abstract_publicly`, `is_indexing_verified`. `Author` & pivot: ikut induk | `publication_year`, `publication_date` | **Ada** (`featured` boolean) | Beranda: `featured` DESC -> `publication_year` DESC. Index/CV: `publication_year` DESC |
| **Pengalaman Editorial** | `editorial_experiences` | `EditorialExperience` | `EditorialExperienceResource` | `/portofolio-profesional/editor-reviewer`, `/portofolio-profesional`, `/`, CV | `status`, `published_at`, `private_evidence_path` (privat) | `start_year`, `end_year`, `is_current` | **Tidak ada** | `is_current` DESC, `start_year` DESC |
| **HKI** | `intellectual_properties` | `IntellectualProperty` | `IntellectualPropertyResource` | `/portofolio-profesional/hki`, `/portofolio-profesional`, `/`, CV | `status`, `published_at`, `show_certificate_publicly`, `public_certificate_path` vs `private_certificate_path` | `application_date`, `grant_date`, `legal_status` | **Ada** (`featured` boolean) | Beranda & Landing Prof: `featured` DESC -> `grant_date` DESC |
| **Sertifikasi** | `certifications` | `Certification` | `CertificationResource` | `/portofolio-profesional/sertifikasi`, `/portofolio-profesional`, `/`, CV | `status`, `published_at`, `private_certificate_path` (privat) | `issue_date`, `expiry_date`, `does_not_expire` | **Tidak ada** | `issue_date` DESC |
| **Penghargaan** | `awards` | `Award` | `AwardResource` | `/portofolio-profesional/penghargaan`, `/portofolio-profesional`, `/`, CV | `status`, `published_at`, `private_evidence_path` (privat) | `award_year`, `award_date` | **Ada** (`featured` boolean) | Beranda & Landing Prof: `featured` DESC -> `award_year` DESC |
| **Karya Digital** | `digital_projects` (+ `digital_project_members`, `digital_project_media`) | `DigitalProject`, `DigitalProjectMember`, `DigitalProjectMedia` | `DigitalProjectResource` (+ `MembersRelationManager`, `MediaRelationManager`) | `/karya-digital`, `/karya-digital/{slug}`, `/` | `status`, `published_at`, `portfolio_visibility` (`public\|unlisted\|private`), `deployment_environment`, `access_mode`, `is_repository_public` | `start_date`, `end_date`, `release_year`, `development_status` | **Ada** (`featured` boolean) | `featured` DESC -> `release_year` DESC (di Beranda & Index) |
| **Artikel** | `articles` (+ `article_tag`) | `Article` | `ArticleResource` | `/artikel`, `/artikel/{slug}`, `/` | `status`, `published_at` | `published_at` | **Ada** (`featured` boolean) | `featured` DESC -> `published_at` DESC |
| **Kategori & Tag** | `categories`, `tags` | `Category`, `Tag` | `CategoryResource`, `TagResource` | Filter di `/artikel` | Tidak memiliki `status`/`published_at` (tabel referensi) | Tidak ada tanggal | Tidak ada | `Category`: `sort_order`, `name`. `Tag`: `name` |
| **Pengaturan Website** | `site_settings` (+ `social_links`, `social_media_accounts`) | `SiteSetting`, `SocialLink`, `SocialMediaAccount` | `SiteSettingResource`, `SocialLinkResource`, `SocialMediaAccountResource` | Header, Footer, `/kontak`, CV, `robots.txt` | `SiteSetting`: `robots_index_enabled`. `SocialLink`: `is_visible`, `is_verified`, `show_in_footer`, `show_in_contact`. `SocialMediaAccount`: `is_active` | `timestamps()` saja | Tidak ada | `SocialLink` & `SocialMediaAccount`: `sort_order`, `id` |

---

## 5. Hasil Audit Database

### 5.1 Struktur Tabel & Relasi Aktual

Berdasarkan 12 berkas migrasi di `database/migrations/`, total terdapat **26 tabel aplikasi** (di luar tabel bawaan Laravel `users`, `cache`, `jobs`):
- **Profil:** `profiles` -> hasMany `educations`, `experiences`, `academic_positions`, `expertises`, `social_links`, `social_media_accounts`, `media`.
- **Tridarma:** `profiles` -> hasMany `courses` -> hasMany `teaching_activities`; `researches` -> hasMany `research_members`; `community_services` -> hasMany `service_members`; `funding_grants` (opsional `belongsTo` `researches` dan `community_services`).
- **Publikasi:** `publications` <-> `authors` via `publication_authors` (pivot memiliki `author_order`, `author_role`, `is_corresponding`).
- **Profesional:** `editorial_experiences`, `intellectual_properties`, `certifications` (memakai `record_type`), `awards`.
- **Karya Digital:** `digital_projects` -> hasMany `digital_project_members`, `digital_project_media`.
- **Artikel:** `categories` -> hasMany `articles` <-> `tags` via `article_tag`.
- **Sistem & Bilingual:** `site_settings`, `slug_redirects` (polimorfik `redirectable`), `content_translations` (polimorfik `translatable` dengan indeks unik `(translatable_type, translatable_id, locale, field)`).

### 5.2 Field untuk Menghitung Statistik Akademik

Seluruh angka statistik dapat dihitung secara faktual dari tabel aktual menggunakan kondisi publikasi yang sah agar tidak membocorkan data draft/privat/rejected:

| Metrik Statistik Kandidat | Tabel Sumber | Kondisi Query Wajib (Faktual & Aman) |
|---|---|---|
| Total Publikasi Ilmiah | `publications` | `published()` (`status = 'published'`, `published_at <= now()`) |
| Total Penelitian | `researches` | `published()` |
| Total Pengabdian | `community_services` | `published()` |
| Total Hibah Didanai | `funding_grants` | `published()` + `whereIn('grant_status', ['awarded', 'completed'])` (jangan campur dengan `proposal_submitted` / `under_review` / `rejected`) |
| Total Mata Kuliah / Aktivitas Pengajaran | `courses` / `teaching_activities` | `published()` (disarankan `Course::published()->count()` agar konsisten dengan mata kuliah unik, atau tampilkan keduanya secara terpisah) |
| Total HKI | `intellectual_properties` | `published()` (opsional filter tambahan `legal_status` atau agregat seluruh HKI published) |
| Total Karya Digital | `digital_projects` | `publiclyListed()` (`published()` + `portfolio_visibility = 'public'`; jangan hitung `private` atau `unlisted` ke angka publik) |
| Total Pengalaman Editorial/Reviewer | `editorial_experiences` | `published()` |
| Total Sertifikasi & Pelatihan | `certifications` | `published()` |
| Total Penghargaan | `awards` | `published()` |
| Total Artikel | `articles` | `published()` |

*Catatan:* Apabila mendukung multi-profil di masa depan, seluruh query statistik dan daftar beranda sebaiknya diberi filter `->when($profile, fn ($q) => $q->where('profile_id', $profile->id))` agar selaras dengan `CurriculumVitaeService`.

### 5.3 Perbedaan Data Publik, Draft, Private, dan Tidak Aktif

1. **Draft / Scheduled / Archived:**
   - `status = 'draft'`, `status = 'archived'`, atau `status = 'published'` dengan `published_at IS NULL` atau `published_at > now()`.
   - Dikecualikan otomatis oleh `HasPublicationStatus::scopePublished()`.
2. **Private vs Public pada Data yang Published:**
   - `profiles`: `private_cv_path` (disk `local`) vs `public_cv_path` (disk `public`).
   - `digital_projects`: `portfolio_visibility = 'private'` (diblokir di semua rute publik), `'unlisted'` (tidak tampil di daftar/beranda/sitemap, hanya bisa dibuka lewat slug langsung), `'public'` (tampil penuh); serta `is_repository_public = false` menyembunyikan `repository_url`.
   - `funding_grants`: `show_amount_publicly = false` menyembunyikan nominal; `private_contract_number` & `private_contract_path` selalu privat; `grant_status` memisahkan proposal vs didanai.
   - `intellectual_properties`: `show_certificate_publicly = false` menyembunyikan sertifikat; `private_certificate_path` selalu privat.
   - `publications`: `show_abstract_publicly = false` menyembunyikan abstrak.
   - `media`: `visibility = 'private'` memaksa `disk = 'local'`.
   - `academic_positions`, `editorial_experiences`, `certifications`, `awards`: kolom `private_decree_path` / `private_evidence_path` / `private_certificate_path` selalu privat.
3. **Tidak Aktif (pada tabel non-`HasPublicationStatus`):**
   - `social_links`: `is_visible = false` atau `is_verified = false`.
   - `social_media_accounts`: `is_active = false`.

### 5.4 Status Kolom `featured` & Kebutuhan Migration

- **Sudah ada kolom `featured` (`boolean`, default `false`, indexed):**
  `researches`, `community_services`, `funding_grants`, `publications`, `intellectual_properties`, `awards`, `digital_projects`, `articles` (8 tabel).
- **Belum ada kolom `featured`:**
  `educations`, `experiences`, `academic_positions`, `expertises`, `courses`, `teaching_activities`, `editorial_experiences`, `certifications` (8 tabel).
- **Belum ada pemisahan konfigurasi Beranda vs CV Ringkas maupun pengaturan statistik di `site_settings` / `profiles`.**
- **Apakah butuh migration?** **Ya**, apabila:
  1. Admin ingin memilih item unggulan (`featured` atau `is_featured_cv` / `featured_on_home` & `featured_in_brief_cv`) pada modul yang belum punya kolom `featured` (mis. `editorial_experiences`, `certifications`, `experiences`, `academic_positions`, `educations`, `expertises`, `courses`, `teaching_activities`).
  2. Admin ingin memisahkan **unggulan Beranda** dengan **unggulan CV Ringkas** secara eksplisit (misal kolom boolean terpisah atau konfigurasi batas/tampilan pada `site_settings`).
  3. Admin ingin mengatur konfigurasi statistik beranda (misalnya toggle tampilkan statistik, atau metrik mana yang aktif) atau menyimpan dua file CV PDF statis (CV Ringkas PDF & CV Lengkap PDF) di `profiles` / `site_settings`.
- **Dampak terhadap data lama:**
  - Penambahan kolom boolean baru dengan `->default(false)` atau kolom nullable pada `site_settings`/`profiles` bersifat **non-destruktif (additive only)** dan aman bagi data existing (seperti 39+ publikasi dari `ScholarPublicationSeeder` dan data yang sudah diisi admin).
  - Namun **perubahan logika query** yang mengubah `orderByDesc('featured')` menjadi `where('featured', true)` secara keras **berisiko membuat Beranda atau CV Ringkas menjadi kosong** pada data lama karena seluruh data existing hasil seeder/migrasi awal memiliki `featured = false` secara default!

---

## 6. Hasil Audit Filament CMS

### 6.1 Pola & Reusable Components yang Sudah Ada

Aplikasi memiliki **25 Filament Resource** yang dikelompokkan dalam 7 `NavigationGroup` (`Profil & Identitas`, `Tridarma`, `Publikasi`, `Portofolio Profesional`, `Karya Digital`, `Artikel & Media`, `Pengaturan`) plus 2 widget dashboard (`AdminOverviewWidget`, `AdminCmsStatsWidget`).

Reusable pattern yang sudah konsisten digunakan:
1. **`App\Filament\Support\PublicationStatusSchema`:**
   - `formSection()`: Section `Publikasi & Visibilitas` (`status` + `published_at` dengan auto-fill `now()` saat berubah ke `Published`).
   - `statusColumn()`, `publishedAtColumn()`, `statusFilter()`.
   - Dipakai pada **16 Resource** entitas konten utama independen.
2. **`App\Filament\Support\TranslatableFields` + `App\Filament\Pages\Concerns\InteractsWithTranslations`:**
   - `wrapInLanguageTabs()`: membungkus komponen Bahasa Indonesia + collapsible section `English (Terjemahan)`.
   - `tableColumn()` & `tableFilter()` untuk status terjemahan `EN` (`Belum Ada`, `Manual`, `Reviewed`, `Perlu Tinjau`).
   - Dipakai pada **21 Resource** (semua Create/Edit page memakai `InteractsWithTranslations`, kecuali `AuthorResource`, `MediaResource`, `SlugRedirectResource`, `SocialMediaAccountResource`).
3. **Relation Managers:**
   - `ResearchResource\RelationManagers\MembersRelationManager`
   - `CommunityServiceResource\RelationManagers\MembersRelationManager`
   - `PublicationResource\RelationManagers\AuthorsRelationManager`
   - `DigitalProjectResource\RelationManagers\MembersRelationManager`
   - `DigitalProjectResource\RelationManagers\MediaRelationManager`

### 6.2 Konsistensi Pengaturan `featured` Saat Ini

Audit terhadap semua 25 Resource menemukan ketidakkonsistenan minor berikut:
1. **Form Create/Edit:** 8 Resource (`ArticleResource`, `AwardResource`, `CommunityServiceResource`, `DigitalProjectResource`, `FundingGrantResource`, `IntellectualPropertyResource`, `PublicationResource`, `ResearchResource`) sudah memiliki `Toggle::make('featured')`, namun labelnya bervariasi (`Tampilkan sebagai Pilihan` / `Unggulan`) dan belum ada helper bersama.
2. **Table Listing:** 7 dari 8 Resource tersebut memiliki `IconColumn::make('featured')->boolean()`, **kecuali `FundingGrantResource`** yang memiliki `Toggle::make('featured')` di form tetapi lupa menampilkan kolom `featured` di `table()`.
3. **Table Filter & Bulk Action:** **Tidak ada satu pun** dari 8 Resource tersebut yang memiliki filter `featured` (mis. `TernaryFilter`) ataupun bulk action untuk menandai/melepas status unggulan.
4. **Pengaturan Situs (`SiteSettingResource`):** Saat ini hanya menampung `site_name`, `site_tagline`, `meta_description`, `footer_text`, `robots_index_enabled`, `public_contact_email`, dan `public_contact_note`. Belum ada section pengaturan Beranda (statistik) ataupun pengaturan CV Ringkas/Lengkap.

### 6.3 Kelayakan Penambahan Fitur Featured Secara Konsisten

Sangat memungkinkan untuk menstandarkan komponen baru (misalnya `App\Filament\Support\FeaturedSchema` atau memperluas `PublicationStatusSchema`) yang menyediakan toggle, badge/icon column, `TernaryFilter`, dan bila perlu bulk toggle pada seluruh modul yang relevan — persis mengikuti pola `PublicationStatusSchema` dan `TranslatableFields`.

### 6.4 Cara Kerja Pengaturan Featured pada Konten Bilingual

- Secara arsitektur saat ini, **status `featured` (maupun potensi `featured_in_cv` / `show_in_brief_cv`) disimpan pada tabel model induk (bahasa sumber Indonesia), bukan di `content_translations`.**
- Trait `HasTranslations` (lihat `tests/Feature/BilingualPortfolioTest.php:182`) secara eksplisit memastikan bahwa **mengubah field non-translatable seperti `featured` TIDAK menandai terjemahan English sebagai `is_outdated`**.
- Di sisi publik (`/id` maupun `/en`), controller selalu melakukan query pada model induk (termasuk filter/urut `featured`) lalu memuat terjemahan melalui `->withTranslationsForLocale()`. Jika suatu item ditandai `featured`, maka item tersebut otomatis menjadi unggulan **di kedua bahasa (`id` dan `en`)** tanpa perlu sinkronisasi flag terpisah per bahasa, dengan teks terjemahan tetap diambil via `$model->t('field')` (dan otomatis fallback ke Indonesia bila terjemahan EN belum tersedia).

---

## 7. Hasil Audit Bilingual

1. **Mekanisme Routing & Locale:**
   - `config/localization.php`: `default_locale = 'id'`, `supported_locales = ['id', 'en']`.
   - `SetPublicLocale` middleware menetapkan `app()->setLocale($locale)`, `Carbon::setLocale(...)`, dan `URL::defaults(['locale' => $locale])` sehingga semua pemanggilan `route(...)` di Blade mempertahankan bahasa aktif.
   - Rute legacy tanpa prefiks (`/`, `/profil`, `/publikasi`, `/curriculum-vitae`, dll.) di-redirect 301 ke `/id/...` sambil mempertahankan query string.
   - `HandleSlugRedirects` menangani redirect 301 perubahan slug secara bilingual (`/id/...` dan `/en/...`).
2. **Mekanisme Konten Terjemahan:**
   - Model yang memakai `HasTranslations` menyimpan terjemahan English di `content_translations`.
   - `Publication` menerapkan aturan khusus: `title` asli **tidak diterjemahkan** (dipertahankan sebagai rekaman bibliografi resmi), sedangkan `translated_title` dan `abstract` masuk ke `translatableFields()`, dengan `sourceOutdateMap()` (`'title' => 'translated_title'`).
   - `header-controls.blade.php` menyediakan language switcher yang mempertahankan route name, route parameters (`slug`), dan query string saat berpindah antara `id` dan `en`.
   - `layouts/public.blade.php` dan `SitemapController` sudah menghasilkan `<link rel="alternate" hreflang="id|en|x-default">` dan `og:locale` yang sesuai.
3. **File Bahasa (`lang/id/` dan `lang/en/`):**
   - Masing-masing memiliki 6 file simetris: `common.php`, `cv.php`, `enums.php`, `nav.php`, `pages.php`, `pagination.php`.
   - Label untuk statistik baru (mis. Publikasi, Penelitian, Pengabdian, Hibah, HKI, Karya Digital), label switcher **CV Ringkas / CV Lengkap**, dan keterangan kurasi di CV Ringkas dapat ditambahkan ke `lang/id/pages.php`, `lang/en/pages.php`, `lang/id/cv.php`, dan `lang/en/cv.php`.
4. **Celah Kecil Bilingual yang Ditemukan:**
   - Pada `resources/views/public/profile/index.blade.php` (`lines 75-86`), label `Faculty / Fakultas` dan `Department / Program Studi` masih ditulis hardcoded campuran dua bahasa alih-alih memakai `__()` di `lang/`.
   - Pada `HomeController::invoke()`, `$contactLinks` tidak memakai `withTranslationsForLocale()`, dan pada `CvController` (`/cv?locale=...`) pengalihan halaman error memakai query `?locale=` karena `/cv` berada di root (di luar grup `{locale}`).

---

## 8. Hasil Audit Automated Test

Eksekusi `php artisan test` pada kondisi awal menghasilkan **53 test passed (582 assertions)** dalam `21.53s` menggunakan database SQLite `:memory:`.

| File Test | Jumlah Test | Cakupan Utama |
|---|---:|---|
| `tests/Unit/ExampleTest.php` | 1 | Smoke unit test dasar. |
| `tests/Feature/ExampleTest.php` | 1 | Redirect root `/` -> `/id`. |
| `tests/Feature/AdminAuthTest.php` | 9 | Autentikasi admin, proteksi non-admin, registrasi nonaktif, mass assignment, private file download, slug redirects resource. |
| `tests/Feature/ArticleMediaSettingsCmsTest.php` | 2 | CRUD Artikel/Kategori/Tag/Media/SiteSetting via Filament, proteksi media privat. |
| `tests/Feature/BilingualPortfolioTest.php` | 5 | Redirect legacy 301, language switcher + query string, fallback ID->EN, outdated translation tracking, simpan terjemahan EN via Filament, bilingual CV (`/en/curriculum-vitae`). |
| `tests/Feature/CurriculumVitaeTest.php` | 3 | Render CV saat kosong, render data published & sembunyikan draft/proposal/private files/SK/kontrak/nominal, tautan ORCID/Scopus/SINTA/Scholar & print URL. |
| `tests/Feature/DigitalProjectCmsTest.php` | 2 | Pemisahan `portfolio_visibility`, `deployment_environment`, `access_mode`, `status`, CRUD Filament + relation manager. |
| `tests/Feature/ProfessionalPortfolioCmsTest.php` | 2 | Model/Enum Portofolio Profesional, CRUD Sertifikasi via Filament, proteksi bukti privat. |
| `tests/Feature/ProfileCmsTest.php` | 3 | Relasi profil, scope `published()`, CRUD Filament, proteksi SK privat. |
| `tests/Feature/PublicationCmsTest.php` | 3 | Urutan penulis (`author_order`), scope `published()`, CRUD Filament + `AuthorsRelationManager`. |
| `tests/Feature/PublicPagesTest.php` | 6 | Semua rute kanonik saat kosong, `/cv` 404 vs PDF & isolasi `private_cv_path`, visibility/privacy di semua halaman publik (termasuk `/id`), identitas akademik profil, header vs H1 hero, tab navigasi subhalaman. |
| `tests/Feature/SecurityHardeningTest.php` | 4 | Security headers, `/up` health check, `SafeUrl` & `HtmlSanitizer`, media disk enforcement, `app:verify-production`. |
| `tests/Feature/SeoAndRedirectsTest.php` | 4 | Sitemap (hanya published & invalidasi cache), `robots.txt`, `slug_redirects` 301 & blokir target unpublished, meta canonical/OG/JSON-LD. |
| `tests/Feature/SocialMediaAccountCmsTest.php` | 5 | Model, validasi URL & duplikat, CRUD Filament, otorisasi, tampilan profil/footer. |
| `tests/Feature/TridarmaCmsTest.php` | 3 | Relasi Tridarma, pemisahan proposal vs awarded grant, CRUD Filament + member relations, proteksi kontrak privat. |
| **Total** | **53** | **582 assertions — 100% PASS** |

### Celah Test & Test yang Perlu Ditambahkan untuk Fitur Baru

1. **Saat ini belum ada test khusus yang memverifikasi:**
   - Statistik akademik lengkap di beranda (`/id` dan `/en`) beserta keakuratan hitungan (draft/archived/scheduled/private-project/proposal-grant tidak ikut terhitung).
   - Perilaku sorting/filtering `featured` di beranda (`HomeController`) maupun lewat Filament Resource.
   - Mode **CV Ringkas vs CV Lengkap** (baik tampilan web bilingual maupun unduh PDF bila disediakan dua berkas/mode), termasuk verifikasi bahwa item non-featured tidak bocor di CV Ringkas namun tetap tampil di CV Lengkap, serta fallback aman bila belum ada item unggulan yang dipilih.

---

## 9. Daftar Fitur yang Sudah Tersedia dan Bisa Digunakan Kembali

1. **Trait `HasPublicationStatus`:** Scope `published()` standar di seluruh 16 entitas konten independen, plus auto-invalidation cache `public.sitemap.xml`.
2. **Trait `HasTranslations` & `TranslatableFields` & `InteractsWithTranslations`:** Infrastruktur bilingual siap pakai untuk label/pengaturan baru (mis. di `SiteSetting` atau field baru).
3. **Helper `PublicationStatusSchema`:** Pola standar schema section/column/filter Filament yang bisa ditiru langsung untuk `FeaturedSchema`.
4. **Kolom `featured` pada 8 Tabel Inti:** `publications`, `researches`, `community_services`, `funding_grants`, `intellectual_properties`, `awards`, `digital_projects`, `articles` sudah memiliki kolom, cast boolean, indeks DB, dan toggle di Filament.
5. **Penghitungan Dasar di `HomeController`, `TridarmaController`, dan `AdminCmsStatsWidget`:** Sudah memiliki pola query count untuk `Course`, `Research`, `CommunityService`, `FundingGrant::awarded()`, `Publication`, `DigitalProject::publiclyListed()`, `Article`, dll.
6. **`CurriculumVitaeService`:** Sudah mengisolasi seluruh perakitan data CV dari controller sehingga mudah diperluas menerima parameter mode (`'full'` vs `'brief'` / `'ringkas'` vs `'lengkap'`).
7. **Styling A4 & Print CSS (`resources/css/app.css`):** Kelas `.cv-sheet`, `.cv-section`, `.cv-section-heading`, `.cv-entry`, `.no-print`, `.cv-screen-only`, `.cv-print-only`, dan aturan `@page` A4 sudah matang dan siap dipakai ulang untuk kedua mode CV.
8. **Keamanan File (`PublicSiteContext::hasPublicCv()`, `CvController`, `PrivateFileController`, `SafeUrl`):** Sudah memisahkan disk `public` vs `local`.

---

## 10. Daftar Kekurangan dan Potensi Risiko

### 10.1 Kekurangan pada Sistem Saat Ini
1. **Statistik Beranda tidak lengkap & sebagian tidak terpakai:** `HomeController` menghitung 4 metrik Tridarma, tetapi `home.blade.php` hanya menampilkan `courses`. Statistik utama akademik (Publikasi, Penelitian, Pengabdian, Hibah Didanai, HKI, Karya Digital, Mata Kuliah) belum tersaji sebagai ringkasan statistik beranda.
2. **Inkonsistensi scope `profile_id` di Beranda:** `HomeController` hanya memfilter `profile_id` pada `Expertise`, sedangkan modul lain tidak memfilternya (berpotensi bermasalah jika di masa depan ada >1 profil atau profil non-utama).
3. **Bug minor pada `home.blade.php` (`$awards`):** `HomeController` mengambil `$awards` (`limit(2)`), view mengecek `$awards->isNotEmpty()`, tetapi daftar `awards` tidak dirender pada blok Portofolio Profesional di `home.blade.php`.
4. **Tidak ada mode CV Ringkas & CV Lengkap:** CV Online hanya satu mode (memuat 100% seluruh item `published`, yang bagi dosen dengan puluhan publikasi/pengajaran dapat menghasilkan dokumen cetak belasan halaman). PDF statis publik di `/cv` juga hanya satu slot (`public_cv_path`).
5. **`featured` belum merata & belum punya filter/pemisahan konteks:**
   - 8 modul CV (`educations`, `experiences`, `academic_positions`, `expertises`, `courses`, `teaching_activities`, `editorial_experiences`, `certifications`) tidak punya flag unggulan.
   - 1 flag `featured` saat ini hanya dipakai sebagai sort priority di Beranda; belum ada opsi membedakan "Tampil di Beranda" vs "Masuk CV Ringkas" (jika admin menginginkan kombinasi berbeda), serta belum ada `TernaryFilter` di tabel Filament.
   - `FundingGrantResource` belum menampilkan kolom `featured` di tabel listingnya.

### 10.2 Potensi Risiko Pengembangan & Mitigasinya
1. **Risiko Beranda/CV Ringkas Kosong pada Data Lama (HIGH):**
   - Jika logika diubah langsung dari `orderByDesc('featured')` menjadi `where('featured', true)`, maka pada database production/existing di mana semua record lama punya `featured = false` (termasuk seluruh hasil `ScholarPublicationSeeder`), Beranda dan CV Ringkas akan tampil kosong!
   - **Mitigasi:** Terapkan perilaku *graceful fallback* atau *kurasi terarah*: misalnya prioritaskan item `featured = true` (atau gunakan fallback otomatis ke N item terbaru bila belum ada satu pun item `featured = true` pada modul tersebut, dengan pesan/indikator jelas di CMS), atau jalankan strategi migrasi/aktivasi bertahap.
2. **Risiko Pencampuran Data Privat/Draft ke Statistik Beranda (HIGH):**
   - Menghitung `FundingGrant::count()` tanpa `->awarded()` akan mencampur proposal yang ditolak/sedang diajukan ke dalam angka hibah yang diterima; menghitung `DigitalProject::count()` tanpa `->publiclyListed()` akan membocorkan jumlah proyek internal/privat.
   - **Mitigasi:** Wajib gunakan scope publik yang ketat (`published()`, `awarded()`, `publiclyListed()`) pada seluruh angka statistik.
3. **Risiko Perubahan URL `/cv` atau Merusak Kompatibilitas Test Existing (MEDIUM):**
   - `CurriculumVitaeTest`, `PublicPagesTest`, dan `BilingualPortfolioTest` menguji `route('cv.show')` (`/id/curriculum-vitae`, `/en/curriculum-vitae`) dan `route('cv.download')` (`/cv`) dengan perilaku spesifik (404 saat file tidak ada, PDF saat ada).
   - **Mitigasi:** Pertahankan URL default `/id/curriculum-vitae`, `/en/curriculum-vitae`, dan `/cv` tetap berfungsi persis seperti kontrak test yang ada (default misalnya CV Lengkap atau sesuai parameter/tab `?mode=brief|full` / `?variant=summary|full`), jangan mengubah status HTTP atau menghapus elemen yang sudah diuji.
4. **Risiko Inkonsistensi Kepatuhan `DESIGN.md` pada Blok Statistik Beranda (MEDIUM):**
   - `DESIGN.md` Bab 2 & Bab 13 melarang statistik fiktif, kartu repetitif bershadow, atau ikon dekoratif berlebihan pada setiap heading/metrik.
   - **Mitigasi:** Gunakan data 100% real-time dari DB (sembunyikan atau beri nilai 0 faktual sesuai desain), tampilkan sebagai strip/grid editorial tipis berbatas `1px solid line` tanpa dekorasi SaaS, dan lakukan review `antislop-ui` saat fase UI nanti.
5. **Risiko N+1 Query pada Beranda & CV (LOW-MEDIUM):**
   - Penambahan statistik dan beberapa query modul sekaligus bisa menambah jumlah query per request.
   - **Mitigasi:** Gunakan single aggregate/cached query service (mis. `AcademicStatsService` dengan `Cache::remember` singkat atau invalidasi via `HasPublicationStatus`, atau query `count()` ringan terindeks) dan pertahankan eager loading `with('authors')`, `withTranslationsForLocale()`.

---

## 11. Daftar File dan Komponen yang Kemungkinan Akan Terdampak

### A. Database & Model (Jika Dibutuhkan Skema Baru)
- `database/migrations/` (migration baru yang bersifat *additive* untuk flag `featured` / `featured_in_brief_cv` pada modul yang belum punya, dan/atau kolom opsi pada `site_settings` & `profiles` untuk PDF CV Ringkas vs Lengkap serta konfigurasi statistik).
- `app/Models/`: `Profile.php`, `SiteSetting.php`, `Education.php`, `Experience.php`, `AcademicPosition.php`, `Expertise.php`, `Course.php`, `TeachingActivity.php`, `EditorialExperience.php`, `Certification.php` (plus 8 model yang sudah punya `featured`).
- `app/Models/Concerns/HasPublicationStatus.php` (jika ingin invalidasi cache statistik otomatis saat konten disimpan/dihapus).

### B. Services & Controllers
- **Baru (disarankan):** `app/Services/AcademicStatsService.php` (menghitung statistik akademik faktual secara terpusat untuk Beranda & dapat dipakai ulang).
- `app/Http/Controllers/Public/HomeController.php`
- `app/Services/CurriculumVitaeService.php`
- `app/Http/Controllers/Public/CurriculumVitaeController.php`
- `app/Http/Controllers/Public/CvController.php` (jika menyediakan opsi unduh PDF Ringkas vs Lengkap, mis. `/cv` default tetap aman + query/parameter varian).

### C. Filament CMS
- **Baru (disarankan):** `app/Filament/Support/FeaturedSchema.php` (atau perluasan helper bersama untuk toggle, badge column, dan `TernaryFilter` unggulan).
- `app/Filament/Resources/SiteSettingResource.php` (pengaturan statistik beranda / mode CV default).
- `app/Filament/Resources/ProfileResource.php` (jika menambah slot upload PDF CV Ringkas vs CV Lengkap).
- `app/Filament/Resources/FundingGrantResource.php` (menambah kolom/filter `featured` yang belum ada di tabel) serta 8 Resource dengan `featured` existing dan Resource modul lain yang akan diberi pengaturan unggulan (`EducationResource`, `ExperienceResource`, `AcademicPositionResource`, `ExpertiseResource`, `CourseResource`, `TeachingActivityResource`, `EditorialExperienceResource`, `CertificationResource`).

### D. Views, Routes & Translations
- `resources/views/public/home.blade.php` (penambahan blok statistik akademik + perbaikan rendering `$awards` & penyesuaian kurasi `featured`).
- `resources/views/public/cv.blade.php` (penambahan switcher/tab **CV Ringkas** vs **CV Lengkap** pada `.no-print`, penyesuaian subtitle/badge mode cetak, dukungan opsional dua tombol download PDF).
- `resources/css/app.css` (penyesuaian minor styling jika diperlukan untuk tab switcher CV & strip statistik beranda).
- `routes/web.php` (opsional jika ingin route terpisah atau cukup query parameter `?mode=ringkas|lengkap` pada `cv.show` dan `?type=ringkas|lengkap` pada `cv.download`).
- `lang/id/pages.php`, `lang/en/pages.php`, `lang/id/cv.php`, `lang/en/cv.php`.

### E. Automated Tests
- `tests/Feature/PublicPagesTest.php`
- `tests/Feature/CurriculumVitaeTest.php`
- `tests/Feature/BilingualPortfolioTest.php`
- Test CMS Filament terkait (`ProfileCmsTest.php`, `TridarmaCmsTest.php`, `PublicationCmsTest.php`, `ProfessionalPortfolioCmsTest.php`, `DigitalProjectCmsTest.php`, `ArticleMediaSettingsCmsTest.php`).

---

## 12. Rekomendasi Teknis untuk Pengembangan Berikutnya

Agar pengembangan berjalan bertahap, bersih, dan **tidak merusak fitur maupun 53 test yang sudah berjalan**, berikut rekomendasi arsitektur teknis yang disarankan:

### 12.1 Rencana Fitur 1: Statistik Aktivitas Akademik di Beranda
1. Buat service khusus `App\Services\AcademicStatsService` (scoped/injectable) yang menghitung metrik faktual dari database berdasarkan `profile_id` aktif dan scope publik ketat:
   - Publikasi Ilmiah (`Publication::published()`)
   - Penelitian (`Research::published()`)
   - Pengabdian kepada Masyarakat (`CommunityService::published()`)
   - Hibah Didanai (`FundingGrant::published()->awarded()`)
   - Mata Kuliah (`Course::published()`)
   - Hak Kekayaan Intelektual (`IntellectualProperty::published()`)
   - Karya Digital Publik (`DigitalProject::publiclyListed()`)
   - Pengalaman Editorial / Sertifikasi / Penghargaan (opsional sebagai angka gabungan Portofolio Profesional atau per item jika diinginkan)
2. Tampilkan statistik pada `home.blade.php` menggunakan strip editorial minimalis (sesuai `DESIGN.md`: grid tipis berbatas `1px solid border-line`, tanpa kartu mengambang/ikon dekoratif/angka palsu), dan jadikan setiap angka dapat diklik menuju halaman modul masing-masing.
3. Pertimbangkan cache ringan (atau cache per request/short TTL dengan invalidasi di `HasPublicationStatus`) agar halaman beranda tetap cepat.

### 12.2 Rencana Fitur 2: Dua Pilihan CV (CV Ringkas dan CV Lengkap)
1. **CV Online (`cv.show`):**
   - Pertahankan URL `/id/curriculum-vitae` dan `/en/curriculum-vitae` tanpa mengubah kontrak rute. Gunakan query parameter (mis. `?mode=full` / `?mode=brief` atau `?versi=lengkap|ringkas`, dengan default `full` atau configurable dari `SiteSetting` sehingga kompatibel 100% dengan `CurriculumVitaeTest` yang ada).
   - Tambahkan kontrol switcher **CV Ringkas** dan **CV Lengkap** di area `.no-print` di atas `.cv-sheet` pada `cv.blade.php`, sehingga saat dicetak/Save as PDF, kontrol switcher ikut tersembunyi dan hasil A4 tetap bersih.
   - Definisikan aturan jelas untuk **CV Ringkas**:
     - Identitas, ringkasan profil, dan keahlian utama (atau keahlian unggulan).
     - Pendidikan (semua atau unggulan; umumnya pendidikan formal S1-S3 dosen hanya 2–4 item sehingga tetap ringkas bila tampil semua, atau ikut flag unggulan).
     - Jabatan akademik aktif/terakhir (`is_current = true` atau unggulan).
     - Pilihan/unggulan dari Pengalaman, Editorial, Pengajaran, Penelitian, Pengabdian, Publikasi, Hibah Didanai, HKI, Sertifikasi, dan Penghargaan — lengkap dengan catatan kaki di CV Ringkas yang merujuk bahwa daftar lengkap tersedia di CV Lengkap / website.
   - **CV Lengkap:** Mempertahankan perilaku saat ini (seluruh record `published` per modul untuk profil utama).
2. **Unduh Berkas PDF Statis (`/cv`):**
   - Pertahankan `GET /cv` melayani `public_cv_path` (agar seluruh test `/cv` existing tetap lulus).
   - Bila dibutuhkan dua file PDF statis unggahan admin: tambahkan kolom nullable `public_brief_cv_path` di `profiles` (atau tetap gunakan fitur browser *Cetak / Simpan PDF* untuk CV Ringkas jika PDF statis cukup satu berkas, atau dukung `/cv?type=ringkas` yang fallback aman ke 404 `cv-unavailable` bila belum diunggah).

### 12.3 Rencana Fitur 3: Pengaturan Konten Unggulan (Featured) di Filament CMS
1. **Keputusan Arsitektur Flag Unggulan (Penting Dipilih Sebelum Migration):**
   - **Opsi A (Sederhana — 1 flag `featured` seragam):** Memperluas kolom `featured` (boolean) ke tabel modul yang belum memilikinya (`educations`, `experiences`, `academic_positions`, `expertises`, `courses`, `teaching_activities`, `editorial_experiences`, `certifications`), sehingga 1 toggle `Unggulan (Beranda & CV Ringkas)` berlaku untuk keduanya. Kelebihan: input CMS sangat ringan; kekurangan: Beranda dan CV Ringkas tidak bisa memilih subset item yang berbeda.
   - **Opsi B (Fleksibel — 2 flag terpisah `featured` & `featured_in_brief_cv`):** Mempertahankan `featured` untuk **Beranda** (tanpa menyentuh data/behavior Beranda yang sudah ada), dan menambah flag `featured_in_brief_cv` (atau `is_cv_featured`) khusus untuk **CV Ringkas** pada modul-modul yang masuk CV. Kelebihan: kurasi Beranda (biasanya 2–4 item terbaru/pilihan visual) tidak mengunci isi CV Ringkas (biasanya 5–10 item terbaik lintas tahun); kekurangan: ada 2 toggle di form Filament.
   - **Rekomendasi:** Gunakan **Opsi B** (atau Opsi B dengan helper `FeaturedSchema::formSection()` yang rapi dan bisa di-bulk toggle dari tabel Filament) agar fitur Beranda yang sudah berjalan tidak terganggu sekaligus memberi kontrol penuh atas isi CV Ringkas.
2. **Standarisasi Filament CMS:**
   - Buat helper `App\Filament\Support\FeaturedSchema` (pola identik dengan `PublicationStatusSchema`) yang berisi:
     - Form toggle (dan opsi urutan/prioritas bila diperlukan).
     - Table `IconColumn` (`featured`, plus `featured_in_brief_cv` bila memakai Opsi B).
     - Table `TernaryFilter` agar admin cepat melihat item mana saja yang sudah ditandai unggulan.
     - Table `BulkAction` ("Tandai Unggulan", "Lepas Unggulan") agar admin dapat memilih banyak publikasi/kegiatan sekaligus tanpa harus membuka halaman Edit satu per satu (sangat krusial mengingat ada puluhan publikasi seperti pada `ScholarPublicationSeeder`).
3. **Perilaku Fallback yang Aman:**
   - Pada Beranda (`HomeController`) maupun CV Ringkas (`CurriculumVitaeService`): jika admin belum menandai satu pun record sebagai unggulan pada suatu modul, **tetap pertahankan fallback** ke N item `published` terbaru (`orderByDesc('featured')` atau pengecekan `if ($featured->isEmpty())`) agar situs tidak pernah tiba-tiba kosong sebelum admin selesai melakukan kurasi.

### 12.4 Urutan Fase Implementasi yang Disarankan
1. **Fase 1 — Database & Model:** Migration *additive* (penambahan kolom boolean unggulan + kolom opsional `site_settings`/`profiles`), update `$fillable`, `casts()`, dan scope pada model terkait.
2. **Fase 2 — Filament CMS:** Buat `FeaturedSchema`, terapkan ke Resource terkait beserta filter & bulk action, tambahkan pengaturan di `SiteSettingResource` / `ProfileResource` (jika diperlukan).
3. **Fase 3 — Service & Public Logic:** Implementasikan `AcademicStatsService`, integrasikan ke `HomeController` (termasuk perbaikan render `$awards` dan scope `profile_id`), serta perluas `CurriculumVitaeService` untuk mode Ringkas vs Lengkap.
4. **Fase 4 — UI Blade, CSS & Bilingual:** Perbarui `home.blade.php` dan `cv.blade.php` mengikuti `DESIGN.md` + `antislop-ui`, lengkapi `lang/id/*` dan `lang/en/*`.
5. **Fase 5 — Pengujian & Verifikasi:** Tambah feature tests baru untuk statistik beranda, mode CV Ringkas/Lengkap, bulk/toggle featured CMS, serta pastikan seluruh 53 test lama tetap lulus tanpa regresi.
