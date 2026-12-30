# Academic Portfolio CMS — Specification Package v1.2

**Identity:** Professional Academic  
**Visual direction:** Corporate Editorial  
**Stack:** Laravel 13, Filament 5, Livewire 4, Blade, Tailwind CSS 4, MySQL  
**AI developer:** Google Antigravity  
**UI quality filter:** anti-slop (`miqdadbadjuber/anti-slop`)

## Package contents
- `DESIGN.md` — root-level visual source of truth; keep at repository root.
- `AGENTS.md` — root-level coding-agent rules.
- `docs/01-PRD.md` — product requirements.
- `docs/02-SITEMAP.md` — sitemap and URLs.
- `docs/03-DATABASE-DESIGN.md` — schema and relationships.
- `docs/04-ARCHITECTURE.md` — technical architecture.
- `docs/05-ANTIGRAVITY-GUIDELINES.md` — Antigravity prompts and workflow.
- `docs/06-ROADMAP-ACCEPTANCE.md` — implementation phases and acceptance criteria.

## Recommended placement
Copy `DESIGN.md`, `AGENTS.md`, and `docs/` into the root of the application repository. Do not put the only copy of `DESIGN.md` under a nested folder; keeping it at the project root makes the visual direction unambiguous for the anti-slop UI skill.

## Install anti-slop for Antigravity
The anti-slop repository README currently documents this Antigravity plugin command:

```bash
agy plugin install https://github.com/miqdadbadjuber/anti-slop
```

Start a new Antigravity session after installation so the skills load. Use the anti-slop core together with `antislop-ui` for UI work. Use copywriting, accessibility/human, and mobile-layout skills when those concerns are part of the task.

## Working sequence
1. Place these files in the repository.
2. Install anti-slop in Antigravity.
3. Ask Antigravity to read `AGENTS.md`, `DESIGN.md`, and all `docs/` specifications.
4. Ask for an architecture/environment review before code.
5. Implement one phase at a time; test and review before proceeding.

Domain, logo, photography, and verified academic records have not been supplied. Do not invent them.
