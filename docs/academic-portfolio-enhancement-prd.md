# PRD & Rancangan Teknis Pengembangan: Statistik Beranda, CV Ringkas/Lengkap, dan Pengaturan Konten Unggulan

**Dokumen:** `docs/academic-portfolio-enhancement-prd.md`  
**Dasar Audit:** [`docs/academic-portfolio-enhancement-audit.md`](academic-portfolio-enhancement-audit.md)  
**Baseline Terverifikasi:** 53 automated tests (582 assertions) PASS  
**Status:** Disetujui Pemilik Proyek (2027-01-01 — siap diimplementasikan bertahap; keputusan produk dan arsitektur pada PRD & ADR-011/012/013 telah disetujui)

---

## 1. Tujuan Pengembangan

Pengembangan ini bertujuan meningkatkan efektivitas penyajian portofolio akademik dosen tanpa mengubah arsitektur inti, rute yang sudah berjalan, maupun keamanan data privat:

1. **Statistik Aktivitas Akademik di Beranda:** Memberikan ringkasan kuantitatif aktivitas tridarma dan luaran akademik secara cepat dan kredibel pada halaman beranda berdasarkan data aktual database.
2. **Dua Mode CV (CV Ringkas dan CV Lengkap):** Memungkinkan pengunjung dan pemilik portofolio melihat serta mencetak/menyimpan PDF **CV Ringkas** (terkurasi, padat) maupun **CV Lengkap** (seluruh rekam jejak akademik yang dipublikasikan) dari satu sumber data yang sama.
3. **Pengaturan Konten Unggulan (Featured) Terpisah di Filament CMS:** Memberikan kendali kepada admin untuk mengkurasi konten unggulan **Beranda** (`featured`) secara terpisah dari konten unggulan **CV Ringkas** (`featured_in_brief_cv`), lengkap dengan filter, kolom status, dan *bulk action* di Filament.

---

## 2. Kebutuhan Fungsional

### 2.1 Statistik Aktivitas Akademik di Beranda
- **F-STAT-01:** Beranda menampilkan ringkasan statistik aktivitas akademik yang dihitung langsung dari database menggunakan kriteria publikasi (`HasPublicationStatus::scopePublished()`) dan visibilitas yang sah.
- **F-STAT-02:** Setiap angka statistik bertindak sebagai tautan editorial menuju halaman indeks modul terkait.
- **F-STAT-03:** Admin dapat mengaktifkan atau menonaktifkan tampilan blok statistik beranda melalui pengaturan situs (`SiteSetting`) di Filament CMS.
- **F-STAT-04:** Statistik tampil dalam Bahasa Indonesia (`/id`) dan English (`/en`) sesuai locale aktif.

### 2.2 CV Ringkas dan CV Lengkap
- **F-CV-01:** Halaman CV Online (`/{locale}/curriculum-vitae`) mendukung dua mode tampilan: **CV Ringkas** (`?mode=brief`) dan **CV Lengkap** (`?mode=full`).
- **F-CV-02:** Pada mode **CV Lengkap**, perilaku tetap identik dengan sistem saat ini (menampilkan seluruh record `published` yang memenuhi aturan visibilitas tanpa pembatasan jumlah).
- **F-CV-03:** Pada mode **CV Ringkas**, CV menampilkan identitas, ringkasan akademik, pendidikan, jabatan akademik, serta kegiatan pilihan yang memprioritaskan record `featured_in_brief_cv = true` dengan batas jumlah item yang wajar per kategori.
- **F-CV-04:** Mode CV Ringkas menyertakan keterangan editorial bahwa rekam jejak lengkap tersedia di mode CV Lengkap dan halaman portofolio website.
- **F-CV-05:** Jika pada suatu kategori belum ada record yang ditandai `featured_in_brief_cv = true`, sistem otomatis menampilkan sejumlah record `published` terbaru sesuai batas kategori (*graceful fallback*).
- **F-CV-06:** Pengunjung dapat berpindah mode langsung dari kontrol di halaman CV Online dan mencetak atau menyimpan masing-masing mode sebagai PDF A4 melalui fitur cetak browser (`window.print()`).
- **F-CV-07:** Endpoint `/cv` dan mekanisme unduh berkas PDF statis publik (`Profile::public_cv_path`) tetap dipertahankan tanpa perubahan perilaku.

### 2.3 Pengaturan Konten Unggulan di Filament CMS
- **F-FEAT-01:** Kolom `featured` yang sudah ada dipertahankan khusus untuk menandai **Unggulan Beranda**.
- **F-FEAT-02:** Kolom `featured_in_brief_cv` ditambahkan pada modul kegiatan yang relevan untuk menandai **Unggulan CV Ringkas**.
- **F-FEAT-03:** Resource Filament terkait menyediakan toggle form, indikator kolom tabel, filter unggulan (`TernaryFilter`), dan *bulk action* untuk menandai/melepas status unggulan secara massal.
- **F-FEAT-04:** Pengaturan unggulan berlaku seragam untuk tampilan Bahasa Indonesia dan English tanpa menduplikasi data dan tanpa menandai terjemahan English sebagai kedaluwarsa (`is_outdated`).

---

## 3. Kebutuhan Nonfungsional

- **Kompatibilitas Mundur (Wajib):** Seluruh rute publik (`/id/...`, `/en/...`, `/cv`, `/sitemap.xml`, `/robots.txt`), perilaku legacy redirect 301, dan **53 automated test (582 assertions)** yang sudah ada harus tetap lulus tanpa regresi.
- **Keamanan & Privasi:** Konten `draft`, `archived`, terjadwal di masa depan (`published_at > now()`), proyek `private`/`unlisted`, proposal hibah yang belum/tidak didanai (untuk metrik hibah didanai dan CV), serta dokumen privat (`private_*_path`) tidak boleh pernah dihitung ke statistik publik maupun ditampilkan di CV Ringkas/Lengkap.
- **Kepatuhan Desain (`DESIGN.md`):** Tampilan statistik beranda dan switcher CV wajib mengikuti gaya *Contemporary Academic Editorial* (permukaan datar, batas `1px solid`, tanpa gradien, tanpa kartu SaaS, tanpa ikon dekoratif, dan tanpa angka fiktif).
- **Performa:** Penghitungan statistik beranda tidak boleh memicu N+1 query dan harus menggunakan cache ringan dengan invalidasi otomatis saat konten berubah.
- **Aksesibilitas:** Kontrol switcher mode CV dan tautan statistik harus memenuhi target sentuh minimal `44x44px`, memiliki kontras WCAG AA di Light & Dark mode, dan kontrol non-cetak tersembunyi via `.no-print`.

---

## 4. Rancangan Statistik Beranda

### 4.1 Metrik yang Dipilih & Aturan Penghitungan

Seluruh metrik dihitung berdasarkan `profile_id` milik profil utama (`PublicSiteContext::primaryProfile()`). Apabila belum ada profil utama yang dipublikasikan (`$profile === null`), seluruh metrik bernilai `0` dan blok statistik tidak ditampilkan.

| No | Metrik | Label ID / EN | Tabel & Scope Query Wajib (Sesuai Model Aktual) | Tautan Tujuan (`route()`) |
|---:|---|---|---|---|
| 1 | **Publikasi Ilmiah** | Publikasi Ilmiah / Scientific Publications | `publications`: `Publication::published()->where('profile_id', $profileId)->count()` | `route('publications.index')` |
| 2 | **Penelitian** | Penelitian / Research Projects | `researches`: `Research::published()->where('profile_id', $profileId)->count()` | `route('tridarma.research.index')` |
| 3 | **Pengabdian** | Pengabdian / Community Service | `community_services`: `CommunityService::published()->where('profile_id', $profileId)->count()` | `route('tridarma.service.index')` |
| 4 | **Hibah Didanai** | Hibah Didanai / Awarded Grants | `funding_grants`: `FundingGrant::published()->awarded()->where('profile_id', $profileId)->count()` *(hanya status `awarded` & `completed`)* | `route('tridarma.grants.index', ['grant_status' => 'awarded'])` |
| 5 | **Mata Kuliah** | Mata Kuliah / Courses Taught | `courses`: `Course::published()->where('profile_id', $profileId)->count()` *(bukan `TeachingActivity`, agar jumlah tidak membengkak oleh pengulangan semester)* | `route('tridarma.teaching')` |
| 6 | **HKI** | Hak Kekayaan Intelektual / Intellectual Property | `intellectual_properties`: `IntellectualProperty::published()->where('profile_id', $profileId)->count()` | `route('professional.hki')` |
| 7 | **Karya Digital Publik** | Karya Digital / Digital Works | `digital_projects`: `DigitalProject::publiclyListed()->where('profile_id', $profileId)->count()` *(hanya `published` + `portfolio_visibility = 'public'`)* | `route('digital-works.index')` |
| 8 | **Sertifikasi & Pelatihan** | Sertifikasi & Pelatihan / Certifications & Training | `certifications`: `Certification::published()->where('profile_id', $profileId)->count()` | `route('professional.certifications')` |

**Alasan Penetapan Metrik ke-8 (`Sertifikasi & Pelatihan`):**
- Berdasarkan inspeksi kode aktual `HomeController` dan `home.blade.php`, `Certification` sudah dirender aktif di halaman beranda, sedangkan `Award` belum dirender pada daftar Portofolio Profesional di `home.blade.php` (meskipun di-query oleh `HomeController`).
- Dari sisi relevansi akademik dosen, `certifications` (mencakup sertifikasi kompetensi, Sertifikat Pendidik, pelatihan, workshop, dan pengembangan profesional sesuai ADR-005) umumnya terisi lebih konsisten dibanding `awards`, sehingga memberikan indikator aktivitas pengembangan kompetensi yang lebih informatif. *(Opsi menukar ke `Award` dicatat pada bagian Open Questions apabila pemilik lebih menginginkan Penghargaan).*

> **Catatan Kejujuran Data:** Jika seluruh 8 metrik bernilai `0`, blok statistik beranda disembunyikan. Selama minimal 1 metrik `> 0`, tampilkan angka faktual dari database (tanpa angka manual atau placeholder).

### 4.2 Pengaturan Aktif/Nonaktif di CMS
- Tambahkan kolom `show_home_statistics` (`boolean`, default `true`) pada `site_settings`.
- Admin dapat mengaktifkan atau mematikan blok statistik beranda melalui **Pengaturan Situs** (`SiteSettingResource`).

### 4.3 Strategi Performa, Cache, & Mekanisme Invalidasi
- Buat service `App\Services\AcademicStatsService` dengan method `forHome(?Profile $profile): array`.
- Cache key per profil: `"public.academic_stats.profile.{$profile->id}"` dengan TTL **15 menit** (`now()->addMinutes(15)`). TTL singkat berfungsi sebagai pengaman apabila terdapat konten `published` berjadwal (`published_at` di masa depan) yang baru melewati waktu terbit tanpa ada event `saved`.
- **Invalidasi Cache Otomatis:**
  1. Pada `HasPublicationStatus::bootHasPublicationStatus()` (`saved` dan `deleted`):
     - Hapus key `"public.academic_stats.profile.{$model->profile_id}"` jika model memiliki `profile_id`.
     - Jika `profile_id` berubah (`$model->wasChanged('profile_id')`), hapus juga key untuk `$model->getOriginal('profile_id')`.
     - Jika `$model instanceof Profile`, hapus key `"public.academic_stats.profile.{$model->getKey()}"`.
  2. Pada `SiteSetting`: nilai `show_home_statistics` dibaca langsung via `PublicSiteContext::settings()` (di-scope per HTTP request, bukan di-cache lintas request), sehingga perubahan toggle di `SiteSettingResource` langsung berlaku seketika.
  3. Tidak diperlukan invalidasi pada tabel anak (`ResearchMember`, `PublicationAuthor`, `DigitalProjectMember`, `DigitalProjectMedia`) karena statistik hanya menghitung entitas induk.

---

## 5. Rancangan CV Ringkas dan CV Lengkap

### 5.1 Mekanisme Routing, Query Parameter, & Mode Default
- Rute kanonik tetap: `/{locale}/curriculum-vitae` (`route('cv.show')`).
- Query parameter:
  - `?mode=full` -> **CV Lengkap**
  - `?mode=brief` -> **CV Ringkas**
- **Mode Default:** Ketika parameter `?mode` tidak diberikan, sistem menggunakan `SiteSetting::default_cv_mode` (default database: `'full'`). Nilai awal `'full'` menjaga **100% kompatibilitas mundur** dengan seluruh test `CurriculumVitaeTest` dan `BilingualPortfolioTest`.
- Nilai `?mode` di luar `['full', 'brief']` otomatis fallback ke mode default.

### 5.2 Perpindahan Mode & Cetak/Simpan PDF
- Pada area `.no-print` di atas `.cv-sheet` di `resources/views/public/cv.blade.php`, sediakan switcher mode bergaya tab editorial (`min-h-[44px]`):
  - **CV Ringkas** (`route('cv.show', ['mode' => 'brief'])`)
  - **CV Lengkap** (`route('cv.show', ['mode' => 'full'])`)
  - Tab aktif ditandai dengan `aria-current="page"` dan kelas `.btn-editorial-link[aria-current='page']`.
- Tombol **Cetak / Simpan PDF** (`window.print()`) mencetak mode yang sedang aktif di layar.
- `<title>` halaman dan label subjudul cetak pada `.cv-sheet` menyesuaikan mode aktif (mis. `Curriculum Vitae — Ringkas` vs `Curriculum Vitae`) agar nama file saat *Save as PDF* di browser otomatis informatif.
- Aturan CSS A4 (`@page { size: A4 portrait; margin: 14mm 15mm; }`, `.cv-header`, `.cv-section-heading`, `.cv-entry` dengan `break-inside: avoid` dan `break-after: avoid`) pada `resources/css/app.css` dipertahankan penuh.
- Route `/cv` (`CvController`) dan `Profile::public_cv_path` **tidak diubah maupun dihapus**. Tidak ada PDF generator server-side baru.

### 5.3 Aturan Query, Batas Item, & Fallback CV Ringkas per Kategori

Seluruh query pada `CurriculumVitaeService::build(string $mode = 'full')` tetap menerapkan `published()->where('profile_id', $profileId)` dan relasi/scope aktual model:

| Kategori di CV | Query Aktual pada CV Lengkap (`full`) | Batas CV Ringkas (`brief`) | Aturan Pemilihan & Fallback pada CV Ringkas |
|---|---|---|---|
| **Identitas & Ringkasan** | `$profile` (`short_bio`, identitas akademik) | Penuh | Sama dengan CV Lengkap. |
| **Bidang Keahlian** | `Expertise::published()->where('profile_id', ...)->orderBy('sort_order')->orderBy('name')` | Maks. **8 item** | Ambil 8 item pertama sesuai `sort_order`, `name` (tanpa butuh `featured_in_brief_cv`). |
| **Riwayat Pendidikan** | `Education::published()->where('profile_id', ...)->orderBy('sort_order')->orderByDesc('start_year')` | **Seluruh record** (dibatasi aman maks. **5 item**) | Riwayat pendidikan formal (S1–S3) adalah elemen inti CV sehingga tampil lengkap hingga batas aman 5 jenjang terbaru tanpa flag `featured_in_brief_cv`. |
| **Jabatan Akademik** | `AcademicPosition::published()->where('profile_id', ...)->orderBy('sort_order')->orderByDesc('tmt_date')` | Maks. **3 item** | Prioritas `orderByDesc('is_current')->orderBy('sort_order')->orderByDesc('tmt_date')` (tanpa butuh `featured_in_brief_cv`). |
| **Pengalaman** | `Experience::published()->where('profile_id', ...)->orderBy('sort_order')->orderByDesc('start_date')` | Maks. **5 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 5 item terpilih; jika belum ada, fallback ke 5 terbaru (`sort_order`, `start_date` DESC). |
| **Pengalaman Editorial** | `EditorialExperience::published()->where('profile_id', ...)->orderByDesc('is_current')->orderByDesc('start_year')` | Maks. **4 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 4 item terpilih; jika belum ada, fallback ke 4 terbaru (`is_current` DESC, `start_year` DESC). |
| **Pengajaran / Mata Kuliah** | `TeachingActivity::published()->with(['course' => ...])->orderByDesc('academic_year')->orderBy('semester')`; `Course::published()->orderBy('name')` | Maks. **6 item** | **Aturan Anti-Duplikasi (sesuai `cv.blade.php`):** Jika `TeachingActivity` published tersedia (`isNotEmpty()`), ambil **hanya dari `TeachingActivity`** (maks. 6 item, prioritas `featured_in_brief_cv`, fallback `academic_year` DESC). **Hanya jika `TeachingActivity` kosong**, gunakan `Course` (maks. 6 item, prioritas `featured_in_brief_cv`, fallback `name` ASC). Keduanya tidak pernah ditampilkan bersamaan. |
| **Penelitian** | `Research::published()->where('profile_id', ...)->orderByDesc('start_year')` | Maks. **5 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 5 item terpilih; jika belum ada, fallback ke 5 terbaru (`start_year` DESC). |
| **Pengabdian Masyarakat** | `CommunityService::published()->where('profile_id', ...)->orderByDesc('start_year')` | Maks. **5 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 5 item terpilih; jika belum ada, fallback ke 5 terbaru (`start_year` DESC). |
| **Publikasi Ilmiah** | `Publication::published()->where('profile_id', ...)->with('authors')->orderByDesc('publication_year')->orderByDesc('publication_date')` | Maks. **8 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 8 item terpilih; jika belum ada, fallback ke 8 terbaru (`publication_year` DESC, `publication_date` DESC). |
| **Hibah & Pendanaan** | `FundingGrant::published()->awarded()->where('profile_id', ...)->orderByDesc('award_year')` | Maks. **5 item** | Tetap wajib scope `awarded()` (`awarded` & `completed`). Jika ada `featured_in_brief_cv = true`, tampilkan maks. 5 item terpilih; jika belum ada, fallback ke 5 terbaru (`award_year` DESC). |
| **HKI** | `IntellectualProperty::published()->where('profile_id', ...)->orderByDesc('grant_date')->orderByDesc('application_date')` | Maks. **5 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 5 item terpilih; jika belum ada, fallback ke 5 terbaru (`grant_date` DESC, `application_date` DESC). |
| **Sertifikasi & Pelatihan** | `Certification::published()->where('profile_id', ...)->orderByDesc('issue_date')` | Maks. **4 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 4 item terpilih; jika belum ada, fallback ke 4 terbaru (`issue_date` DESC). |
| **Penghargaan** | `Award::published()->where('profile_id', ...)->orderByDesc('award_year')` | Maks. **4 item** | Jika ada `featured_in_brief_cv = true`, tampilkan maks. 4 item terpilih; jika belum ada, fallback ke 4 terbaru (`award_year` DESC). |
| **Tautan Akademik & Sosmed** | `SocialLink::visible()` + `$siteContext->socialMediaAccounts()` | Penuh | Sama dengan CV Lengkap. |

- **Catatan Kaki CV Ringkas:** Saat `mode === 'brief'`, tampilkan catatan editorial di bagian bawah `.cv-sheet` bahwa dokumen ini merupakan ringkasan terkurasi dan rekam jejak lengkap tersedia pada halaman **CV Lengkap** (`route('cv.show', ['mode' => 'full'])`) serta halaman portofolio situs.
- **Perbaikan Teknis Relasi di `CurriculumVitaeService`:** Pastikan eager loading relasi `course` pada `TeachingActivity` menyertakan `withTranslationsForLocale()` (`'course' => fn ($q) => $q->withTranslationsForLocale()`) agar nama mata kuliah pada `/en/curriculum-vitae` terjemahannya ikut termuat tanpa N+1 query.

---

## 6. Rancangan Pengaturan Featured

### 6.1 Pemisahan Dua Tujuan Kurasi
1. **`featured` (Unggulan Beranda):**
   - Sudah tersedia pada 8 tabel (`publications`, `researches`, `community_services`, `funding_grants`, `intellectual_properties`, `awards`, `digital_projects`, `articles`). Makna dan perilakunya pada `HomeController` (`orderByDesc('featured')`) **tidak diubah**.
   - Untuk `editorial_experiences` dan `certifications` (yang juga tampil di Beranda pada section Portofolio Profesional), **tidak ditambahkan** kolom `featured` baru; Beranda tetap memakai urutan otomatis yang sudah ada (`is_current`/`start_year` untuk editorial dan `issue_date` untuk sertifikasi).
2. **`featured_in_brief_cv` (Unggulan CV Ringkas):**
   - Kolom baru khusus untuk memilih record yang diprioritaskan masuk ke **CV Ringkas** (`CurriculumVitaeService::build('brief')`).
   - Memastikan kurasi Beranda dan kurasi CV Ringkas bersifat independen.

### 6.2 Pola Reusable `FeaturedSchema`
Buat helper `App\Filament\Support\FeaturedSchema` (pola identik dengan `PublicationStatusSchema`):
- `formSection(bool $withHome = true, bool $withBriefCv = true)`:
  - `Toggle::make('featured')->label('Unggulan Beranda')` (jika `$withHome`)
  - `Toggle::make('featured_in_brief_cv')->label('Unggulan CV Ringkas')` (jika `$withBriefCv`)
- `homeColumn()` & `briefCvColumn()`: `IconColumn::make(...)->boolean()->toggleable()`
- `homeFilter()` & `briefCvFilter()`: `TernaryFilter` (*Semua*, *Unggulan*, *Bukan Unggulan*)
- `bulkActions(bool $withHome = true, bool $withBriefCv = true)`: menyediakan `BulkAction` (*Tandai Unggulan Beranda*, *Lepas Unggulan Beranda*, *Tandai Unggulan CV Ringkas*, *Lepas Unggulan CV Ringkas*) pada `toolbarActions`.

---

## 7. Matriks Modul dan Field yang Diperlukan

| Modul / Tabel | `featured` (Beranda) | `featured_in_brief_cv` (CV Ringkas) | Resource Filament Terkait | Alasan |
|---|---|---|---|---|
| `publications` | **Sudah ada** | **Tambah** | `PublicationResource` | Tampil di Beranda & CV Ringkas. |
| `researches` | **Sudah ada** | **Tambah** | `ResearchResource` | Tampil di Beranda & CV Ringkas. |
| `community_services` | **Sudah ada** | **Tambah** | `CommunityServiceResource` | Tampil di Beranda & CV Ringkas. |
| `funding_grants` | **Sudah ada** | **Tambah** | `FundingGrantResource` | Tampil di Beranda & CV Ringkas (+ lengkapi kolom `featured` di tabel yang sebelumnya belum ada). |
| `intellectual_properties` | **Sudah ada** | **Tambah** | `IntellectualPropertyResource` | Tampil di Beranda & CV Ringkas. |
| `awards` | **Sudah ada** | **Tambah** | `AwardResource` | Tampil di Beranda & CV Ringkas. |
| `digital_projects` | **Sudah ada** | *Tidak perlu* | `DigitalProjectResource` | Tampil di Beranda & `/karya-digital`, tidak masuk CV. |
| `articles` | **Sudah ada** | *Tidak perlu* | `ArticleResource` | Tampil di Beranda & `/artikel`, tidak masuk CV. |
| `experiences` | *Tidak perlu* | **Tambah** | `ExperienceResource` | Tidak tampil di Beranda, masuk CV Ringkas. |
| `editorial_experiences` | *Tidak perlu* | **Tambah** | `EditorialExperienceResource` | Beranda tetap pakai urutan otomatis (`is_current`/`start_year`); CV Ringkas dikurasi via `featured_in_brief_cv`. |
| `certifications` | *Tidak perlu* | **Tambah** | `CertificationResource` | Beranda tetap pakai urutan `issue_date` DESC; CV Ringkas dikurasi via `featured_in_brief_cv`. |
| `courses` | *Tidak perlu* | **Tambah** | `CourseResource` | Dipakai sebagai fallback CV Ringkas jika `teaching_activities` kosong. |
| `teaching_activities` | *Tidak perlu* | **Tambah** | `TeachingActivityResource` | Sumber utama riwayat pengajaran di CV Ringkas. |
| `educations` | *Tidak perlu* | *Tidak perlu* | `EducationResource` | Pendidikan formal (S1–S3) tampil penuh hingga maks. 5 item di CV Ringkas. |
| `academic_positions` | *Tidak perlu* | *Tidak perlu* | `AcademicPositionResource` | Diprioritaskan lewat `is_current` DESC & `tmt_date` DESC. |
| `expertises` | *Tidak perlu* | *Tidak perlu* | `ExpertiseResource` | Sudah diatur urutannya via `sort_order`. |
| `profiles`, `authors`, `categories`, `tags`, `media`, `social_*`, `slug_redirects` | *Tidak perlu* | *Tidak perlu* | Resource masing-masing | Bukan item kurasi daftar kegiatan. |
| `site_settings` | — | — | `SiteSettingResource` | Tambah `show_home_statistics` & `default_cv_mode`. |

---

## 8. Rancangan Database & Prosedur Mitigasi Production

### 8.1 Rancangan Migration Additive
Diperlukan **1 migration baru** yang *additive only* dan *reversible*:
1. `site_settings`: tambah `show_home_statistics` (`boolean`, default `true`) dan `default_cv_mode` (`string(20)`, default `'full'`).
2. `experiences`, `editorial_experiences`, `courses`, `teaching_activities`, `researches`, `community_services`, `funding_grants`, `publications`, `intellectual_properties`, `certifications`, `awards` (11 tabel): tambah `featured_in_brief_cv` (`boolean`, default `false`, indexed). *(Tidak ada penambahan kolom `featured` baru pada `editorial_experiences` dan `certifications`).*

**Dampak terhadap Data Existing:**
- Seluruh record lama otomatis bernilai `false` untuk kolom flag baru.
- `site_settings` existing otomatis memiliki `show_home_statistics = true` dan `default_cv_mode = 'full'`.
- Karena query Beranda dan CV Ringkas menggunakan **mekanisme fallback**, tidak ada halaman yang menjadi kosong setelah migration.

### 8.2 Prosedur Backup & Mitigasi Sebelum Migration di Production
Mengacu pada `docs/08-DEPLOYMENT-CHECKLIST.md`:
1. **Maintenance Window:** Aktifkan `php artisan down --retry=60` sebelum migrasi pada server production.
2. **Backup Database & Storage:**
   - Lakukan dump penuh MySQL production (`mysqldump --single-transaction --routines --triggers`) ke lokasi terenkripsi di luar web root, lalu verifikasi integritas file hasil dump.
   - Cadangkan `storage/app/public`, `storage/app/private`, serta catat tag/commit Git rilis sebelumnya.
3. **Eksekusi Migrasi:** Jalankan `php artisan migrate --force` (hanya `ALTER TABLE ... ADD COLUMN` dengan nilai default, tanpa modifikasi/penghapusan data).
4. **Refresh Cache & Verifikasi:** Jalankan `php artisan optimize:clear`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`, `php artisan app:verify-production --strict`, serta smoke test `/id`, `/en`, `/id/curriculum-vitae`, `/id/curriculum-vitae?mode=brief`, `/cv`, dan `/admin`.
5. **Rollback Plan:** Bila terjadi kendala, jalankan `php artisan migrate:rollback --step=1` (`down()` menghapus kolom baru) atau restore dump `mysqldump` dan checkout tag Git sebelumnya sebelum `php artisan up`.

---

## 9. Rancangan Perubahan Filament CMS

1. **Helper `App\Filament\Support\FeaturedSchema`:** Menyeragamkan toggle form, `IconColumn`, `TernaryFilter`, dan `BulkAction` di 13 Resource sesuai matriks Bab 7.
2. **Perbaikan Konsistensi `FundingGrantResource`:** Menambahkan kolom `featured` dan filter yang sebelumnya belum ada di tabelnya.
3. **Pembaruan `SiteSettingResource`:** Menambah section **"Pengaturan Tampilan Beranda & CV"** berisi `Toggle::make('show_home_statistics')` dan `Select::make('default_cv_mode')` (`full` / `brief`).

---

## 10. Rancangan Perubahan Halaman Publik

1. **Beranda (`HomeController` + `resources/views/public/home.blade.php`):**
   - Integrasikan `AcademicStatsService::forHome($profile)` ketika `$settings?->show_home_statistics ?? true` aktif.
   - Render blok **Statistik Aktivitas Akademik** sebagai strip editorial datar di atas `canvas` dengan batas `1px solid border-line` (sesuai `DESIGN.md`), tanpa kartu berbayangan atau ikon dekoratif.
   - Seragamkan filter `where('profile_id', $profile->id)` pada seluruh query di `HomeController` (selaras dengan `CurriculumVitaeService`).
   - Perbaiki rendering `$awards` pada kolom Portofolio Profesional di `home.blade.php` yang saat ini sudah di-query di `HomeController` namun belum dirender di Blade.
2. **CV Online (`CurriculumVitaeController` + `CurriculumVitaeService` + `resources/views/public/cv.blade.php`):**
   - `CurriculumVitaeController` menerima `Request $request`, menentukan `$mode` dari query `?mode=` atau `SiteSetting::default_cv_mode` (`full`).
   - `CurriculumVitaeService::build(string $mode = 'full')` menerapkan query kurasi + fallback per kategori saat `$mode === 'brief'`, serta memuat terjemahan relasi `course` pada `TeachingActivity`.
   - `cv.blade.php` menampilkan switcher **CV Ringkas** / **CV Lengkap** di `.no-print`, indikator mode pada header cetak dokumen, dan catatan kaki rujukan ke CV Lengkap saat `mode === 'brief'`.

---

## 11. Rancangan Bilingual

- Tambahkan kunci terjemahan simetris pada `lang/id/pages.php`, `lang/en/pages.php`, `lang/id/cv.php`, dan `lang/en/cv.php` untuk 8 label metrik statistik, switcher `CV Ringkas` / `CV Lengkap`, subjudul cetak, dan catatan kaki CV Ringkas.
- Query string `?mode=brief|full` otomatis dipertahankan oleh language switcher di `header-controls.blade.php`.
- Flag `featured` dan `featured_in_brief_cv` disimpan di tabel induk (non-translatable), sehingga tidak menduplikasi data dan tidak memicu `is_outdated` pada `content_translations`.
- Perbaikan minor: memindahkan teks hardcoded `Faculty / Fakultas` dan `Department / Program Studi` di `resources/views/public/profile/index.blade.php` ke `lang/{id,en}/pages.php`.

---

## 12. Rancangan Pengujian

Penambahan feature test pada `tests/Feature/`:
1. **Statistik Beranda (`PublicPagesTest.php`):** verifikasi keakuratan count `published` (mengabaikan `draft`, `archived`, `published_at > now()`, `digital_projects` private/unlisted, dan `funding_grants` proposal/rejected), filter per `profile_id`, toggle `show_home_statistics = false`, serta tampilan `/id` dan `/en`.
2. **CV Ringkas & CV Lengkap (`CurriculumVitaeTest.php` & `BilingualPortfolioTest.php`):** verifikasi default `/curriculum-vitae` tetap CV Lengkap, `?mode=brief` memprioritaskan `featured_in_brief_cv = true`, batas jumlah item per kategori, fallback otomatis bila belum ada unggulan, anti-duplikasi `TeachingActivity` vs `Course`, proteksi data draft/privat, serta pelestarian `?mode=brief` saat pindah bahasa ID <-> EN.
3. **Filament CMS (`PublicationCmsTest.php`, `TridarmaCmsTest.php`, `ProfessionalPortfolioCmsTest.php`, `ArticleMediaSettingsCmsTest.php`):** verifikasi form toggle, bulk action `featured` & `featured_in_brief_cv` (tanpa memicu `is_outdated`), serta pengaturan `show_home_statistics` dan `default_cv_mode`.

---

## 13. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Data lama memiliki `featured = false` dan `featured_in_brief_cv = false` | Beranda atau CV Ringkas kosong setelah rilis | Gunakan fallback otomatis per kategori ke item `published` terbaru bila belum ada item unggulan yang ditandai. |
| Pencampuran proposal/proyek privat ke angka statistik | Bocornya informasi non-publik | Wajib gunakan scope `published()`, `awarded()`, dan `publiclyListed()` di `AcademicStatsService`. |
| Perubahan perilaku rute `/cv` atau `/curriculum-vitae` | Regresi pada 53 test existing | Pertahankan `/cv` melayani `public_cv_path` dan default `default_cv_mode = 'full'`. |
| Cache statistik basi saat konten terjadwal melewati `published_at` | Angka terlambat update | Gunakan TTL singkat (15 menit) + invalidasi eksplisit di `HasPublicationStatus`. |
| Tampilan statistik menyerupai dashboard SaaS | Melanggar `DESIGN.md` | Gunakan strip grid tipis `1px solid border-line` di atas `canvas`, tanpa kartu shadow atau ikon dekoratif. |

---

## 14. Kriteria Penerimaan (Acceptance Criteria)

1. Beranda (`/id` dan `/en`) menampilkan blok **Statistik Aktivitas Akademik** (8 metrik faktual) dengan tautan menuju halaman modul masing-masing, dan dapat diaktifkan/nonaktifkan via `SiteSettingResource`.
2. Halaman CV Online (`/id/curriculum-vitae` dan `/en/curriculum-vitae`) menyediakan switcher **CV Ringkas** (`?mode=brief`) dan **CV Lengkap** (`?mode=full`), keduanya bersih saat dicetak / *Save as PDF* A4.
3. CV Ringkas memprioritaskan `featured_in_brief_cv = true`, melakukan fallback aman bila belum ada pilihan, mematuhi batas item per kategori, tidak menduplikasi `TeachingActivity` dan `Course`, serta menyembunyikan data draft/privat.
4. Endpoint `/cv` tetap melayani `public_cv_path` (dan 404 ramah bila belum tersedia) tanpa perubahan.
5. Admin dapat mengelola `featured` dan `featured_in_brief_cv` melalui `FeaturedSchema` di Filament CMS secara konsisten (toggle, kolom, filter, bulk action), serta berlaku bilingual tanpa duplikasi data.
6. Seluruh **53 test lama (582 assertions)** ditambah test baru lulus 100% pada `php artisan test`, dan tampilan publik lulus pemeriksaan `DESIGN.md` / `antislop-ui`.

---

## 15. Urutan Implementasi Bertahap

1. **Tahap 1 — Database & Model:** Buat 1 migration *additive* sesuai Bab 8, perbarui `$fillable` dan `casts()` pada model terkait.
2. **Tahap 2 — Service Layer & Cache:** Buat `AcademicStatsService`, tambah invalidasi cache di `HasPublicationStatus`, perbarui `HomeController` (statistik, filter `profile_id`, `$awards`) dan `CurriculumVitaeService` (mode `brief` vs `full` + eager load terjemahan `course`).
3. **Tahap 3 — Filament CMS:** Buat `FeaturedSchema`, terapkan pada Resource sesuai matriks Bab 7 (termasuk kolom tabel `FundingGrantResource`), dan perbarui `SiteSettingResource`.
4. **Tahap 4 — Public UI, CSS & Bilingual:** Perbarui `home.blade.php`, `cv.blade.php`, `app.css`, `profile/index.blade.php`, dan `lang/{id,en}/*` mengikuti `DESIGN.md` serta jalankan review `antislop-ui`.
5. **Tahap 5 — Pengujian & Verifikasi Akhir:** Tambah feature tests baru, jalankan `php artisan test` penuh, dan pastikan nol regresi.
