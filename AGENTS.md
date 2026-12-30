# Academic Portfolio CMS — Workspace Rules

Before any implementation, read this file, README.md, all files under `docs/`, and the root `DESIGN.md` before UI work.

## Approved stack
Laravel 13, PHP 8.3+, Filament 5, Livewire 4, Blade, Tailwind CSS 4.x, and a MySQL version supported by Laravel 13. Verify current package compatibility before installing dependencies.

## Architecture
- One Laravel application: public Blade website + Filament admin at `/admin`.
- No separate SPA/API/microservices/React/Vue/Next.js unless the owner approves a documented change.
- Use Eloquent, Filament Resources, Blade components, Livewire only when useful, Policies, and server-side validation.
- Avoid unnecessary abstractions and dependencies.

## Product constraints
- This is a personal academic portfolio, not a university information system.
- No student accounts, grading, attendance, LMS, or promotion workflow in MVP.
- Public content must be Published and `published_at <= now()`.
- Draft and Archived content must never appear in public routes, search, feeds, or sitemap.

## Privacy and accuracy
- Sensitive files use private storage and authorized routes.
- Never expose `.env`, credentials, private contact data, internal IP/intranet, private repositories, confidential peer-review information, or private grant contracts.
- Do not invent data, achievements, awards, publication counts, application status, affiliations, or institutional assets.
- Grants are Tridarma funding; distinguish proposals from awarded grants.
- HKI status must reflect actual legal process and IP type.

## Karya Digital
- Keep `portfolio_visibility`, `deployment_environment`, `access_mode`, and content publication status separate.
- A local-only app can be shown without a demo URL.
- Never infer online status merely because a URL exists.
- Do not expose internal URLs, IPs, credentials, or private repositories.

## UI rules
- Read root `DESIGN.md` before any public UI work.
- Follow its tokens, typography, layout patterns, responsiveness, accessibility, and page-specific guidance.
- Use anti-slop core and the UI skill when building/editing UI; load relevant copywriting, accessibility, and mobile skills when tasks require them.
- Do not use generic gradients, glassmorphism, repetitive cards, fake statistics, decorative icons, or unneeded animations.
- Run design review and report PASS/FAIL findings.

## Coding standards
- Follow Laravel conventions and PSR-12.
- Use named routes, eager loading, pagination, and transactions where appropriate.
- Add indexes and foreign keys.
- Keep migrations reversible where practical.
- Do not edit vendor/generated files.
- Never hardcode domain, secrets, or unverified personal data.

## Workflow
1. Read relevant docs and inspect repository/environment.
2. Verify PHP, Composer, Node, Laravel, Filament, Livewire, and database compatibility.
3. Plan and list expected file changes before large work.
4. Implement one approved phase at a time.
5. Add/update tests; run and report exact commands and results.
6. Review diff and update documentation.
7. Ask before destructive migrations, architecture changes, or production deployment.
8. Never claim tests or deployment succeeded unless verified.
