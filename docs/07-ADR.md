# 07 — Architecture Decision Records (ADR)

Dokumen ini mencatat keputusan resmi arsitektur dan produk yang ditetapkan sebelum **Phase 0** agar seluruh spesifikasi (`AGENTS.md`, `DESIGN.md`, `README.md`, dan `docs/*`) selaras dan menjadi acuan implementasi.

---

## ADR-001 — Penyeragaman Sitemap Tridarma & Portofolio Profesional
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `DESIGN.md` mencantumkan landing page Tridarma dan menu Portofolio Profesional, sementara `02-SITEMAP.md` sebelumnya tidak memiliki rute `/tridarma` dan `/portofolio-profesional` serta menempatkan `/sertifikasi` dan `/penghargaan` di root.
- **Keputusan:**
  - Tambahkan `/tridarma` sebagai landing page Tridarma.
  - Tambahkan `/portofolio-profesional` sebagai landing page Portofolio Profesional.
  - Seragamkan seluruh submenu Portofolio Profesional di bawah prefiks `/portofolio-profesional/*`:
    - `/portofolio-profesional/editor-reviewer`
    - `/portofolio-profesional/hki`
    - `/portofolio-profesional/sertifikasi`
    - `/portofolio-profesional/penghargaan`
- **Konsekuensi:** Route publik, navigasi header/drawer, dan XML sitemap (Phase 3–4) mengikuti hierarki seragam ini.

---

## ADR-002 — Endpoint `/cv` untuk Unduh CV PDF Publik
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `02-SITEMAP.md` dan `DESIGN.md` menyebut `/cv` dan tombol unduh CV tanpa memperjelas perilaku endpoint ketika file belum ada atau saat terdapat CV privat.
- **Keputusan:**
  - `/cv` berfungsi sebagai endpoint unduh CV PDF publik.
  - Jika file CV publik belum tersedia, endpoint mengembalikan respons yang sesuai (misalnya HTTP 404 atau halaman/pesan informasi yang layak), **bukan** error server (500).
  - File CV privat disimpan terpisah di private disk dan **tidak boleh** dapat diakses melalui `/cv`.
- **Konsekuensi:** `profiles` / `site_settings` dan `media` harus memisahkan referensi CV publik dari dokumen privat; pengujian Phase 3 memverifikasi kasus tersedia, belum tersedia, dan isolasi file privat.

---

## ADR-003 — Halaman Kontak MVP Tanpa Contact Form
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `DESIGN.md` menyinggung opsi contact form beserta spam protection, sementara `03-DATABASE-DESIGN.md` belum mendefinisikan tabel penyimpanan pesan.
- **Keputusan:** Untuk MVP, halaman `/kontak` hanya menampilkan kanal profesional yang telah disetujui pemilik. Tidak ada contact form dan tidak ada tabel `contact_messages`.
- **Konsekuensi:** Mengurangi permukaan serangan spam/abuse pada MVP dan menyederhanakan skema Phase 2. Penambahan form dapat diajukan sebagai perubahan pasca-MVP.

---

## ADR-004 — Pencarian Per Halaman (Tanpa Global Search & RSS/Atom Feeds di MVP)
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `AGENTS.md` dan `01-PRD.md` sebelumnya menyebut larangan Draft/Archived pada `search` dan `feeds`, namun `02-SITEMAP.md` belum menetapkan rute global search atau feed.
- **Keputusan:**
  - Untuk MVP, gunakan filter dan pencarian per halaman pada Publikasi (`/publikasi`), Artikel (`/artikel`), dan Karya Digital (`/karya-digital`) jika diperlukan (serta filter Hibah pada `/tridarma/hibah`).
  - Global search dan RSS/Atom feeds tidak termasuk MVP.
  - Konten berstatus Draft dan Archived tidak boleh tampil pada halaman publik, filter/pencarian per halaman, maupun sitemap.
- **Konsekuensi:** Query service/controller per modul wajib menerapkan scope `published()` (`status = 'published'` dan `published_at <= now()`).

---

## ADR-005 — Penyatuan Sertifikasi & Pelatihan dalam Tabel `certifications`
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `01-PRD.md` menyebut sertifikasi dan pelatihan, sedangkan `03-DATABASE-DESIGN.md` hanya memiliki tabel `certifications`.
- **Keputusan:** Gunakan satu tabel `certifications` dengan kolom `record_type` untuk membedakan nilai `certification`, `training`, `workshop`, `course`, dan `professional_development`.
- **Konsekuensi:** Satu Filament Resource dan satu halaman publik (`/portofolio-profesional/sertifikasi`) dapat memfilter/mengelompokkan jenis catatan pengembangan profesional secara seragam tanpa duplikasi tabel.

---

## ADR-006 — Pemisahan Anggota Terstruktur dan Deskripsi Kolaborasi pada Karya Digital
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `03-DATABASE-DESIGN.md` sebelumnya menyebut field `team` sekaligus tabel `digital_project_members`.
- **Keputusan:**
  - Pertahankan tabel `digital_project_members` sebagai sumber data anggota tim terstruktur.
  - Gunakan kolom opsional `team_description` pada `digital_projects` hanya untuk keterangan umum kolaborasi, bukan pengganti data anggota terstruktur.
- **Konsekuensi:** Menghindari inkonsistensi data tim antara teks bebas dan relasi anggota.

---

## ADR-007 — Penerapan Status Publikasi Hanya pada Entitas Konten Utama Independen
- **Status:** Disetujui (2026-12-30)
- **Konteks:** Perlu kejelasan tabel mana yang memiliki `status` (`draft`/`published`/`archived`) dan `published_at`.
- **Keputusan:**
  - Terapkan `status` dan `published_at` pada entitas konten utama yang dikelola dan ditampilkan secara independen.
  - Data relasi anak (seperti `research_members`, `service_members`, `publication_authors`, `digital_project_members`, `digital_project_media`, `article_tag`) mengikuti status induknya.
  - Hindari penambahan `status` dan `published_at` yang tidak diperlukan pada tabel relasi/pivot.
- **Konsekuensi:** Skema database lebih bersih dan tidak memunculkan status ganda yang saling bertentangan antara induk dan anak.

---

## ADR-008 — Rancangan Tabel `slug_redirects` untuk Phase 4
- **Status:** Disetujui (2026-12-30)
- **Konteks:** `02-SITEMAP.md` mensyaratkan redirect 301 bila slug berubah, namun belum ada rancangan tabel di `03-DATABASE-DESIGN.md`.
- **Keputusan:** Tambahkan rancangan tabel `slug_redirects` ke `03-DATABASE-DESIGN.md` untuk mencatat riwayat perubahan slug entitas publik. Implementasi migrasi, pencatatan, dan middleware/controller redirect 301 dijadwalkan pada **Phase 4**, bukan Phase 0.
- **Konsekuensi:** Phase 0–3 tetap fokus pada struktur inti tanpa kompleksitas prematur, sementara kompatibilitas SEO URL tetap terjamin pada Phase 4.

---

## ADR-009 — Kebijakan Database Development Lokal dan Production
- **Status:** Disetujui & Ditetapkan: **MySQL (8.0 / 8.4)** (2026-12-30)
- **Konteks:** Lingkungan lokal XAMPP saat ini menyediakan MariaDB 10.4.32 yang sudah melewati masa pemeliharaan (EOL).
- **Keputusan:**
  - **MySQL** (versi yang didukung Laravel 13, target production **MySQL 8.0 / 8.4**) ditetapkan sebagai database final aplikasi.
  - MariaDB 10.4.32 dari XAMPP **tidak** ditetapkan sebagai database production.
  - SQLite hanya boleh digunakan sementara untuk pengujian dasar/otomatis (`phpunit.xml` `:memory:`) bila dibutuhkan.
- **Konsekuensi:** Konfigurasi `.env.example` menargetkan `DB_CONNECTION=mysql`, seluruh migrasi memakai skema portabel kompatibel MySQL 8.x, dan `app:verify-production` memblokir penggunaan SQLite maupun MariaDB `< 10.6` di production.

---

## ADR-010 — Penguncian Stack dan Kebijakan Versi Dependency
- **Status:** Disetujui (2026-12-30)
- **Konteks:** Hasil audit teknologi memastikan kompatibilitas Laravel 13, PHP 8.6.1 lokal, Filament 5, Livewire 4, Tailwind CSS 4, Blade, dan Git.
- **Keputusan:**
  - Pertahankan stack: Laravel 13, PHP 8.6.1 (syarat minimum `^8.3`), Filament 5, Livewire 4, Tailwind CSS 4, Blade, Git.
  - Gunakan versi dependency terbaru yang kompatibel dan simpan versi aktual hasil resolusi di `composer.lock` dan `package-lock.json`.
  - Jangan memaksakan nomor patch versi yang belum diverifikasi pada constraint manual.
- **Konsekuensi:** Reproduksibilitas build terjaga lewat lockfile tanpa risiko constraint buatan yang gagal teresolusi saat instalasi.

---

## ADR-011 — Pemisahan Flag Unggulan Beranda (`featured`) dan Unggulan CV Ringkas (`featured_in_brief_cv`)
- **Status:** Disetujui (2027-01-01)
- **Konteks:** Aplikasi sudah memiliki kolom `featured` pada 8 tabel (`researches`, `community_services`, `funding_grants`, `publications`, `intellectual_properties`, `awards`, `digital_projects`, `articles`) yang digunakan untuk memprioritaskan tampilan Beranda. Rencana pengembangan membutuhkan kurasi **CV Ringkas** tanpa mengubah makna atau merusak pilihan konten Beranda yang sudah ada.
- **Keputusan:**
  - Pertahankan kolom `featured` yang sudah ada pada 8 tabel sebagai flag **Unggulan Beranda**. Jangan menambahkan kolom `featured` baru pada `editorial_experiences` maupun `certifications`.
  - Tambahkan kolom terpisah `featured_in_brief_cv` (`boolean`, default `false`, indexed) pada 11 tabel kegiatan yang relevan masuk CV Ringkas (`experiences`, `editorial_experiences`, `courses`, `teaching_activities`, `researches`, `community_services`, `funding_grants`, `publications`, `intellectual_properties`, `certifications`, `awards`).
  - Terapkan fallback otomatis ke N item `published` terbaru pada Beranda maupun CV Ringkas apabila belum ada item unggulan yang ditandai, sehingga data lama (`false` semua) tidak menyebabkan halaman kosong.
- **Konsekuensi:** Admin memiliki kontrol independen antara konten Beranda dan CV Ringkas melalui helper `FeaturedSchema`, tanpa duplikasi data bilingual (`content_translations` tidak terpengaruh).

---

## ADR-012 — Implementasi CV Ringkas & CV Lengkap Berbasis Query Parameter dan CSS A4 Print
- **Status:** Disetujui (2027-01-01)
- **Konteks:** Dibutuhkan dua varian CV (CV Ringkas dan CV Lengkap) dengan tetap mempertahankan rute `/id/curriculum-vitae`, `/en/curriculum-vitae`, dan perilaku download PDF statis `/cv` (`public_cv_path`).
- **Keputusan:**
  - Gunakan query parameter `?mode=brief` dan `?mode=full` pada rute `cv.show` (`/{locale}/curriculum-vitae`), dengan mode default dapat dikonfigurasi di `site_settings` (`default_cv_mode`, nilai awal `'full'` agar kompatibel 100% dengan 53 test existing).
  - Tetap gunakan mekanisme cetak/simpan PDF berbasis browser (`window.print()` + CSS `@page A4`) tanpa menambah library PDF generator server-side.
  - Pertahankan aturan anti-duplikasi pengajaran: `Course` hanya ditampilkan sebagai fallback bila `TeachingActivity` published kosong.
  - Pertahankan `/cv` (`CvController`) dan `Profile::public_cv_path` tanpa perubahan.
- **Konsekuensi:** Rute kanonik dan kontrak test existing tetap utuh, query string `?mode=` otomatis dipertahankan oleh language switcher bilingual, dan beban pemeliharaan dependensi tetap minimal.

---

## ADR-013 — Sumber Data Faktual dan Caching Statistik Aktivitas Akademik Beranda
- **Status:** Disetujui (2027-01-01)
- **Konteks:** Beranda akan menampilkan blok Statistik Aktivitas Akademik menggunakan data aktual dari database tanpa melanggar aturan privasi atau menurunkan performa.
- **Keputusan:**
  - Hitung seluruh 8 metrik secara terpusat di `AcademicStatsService` (termasuk **Sertifikasi & Pelatihan** sebagai metrik ke-8) dengan filter `profile_id` profil utama, `published()`, serta scope visibilitas khusus (`FundingGrant::awarded()` untuk Hibah, `DigitalProject::publiclyListed()` untuk Karya Digital).
  - Sediakan toggle `show_home_statistics` pada `site_settings` (default `true`).
  - Cache hasil hitungan per profil (`public.academic_stats.profile.{id}`, TTL 15 menit) dan lakukan invalidasi otomatis pada `saved`/`deleted` di `HasPublicationStatus` (termasuk saat `profile_id` berubah atau `Profile` diperbarui).
- **Konsekuensi:** Angka statistik selalu faktual, bebas kebocoran data draft/privat/proposal, dan berkinerja cepat.
