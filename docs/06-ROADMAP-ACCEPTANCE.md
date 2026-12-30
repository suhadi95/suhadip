# 06 — Roadmap and Acceptance Criteria

## Phase 0 — Repository/environment
Git, Laravel skeleton, `.env.example`, docs, root AGENTS.md. Verify runtime and compatibility.

## Phase 1 — Foundation/auth
Laravel setup, Filament admin, admin-only authentication, base layouts. Test protected `/admin`, login/logout, public registration disabled.

## Phase 2 — Database/CMS
Profil, pendidikan, pengalaman, jabatan, keahlian, pengajaran, penelitian, pengabdian, hibah, publikasi/authors, editorial, HKI, sertifikasi, awards, digital projects, articles, categories, tags, media, settings. Test migrations, relationships, CRUD, validation, privacy.

## Phase 3 — Public UI
Build Corporate Editorial design system from DESIGN.md. Implement header/footer, homepage, profile, tridarma/grants, publications, professional portfolio, digital works, articles, contact. Test published visibility, slug, 404, responsive.

## Phase 4 — SEO and quality
Metadata, canonical, sitemap, robots, Open Graph, structured data, image/query optimization. Sitemap must exclude private/draft/archive.

## Phase 5 — Security/deployment
Staging, HTTPS, production config, backup/restore, monitoring. Verify private file authorization, uploads, APP_DEBUG=false. Production deploy requires owner approval.

## Definition of Done
Requirements met, authorization/validation present, tests run and pass, responsive UI checked, design reviewed with DESIGN.md and relevant anti-slop skills, no secrets, docs updated, diff reviewed, no false claims of verification.
