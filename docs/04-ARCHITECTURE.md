# 04 — System Architecture

Stack: Laravel 13, PHP 8.3+, Filament 5, Livewire 4, Blade, Tailwind CSS 4.x, MySQL versi kompatibel, Vite, Git.

Satu aplikasi Laravel:
- Public website: Blade, named routes, controllers/query services, server-rendered HTML.
- CMS: Filament pada `/admin`.
- Eloquent/database digunakan bersama.
Tidak perlu SPA/API terpisah untuk MVP.

Gunakan Laravel MVC, Eloquent, Filament Resources, Blade components, Livewire bila dibutuhkan, Policies, validasi server-side, pagination, eager loading, transactions untuk multi-step writes. Hindari abstraksi berlebihan dan dependency tidak perlu.

Keamanan: registrasi publik off; autentikasi/otorisasi admin; rate limit login; validasi upload; escape/sanitasi konten; dokumen privat di private disk; HTTPS; APP_DEBUG=false; backup/restore; jangan expose secret, URL intranet, IP lokal, repository privat, kontrak, dokumen internal.

SEO/performa: meta, canonical, Open Graph, XML sitemap publik saja, robots.txt, structured data faktual, optimasi gambar, cache production secara aman.

Deployment: web root `public/`; staging; migrasi aman; backup; hanya deploy setelah persetujuan pemilik.
