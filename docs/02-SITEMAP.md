# 02 — Sitemap Final

## Navigasi utama
1. Beranda `/`
2. Profil `/profil`
   - Pendidikan `/profil/pendidikan`
   - Pengalaman `/profil/pengalaman`
   - Jabatan Akademik `/profil/jabatan-akademik`
   - Keahlian `/profil/keahlian`
3. Tridarma
   - Pengajaran `/tridarma/pengajaran`
   - Penelitian `/tridarma/penelitian`
   - Detail penelitian `/tridarma/penelitian/{slug}`
   - Pengabdian `/tridarma/pengabdian`
   - Detail pengabdian `/tridarma/pengabdian/{slug}`
   - Hibah & Pendanaan `/tridarma/hibah`
   - Detail hibah `/tridarma/hibah/{slug}`
4. Publikasi `/publikasi`
   - Detail publikasi `/publikasi/{slug}`
5. Portofolio Profesional
   - Editor & Reviewer `/portofolio-profesional/editor-reviewer`
   - HKI `/portofolio-profesional/hki`
   - Sertifikasi `/sertifikasi`
   - Penghargaan `/penghargaan`
6. Karya Digital `/karya-digital`
   - Detail `/karya-digital/{slug}`
7. Artikel `/artikel`
   - Detail `/artikel/{slug}`
8. Kontak `/kontak`
9. CV `/cv`

Beranda: hero profil, bidang keahlian, ringkasan Tridarma, publikasi unggulan, hibah terpilih, portofolio profesional, Karya Digital, artikel terbaru, kontak, footer.

Aturan URL: slug lowercase unik; redirect 301 jika slug berubah; detail hanya Published; sitemap hanya halaman publik canonical.
