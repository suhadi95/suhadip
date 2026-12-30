# 06 — Roadmap and Acceptance Criteria

## Phase 0 — Repository/environment
Git, Laravel 13 skeleton (tanpa menimpa dokumen spesifikasi), `.env.example`, docs, root `AGENTS.md`. Verifikasi runtime & kompatibilitas; kunci versi aktual di `composer.lock`/`package-lock.json`. Jangan membuat migration database dan jangan mengupgrade database lokal pada Phase 0.

## Phase 1 — Foundation/auth
Laravel setup, Filament 5 admin, admin-only authentication, base layouts (Tailwind CSS 4). Test protected `/admin`, login/logout, public registration disabled. Pengujian dasar sementara dapat memakai SQLite bila dibutuhkan.

## Phase 2 — Database/CMS
Tetapkan database development dan production final sebelum memulai migrasi Phase 2 (MariaDB 10.4.32 XAMPP tidak dipakai untuk production). Implementasikan skema & CMS: profil, pendidikan, pengalaman, jabatan, keahlian, pengajaran, penelitian, pengabdian, hibah, publikasi/authors, editorial, HKI, `certifications` (dengan `record_type`), awards, `digital_projects` (dengan `team_description` & `digital_project_members`), articles, categories, tags, media (pemisahan disk publik CV & private disk), dan settings. Tanpa tabel `contact_messages`. Status publikasi (`draft`/`published`/`archived` + `published_at`) hanya pada entitas konten utama independen; data relasi anak mengikuti induk. Test migrations, relationships, CRUD, validation, privacy.

## Phase 3 — Public UI
Build Corporate Editorial design system from root `DESIGN.md`. Implement header/footer, homepage, profile, `/tridarma` + subhalaman tridarma/hibah, publications (filter & pencarian per halaman), `/portofolio-profesional` + subhalaman seragam (`/editor-reviewer`, `/hki`, `/sertifikasi`, `/penghargaan`), digital works (filter per halaman jika diperlukan), articles (filter & pencarian per halaman), `/kontak` (kanal profesional tanpa form), dan `/cv` (unduh CV PDF publik dengan respons aman non-500 bila file belum tersedia). Tanpa global search dan tanpa RSS/Atom feeds. Test published visibility, slug, 404, responsive.

## Phase 4 — SEO and quality
Metadata, canonical, sitemap XML publik, robots, Open Graph, structured data, implementasi tabel & mekanisme `slug_redirects` (redirect 301 perubahan slug), image/query optimization. Sitemap must exclude private/draft/archive.

## Phase 5 — Security/deployment
Staging, HTTPS, production config (database production final terkelola/didukung, bukan MariaDB 10.4.32 XAMPP), backup/restore, monitoring. Verify private file authorization, uploads, `APP_DEBUG=false`. Production deploy requires owner approval.

## Definition of Done
Requirements met, authorization/validation present, tests run and pass, responsive UI checked, design reviewed with root `DESIGN.md` and relevant anti-slop skills, no secrets, docs updated (termasuk `07-ADR.md`), diff reviewed, no false claims of verification.
