# 03 — Database Design (ringkasan)

Gunakan relational database dan Eloquent ORM. Semua relasi memakai foreign key. File di filesystem/object storage, bukan BLOB. Tahun/tanggal kegiatan terpisah dari waktu pencatatan.

Tabel:
- Akun/config: `users`, `site_settings`, `social_links`
- Profil: `profiles`, `educations`, `experiences`, `academic_positions`, `expertises`
- Pengajaran: `courses`, `teaching_activities`
- Tridarma: `researches`, `research_members`, `community_services`, `service_members`
- Hibah: `funding_grants`
- Publikasi: `authors`, `publications`, `publication_authors`
- Profesional: `editorial_experiences`, `intellectual_properties`, `certifications`, `awards`
- Karya Digital: `digital_projects`, `digital_project_members`, `digital_project_media`
- Artikel: `categories`, `tags`, `articles`, `article_tag`
- Media: `media`
- SEO / URL History (rancangan Phase 4): `slug_redirects`

Catatan MVP: tidak ada tabel `contact_messages` pada MVP karena halaman kontak hanya menampilkan kanal profesional terverifikasi (`profiles` / `site_settings` / `social_links`).

## Profil & CV publik
Simpan referensi CV PDF publik terpisah dari berkas CV atau dokumen internal privat (disk publik vs private disk). Endpoint `/cv` hanya melayani file CV PDF publik dan tidak pernah mengakses private disk.

## Funding grants
Simpan profile, title, slug, grant_type (research/community_service), funding agency, scheme, award year, role, proposal/award/start/end dates, amount optional, show_amount_publicly, grant_status, outputs, private contract reference/file, research_id/community_service_id, content status, published_at.

Bedakan proposal submitted dari awarded. Kontrak dan dana tidak dipublikasikan secara default.

## Editorial experiences
Simpan journal, publisher, role (editor/chief_editor/section_editor/editorial_board/reviewer), ISSN, journal URL, period, description, optional evidence, status, published_at. Jangan simpan manuskrip atau isi peer-review rahasia.

## Intellectual properties
Simpan title, slug, ip_type, application/certificate number, application/grant date, legal_status sesuai jenis HKI, creator, rights holder, contribution, official URL, certificate media, content status, published_at.

## Certifications & trainings
Gunakan satu tabel `certifications` untuk seluruh sertifikasi dan pengembangan profesional. Tambahkan kolom `record_type` (`certification`, `training`, `workshop`, `course`, `professional_development`), lalu simpan title, issuer, credential_number/url optional, issue_date, expiry_date optional, description optional, evidence media optional, status, published_at.

## Digital projects
Simpan title, slug, project_type, summary, description, role, `team_description` (opsional, untuk keterangan umum kolaborasi — bukan pengganti data anggota), dates, version, platforms JSON, technology_stack JSON, development_status, deployment_environment, access_mode, portfolio_visibility, app/demo/repository/documentation URLs, featured media, featured flag, status, published_at.

Tiga konsep digital project wajib terpisah:
- `portfolio_visibility`: public/unlisted/private.
- `deployment_environment`: production_online/staging_online/local_only/not_deployed/offline.
- `access_mode`: public/login_required/restricted/internal.

Pertahankan `digital_project_members` sebagai sumber data anggota tim terstruktur dan `digital_project_media` untuk galeri media proyek.

## Slug redirects (Phase 4)
Rancang tabel `slug_redirects` untuk mencatat perubahan slug entitas publik agar rute lama dapat diarahkan dengan HTTP 301 ke URL canonical terbaru (misal `redirectable_type`, `redirectable_id`, `old_slug`, `new_slug`, `old_path`, `new_path`, `status_code` = 301, `created_at`). Implementasi migrasi dan mekanisme redirect dikerjakan pada Phase 4, bukan Phase 0.

## Status publikasi konten
- Terapkan kolom `status` (`draft`/`published`/`archived`) dan `published_at` pada entitas konten utama yang dikelola dan ditampilkan secara independen (seperti `researches`, `community_services`, `funding_grants`, `publications`, `editorial_experiences`, `intellectual_properties`, `certifications`, `awards`, `digital_projects`, `articles`, serta entitas profil/pengajaran independen bila diperlukan).
- Data relasi anak dan tabel pivot (`research_members`, `service_members`, `publication_authors`, `digital_project_members`, `digital_project_media`, `article_tag`, serta tabel referensi/utilitas seperti `authors`, `categories`, `tags`, `slug_redirects`) mengikuti status induknya dan tidak diberi `status`/`published_at` yang tidak diperlukan.
- Entitas Published hanya tampil ke publik bila `published_at <= now()`. Gunakan private disk untuk SK, kontrak, CV privat, dan dokumen internal.

## Kebijakan migrasi & pemilihan database
Jangan membuat migration database pada Phase 0. Database development dan production final akan diputuskan sebelum Phase 2; MariaDB 10.4.32 (XAMPP) tidak ditetapkan untuk production, dan SQLite hanya boleh dipakai sementara untuk pengujian dasar bila dibutuhkan.
