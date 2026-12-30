# 05 — Antigravity Guidelines

## Root `AGENTS.md` template

```text
# Academic Portfolio CMS — Workspace Rules

Before any implementation, read README.md, every specification in docs/, and the root DESIGN.md before UI work.

Stack: Laravel 13, PHP 8.3+ (terverifikasi lokal PHP 8.6.1), Filament 5, Livewire 4, Blade, Tailwind CSS 4.x, Relational DB (final dev/prod DB decided before Phase 2; MariaDB 10.4.32 XAMPP not for production; SQLite only temporary for basic tests). Lock actual dependency versions in composer.lock/package-lock.json without forcing unverified patch numbers.

Architecture:
- One Laravel app: public Blade website + Filament admin at /admin.
- No separate SPA/API/microservices/React/Vue/Next.js unless owner approves.
- Use Eloquent, Filament Resources, Blade components, Livewire only when useful, Policies, server-side validation.
- Avoid unnecessary abstractions and dependencies.

Product:
- Personal academic portfolio, not SIAKAD.
- No student accounts, grading, attendance, LMS, promotion workflow, contact form, global search, or RSS/Atom feeds in MVP (use per-page filter/search where needed).
- Public content on main independent entities must be Published and published_at <= now; child relations follow parent status.
- Draft/Archived never appear publicly, in per-page search/filters, or in sitemap.
- /cv serves only public PDF CV downloads with a graceful non-500 response when unavailable.

Privacy:
- Sensitive files use private storage and authorized routes.
- Never expose .env, credentials, private contact data, internal IP/intranet, private repositories, confidential peer-review information, or private grant contracts.
- Do not invent data, achievements, awards, publication counts, application status, or affiliations.

Data:
- Grants are Tridarma funding; distinguish proposal from awarded.
- HKI status must reflect actual legal process and IP type.
- Digital project portfolio_visibility, deployment_environment, access_mode, and content publication status must stay distinct.
- A local-only app can be shown without a demo URL. Never infer online status only from a URL.

UI:
- Read root DESIGN.md before any public UI changes.
- Follow Corporate Editorial design tokens, typography, layout, responsive, accessibility, and page patterns.
- Use anti-slop UI/copy/human/mobile skills when relevant.
- Do not use generic gradients, glassmorphism, repetitive cards, fake stats, decorative icons, or unneeded animations.
- Run design review and report PASS/FAIL findings.

Workflow:
1. Read relevant docs and inspect repository/environment.
2. Verify PHP/Composer/Node/Laravel/Filament/Livewire compatibility.
3. Plan and list expected file changes before large work.
4. Implement one approved phase at a time.
5. Add/update tests; run and report exact commands and outputs.
6. Review diff and update docs.
7. Ask before destructive migrations, architecture change, or production deployment.
8. Never claim tests/deployment succeeded unless verified.
```

## Plugin anti-slop
Repository: https://github.com/miqdadbadjuber/anti-slop

Untuk Antigravity, README repository saat ini mencantumkan:
`agy plugin install https://github.com/miqdadbadjuber/anti-slop`

Gunakan petunjuk resmi repository untuk update/uninstall. Mulai sesi baru setelah instalasi agar skills dimuat. Untuk UI gunakan skill anti-slop UI; gunakan skill copywriting, human/accessibility, dan layoutmobile bila tugas relevan.

## Prompt awal
```text
Read AGENTS.md, README.md, root DESIGN.md, and all files under docs/.
Inspect repository and environment. Verify PHP, Composer, Node, Laravel, Filament, Livewire, and database compatibility.
Do not code yet. Produce architecture confirmation, phased plan, migration order, dependencies, test strategy, and risks.
Do not invent domain or personal/academic records. Do not change approved architecture.
Wait for approval before Phase 1.
```

## Prompt UI
```text
Implement the approved UI page only.
Read root DESIGN.md and relevant sitemap/PRD sections first.
Use the page template, design tokens, components, responsive rules, and accessibility standards defined in DESIGN.md.
Use real supplied assets or clearly marked development placeholders. Do not invent stats or claims.
Run anti-slop UI checks and review at mobile/tablet/desktop widths.
Report files changed, screens tested, accessibility checks, anti-slop PASS/FAIL, and remaining issues.
Do not mark complete while blocking issues remain.
```
