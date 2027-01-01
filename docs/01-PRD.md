# 01 — PRD (ringkasan baseline v1.2)

Academic Portfolio CMS adalah website portofolio akademik pribadi dengan CMS. Tujuannya membangun identitas profesional, menampilkan profil, Tridarma, hibah, publikasi, pengalaman editorial/reviewer, HKI, sertifikasi, penghargaan, Karya Digital, dan artikel.

Pengguna: mahasiswa, akademisi, peneliti, institusi, masyarakat, administrator.

## MVP
- Profil, pendidikan, pengalaman, jabatan akademik, keahlian, serta unduh CV PDF publik (`/cv`).
- Pengajaran, penelitian, pengabdian, hibah (termasuk landing page `/tridarma`).
- Publikasi dan penulis (dengan filter dan pencarian per halaman).
- Portofolio Profesional (landing page `/portofolio-profesional`):
  - Editor/reviewer jurnal.
  - HKI.
  - Sertifikasi & pelatihan (disimpan terpadu dalam `certifications` dengan pembeda `record_type`).
  - Penghargaan.
- Karya Digital (web/mobile/desktop/apps/tools/prototype, dengan filter dan pencarian per halaman jika diperlukan).
- Artikel, kategori, tag (dengan filter dan pencarian per halaman).
- Kontak yang menampilkan kanal profesional yang disetujui pemilik (tanpa contact form di MVP).
- Media, CMS status `draft`/`published`/`archived` pada entitas konten utama independen (data relasi anak mengikuti status induk).
- SEO dasar, responsive, keamanan file privat, backup.

Di luar MVP: SIAKAD, login mahasiswa, LMS, pengajuan jabatan fungsional, sinkronisasi otomatis SISTER/SINTA/Scholar, multi-tenant, contact form (`contact_messages`), dan RSS/Atom feeds. Global search (`/{locale}/cari`) diaktifkan sebagai fitur pasca-MVP yang disetujui pemilik.

Kebutuhan nonfungsional: secure-by-default, server-side validation, authorization, SEO, responsive, accessible, performant, tested, documented. Draft/Archived tidak boleh muncul ke publik (rute publik, filter/pencarian per halaman, maupun sitemap). File sensitif (termasuk CV privat) menggunakan private storage dan tidak pernah dapat diakses melalui endpoint publik.

Untuk field, keputusan arsitektur, dan kriteria detail, ikuti `03-DATABASE-DESIGN.md`, `04-ARCHITECTURE.md`, `06-ROADMAP-ACCEPTANCE.md`, dan `07-ADR.md`.
