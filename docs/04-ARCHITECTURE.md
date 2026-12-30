# 04 — System Architecture

Stack: Laravel 13, PHP 8.3+ (terverifikasi lokal PHP 8.6.1), Filament 5, Livewire 4, Blade, Tailwind CSS 4.x, MySQL (target production MySQL 8.0/8.4), Vite, Git. Gunakan versi dependency terbaru yang kompatibel dan simpan versi aktual pada `composer.lock` / `package-lock.json` tanpa memaksakan nomor patch yang belum diverifikasi.

Kebijakan database:
- Database final proyek ditetapkan menggunakan **MySQL** (target production MySQL 8.0/8.4 yang didukung Laravel 13).
- MariaDB 10.4.32 (XAMPP lokal) tidak ditetapkan sebagai database production karena sudah tidak mendapatkan pemeliharaan (EOL).
- SQLite hanya digunakan untuk pengujian otomatis sementara (`phpunit.xml` `:memory:`).

Satu aplikasi Laravel:
- Public website: Blade, named routes, controllers/query services, server-rendered HTML.
- CMS: Filament pada `/admin`.
- Eloquent/database digunakan bersama.
Tidak perlu SPA/API terpisah untuk MVP.

Batasan cakupan MVP:
- Pencarian & filter dilakukan per halaman pada Publikasi, Artikel, dan Karya Digital (tanpa global search dan tanpa RSS/Atom feeds pada MVP).
- Halaman Kontak (`/kontak`) hanya menampilkan kanal profesional yang disetujui pemilik (tanpa contact form pada MVP).
- Endpoint `/cv` melayani unduh CV PDF publik saja (mengembalikan respons yang sesuai bila belum tersedia, bukan server error; file CV privat tidak pernah dapat diakses).

Gunakan Laravel MVC, Eloquent, Filament Resources, Blade components, Livewire bila dibutuhkan, Policies, validasi server-side, pagination, eager loading, transactions untuk multi-step writes. Hindari abstraksi berlebihan dan dependency tidak perlu.

Keamanan: registrasi publik off; autentikasi/otorisasi admin; rate limit login; validasi upload; escape/sanitasi konten; dokumen privat di private disk; HTTPS; APP_DEBUG=false; backup/restore; jangan expose secret, URL intranet, IP lokal, repository privat, kontrak, dokumen internal.

SEO/performa: meta, canonical, Open Graph, XML sitemap publik saja (tanpa Draft/Archived), `robots.txt`, redirect 301 perubahan slug via `slug_redirects` (Phase 4), structured data faktual, optimasi gambar, cache production secara aman.

Deployment: web root `public/`; staging; migrasi aman; backup; hanya deploy setelah persetujuan pemilik. Lihat `07-ADR.md` untuk catatan keputusan arsitektur.
