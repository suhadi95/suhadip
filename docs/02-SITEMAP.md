# 02 — Sitemap Final

## Navigasi utama
1. Beranda `/`
2. Profil `/profil`
   - Pendidikan `/profil/pendidikan`
   - Pengalaman `/profil/pengalaman`
   - Jabatan Akademik `/profil/jabatan-akademik`
   - Keahlian `/profil/keahlian`
3. Tridarma `/tridarma`
   - Pengajaran `/tridarma/pengajaran`
   - Penelitian `/tridarma/penelitian`
   - Detail penelitian `/tridarma/penelitian/{slug}`
   - Pengabdian `/tridarma/pengabdian`
   - Detail pengabdian `/tridarma/pengabdian/{slug}`
   - Hibah & Pendanaan `/tridarma/hibah`
   - Detail hibah `/tridarma/hibah/{slug}`
4. Publikasi `/publikasi`
   - Detail publikasi `/publikasi/{slug}`
5. Portofolio Profesional `/portofolio-profesional`
   - Editor & Reviewer `/portofolio-profesional/editor-reviewer`
   - HKI `/portofolio-profesional/hki`
   - Sertifikasi & Pelatihan `/portofolio-profesional/sertifikasi`
   - Penghargaan `/portofolio-profesional/penghargaan`
6. Karya Digital `/karya-digital`
   - Detail `/karya-digital/{slug}`
7. Artikel `/artikel`
   - Detail `/artikel/{slug}`
8. Kontak `/kontak` (hanya kanal profesional yang disetujui pemilik; tanpa contact form di MVP)
9. CV `/cv` (endpoint unduh CV PDF publik; menampilkan respons yang sesuai jika file belum tersedia, bukan server error; file CV privat tidak boleh diakses)

Beranda: hero profil, bidang keahlian, ringkasan Tridarma, publikasi unggulan, penelitian/pengabdian/hibah terpilih, portofolio profesional, Karya Digital, artikel terbaru, kontak, footer.

Pencarian & feeds: filter dan pencarian tersedia per halaman pada Publikasi, Artikel, dan Karya Digital (serta filter Hibah), ditambah halaman global search pasca-MVP di `/{locale}/cari`; belum ada RSS/Atom feeds.

Aturan URL: slug lowercase unik; redirect 301 jika slug berubah (menggunakan `slug_redirects`, diimplementasikan pada Phase 4); detail hanya Published (`published_at <= now()`); Draft dan Archived tidak pernah tampil di halaman publik maupun filter/pencarian; sitemap hanya halaman publik canonical.
