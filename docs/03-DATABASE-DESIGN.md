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

## Funding grants
Simpan profile, title, slug, grant_type (research/community_service), funding agency, scheme, award year, role, proposal/award/start/end dates, amount optional, show_amount_publicly, grant_status, outputs, private contract reference/file, research_id/community_service_id, content status, published_at.

Bedakan proposal submitted dari awarded. Kontrak dan dana tidak dipublikasikan secara default.

## Editorial experiences
Simpan journal, publisher, role (editor/chief_editor/section_editor/editorial_board/reviewer), ISSN, journal URL, period, description, optional evidence. Jangan simpan manuskrip atau isi peer-review rahasia.

## Intellectual properties
Simpan title, slug, ip_type, application/certificate number, application/grant date, legal_status sesuai jenis HKI, creator, rights holder, contribution, official URL, certificate media, content status.

## Digital projects
Simpan title, slug, project_type, summary, description, role, team, dates, version, platforms JSON, technology_stack JSON, development_status, deployment_environment, access_mode, portfolio_visibility, app/demo/repository/documentation URLs, featured media, featured flag, status, published_at.

Tiga konsep digital project wajib terpisah:
- `portfolio_visibility`: public/unlisted/private.
- `deployment_environment`: production_online/staging_online/local_only/not_deployed/offline.
- `access_mode`: public/login_required/restricted/internal.

Tambahkan `digital_project_members` dan `digital_project_media` untuk anggota dan galeri.

Tabel lain dan relasi mengikuti rancangan skema baseline proyek. Status konten: draft/published/archived; Published hanya tampil bila published_at telah tercapai. Gunakan private disk untuk SK, kontrak, dan dokumen internal.
