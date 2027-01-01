# DESIGN.md — Professional Academic Portfolio

**Versi:** 2.0  
**Produk:** Professional Academic Portfolio & CMS  
**Arah visual:** Contemporary Academic Editorial  
**Referensi utama:** `https://dominiklukes.net/`  
**Bahasa utama UI:** Bahasa Indonesia  
**Target:** mahasiswa, akademisi, peneliti, institusi, dan masyarakat  
**Implementasi:** Laravel Blade + Livewire + Tailwind CSS  
**Konteks:** website portofolio akademik pribadi, bukan portal institusi dan bukan dashboard SaaS.

Dokumen ini adalah sumber kebenaran visual untuk seluruh halaman publik. Baca dokumen ini sebelum membuat atau mengubah UI. Bila ada contoh desain, instruksi prompt, atau hasil generasi yang bertentangan dengan dokumen ini, ikuti DESIGN.md kecuali pemilik proyek menyetujui perubahan.

---

## 1. Arah dan karakter desain

### 1.1 Konsep
Gunakan pendekatan **Contemporary Academic Editorial**: karakter website peneliti, akademisi, dan penulis modern yang mengutamakan tipografi, keterbacaan, dan ruang kosong terstruktur di atas permukaan hangat yang tenang.

Website harus terasa:
- Profesional, kredibel, matang, dan tenang.
- Akademik tanpa terasa seperti portal kampus.
- Modern tanpa mengikuti tren visual sesaat.
- Personal tanpa menjadi blog kasual.
- Informatif dan mudah dipindai, terutama pada data publikasi, penelitian, hibah, HKI, dan karya digital.

### 1.2 Pengalaman yang ingin dibangun
Pengunjung harus dapat memahami dalam beberapa detik:
1. Siapa pemilik website dan afiliasi profesionalnya.
2. Bidang keahlian dan fokus akademiknya.
3. Apa saja aktivitas tridarma dan kontribusinya.
4. Publikasi, HKI, hibah, dan karya digital apa yang dapat ditelusuri.
5. Bagaimana menghubungi atau melihat profil akademik eksternal.

### 1.3 Bukan arah desain ini
Jangan membuat website tampak seperti:
- Template dashboard SaaS.
- Landing page startup dengan gradient hero dan ilustrasi abstrak.
- Tema blog generik.
- Website institusi yang mengklaim identitas resmi kampus.
- Kumpulan kartu dengan ikon dekoratif pada setiap bagian.

---

## 2. Design principles

1. **Content first:** isi akademik menjadi fokus; dekorasi tidak mengalahkan informasi.
2. **Clear hierarchy:** judul, metadata, ringkasan, dan tindakan memiliki urutan visual jelas.
3. **Evidence over claims:** tampilkan fakta yang diinput pemilik; jangan membuat statistik, penghargaan, indeksasi, atau angka pencapaian fiktif.
4. **Quiet confidence:** gunakan warna dan aksen secara terkendali.
5. **Editorial rhythm:** variasikan daftar, timeline, tabel metadata, dan kartu; jangan memakai satu pola kartu untuk semua konten.
6. **Accessible by default:** kontras, fokus keyboard, ukuran target sentuh, dan struktur heading harus benar.
7. **Responsive by design:** bukan sekadar mengecilkan desktop; susun ulang konten untuk ponsel.
8. **Consistent, not repetitive:** komponen konsisten, tetapi tiap halaman memakai pola presentasi yang sesuai jenis kontennya.

---

## 3. Color system

Gunakan warna berikut sebagai token resmi melalui CSS variables (`:root` untuk Light dan `[data-theme="dark"]` untuk Dark). Seluruh pemakaian warna harus melalui token/konfigurasi tema, bukan nilai acak yang tersebar di komponen.

### 3.1 Light Mode Palette (Default Warm Paper)
| Token | Hex | Peran |
|---|---|---|
| `canvas` | `#FAF8F3` | Latar utama halaman (*warm paper*) |
| `surface` | `#FFFFFF` | Permukaan panel fokus, kartu Karya Digital, input form |
| `surface-soft` | `#F3EFE6` | Soft warm neutral untuk footer dan panel sekunder |
| `ink` / `brand-950` | `#1F242B` | Teks heading (`h1-h4`) dan teks penekanan |
| `body` | `#2E343D` | Teks paragraf utama |
| `muted` | `#5C626B` | Metadata sekunder dan label form |
| `line` | `#DED8CC` | Border tipis `1px` dan divider editorial |
| `brand-700` | `#3E5FBA` | Primary Blue untuk tombol utama, focus ring, dan aksen interaktif |
| `brand-800` | `#2E4CA3` | Link editorial (hover ke `#111832` Dark Navy) |
| `brand-900` / `brand-950` | `#111832` | Dark Navy untuk hover tombol utama dan teks highlight aktif |
| `brand-100` | `#E9ECF6` | Active Highlight biru lembut untuk navigasi aktif & hover sekunder |
| `accent-700` | `#8A6A3B` | Aksen sekunder hangat (ochre) untuk afiliasi/eyebrow |
| `accent-100` | `#F5F0E5` | Latar sorotan editorial hangat |

### 3.2 Dark Mode Palette (Editorial Warm Slate)
| Token | Hex | Peran |
|---|---|---|
| `canvas` | `#15181E` | Latar utama gelap (*warm slate charcoal*) |
| `surface` | `#1C2028` | Permukaan kartu dan input form |
| `surface-soft` | `#232832` | Footer dan panel sekunder |
| `ink` | `#F2EFE9` | Teks heading (*warm off-white*) |
| `body` | `#D8D5CE` | Teks paragraf utama |
| `muted` | `#A4AAB4` | Metadata sekunder dan label form |
| `line` | `#313744` | Border tipis `1px` dan divider |
| `brand-700` | `#4E73D1` | Primary Blue dark mode untuk tombol utama (hover `#3958AE`) |
| `brand-800` | `#8FA8EA` | Link editorial dan teks aksen biru (hover `#B8C8F5`) |
| `brand-900` / `brand-950` | `#EEF1FA` | Teks kontras tinggi pada highlight aktif |
| `brand-100` | `#232B45` | Active Highlight gelap untuk navigasi aktif & hover sekunder |
| `accent-700` | `#D4AF7A` | Aksen ochre hangat untuk dark mode |
| `accent-100` | `#2B251B` | Latar sorotan hangat untuk dark mode |

### 3.3 Status colors
Gunakan hanya untuk status yang bermakna (memenuhi WCAG AA pada Light dan Dark):
- Success: `#1E6B4B` (Light) / `#6FD1A3` (Dark)
- Warning: `#8F570D` (Light) / `#E6B366` (Dark)
- Danger: `#9E2F2D` (Light) / `#F08E8C` (Dark)
- Neutral: `#4D545E` (Light) / `#B8BEC8` (Dark)

Jangan memakai warna status sebagai dekorasi. Pastikan setiap status tetap memiliki label teks; jangan mengandalkan warna saja.

### 3.4 Aturan penggunaan warna & Theme Switcher
- Warm paper (`#FAF8F3`) dan dark slate (`#15181E`) menjadi kanvas dominan.
- Muted blue (`#355C7D` / `#8BB6DC`) untuk link dan tindakan utama.
- Emas/ochre muted hanya sebagai aksen kecil.
- Hindari gradient sebagai latar utama.
- Theme switcher di sisi kanan header menyediakan 3 pilihan: **System** (default, mengikuti `prefers-color-scheme`), **Light**, dan **Dark**, disimpan di `localStorage` dan diterapkan sebelum render pertama untuk mencegah flash tema.

---

## 4. Typography

### 4.1 Font
- Heading, Page Title, Judul Publikasi, Judul Artikel, & Teks Editorial: **Newsreader** (fallback: `Georgia`, serif).
- Body UI, Navigasi, Tombol, Form, Metadata, Label, Badge, & Tabel: **Source Sans 3** (fallback: `system-ui`, `-apple-system`, sans-serif).
- Bila font eksternal tidak dapat dimuat atau hosting membatasi koneksi, gunakan fallback tanpa layout shift yang berarti.
- Hindari lebih dari dua keluarga font.

### 4.2 Skala tipografi desktop
| Token | Ukuran | Weight | Penggunaan |
|---|---:|---:|---|
| Display | 48–56 px | 700 | Judul utama hero |
| H1 | 38–44 px | 700 | Judul halaman |
| H2 | 28–32 px | 700 | Judul bagian |
| H3 | 21–24 px | 650/700 | Judul kartu/detail |
| H4 | 17–19 px | 600 | Subbagian |
| Body large | 18 px | 400 | Lead/intro |
| Body | 16 px | 400 | Paragraf |
| Small | 14 px | 400/500 | Metadata |
| Caption | 12–13 px | 400/500 | Keterangan tambahan |

### 4.3 Aturan tipografi
- Body text minimal 16 px pada desktop dan tidak turun di bawah 15 px pada ponsel untuk konten utama.
- Line-height paragraf sekitar 1.6–1.75.
- Lebar paragraf ideal 60–75 karakter.
- Heading tidak seluruhnya uppercase.
- Gunakan bold untuk hierarki, bukan untuk menebalkan banyak teks sekaligus.
- Metadata seperti tahun, jurnal, penerbit, dan platform harus mudah dipindai.

---

## 5. Layout, grid, dan spacing

### 5.1 Container
- Max-width konten utama: 1200 px.
- Lebar artikel panjang: 760–820 px.
- Padding horizontal desktop: 32–40 px.
- Tablet: 24 px.
- Mobile: 18–20 px.
- Konten harus tetap memiliki ruang napas; jangan membentangkan baris teks panjang memenuhi layar.

### 5.2 Grid
- Desktop: 12-column grid.
- Tablet: 8-column grid.
- Mobile: 4-column grid.
- Grid kartu karya digital dapat 3 kolom desktop, 2 kolom tablet, 1 kolom mobile.
- Daftar publikasi lebih cocok berupa list/editorial rows daripada grid kartu.

### 5.3 Spacing scale
Gunakan skala berbasis kelipatan 4/8:
`4, 8, 12, 16, 24, 32, 40, 48, 64, 80, 96 px`.

Jarak antarbagian halaman desktop umumnya 64–88 px; pada mobile 44–60 px. Jangan menggunakan spacing acak tanpa pola.

### 5.4 Shape dan elevation
- Radius input/button: 8–10 px.
- Radius panel/card: 10–14 px.
- Radius gambar: 8–12 px.
- Hindari pill shape untuk semua elemen.
- Shadow sangat halus dan hanya untuk elemen yang perlu terangkat. Gunakan border neutral sebagai pemisah utama.
- Jangan membungkus setiap blok teks ke dalam kartu.

---

## 6. Navigation and shell

### 6.1 Header publik
- Header horizontal, rapi, latar putih atau navy sesuai komposisi halaman.
- Identitas berupa nama pemilik atau wordmark teks; jangan membuat logo institusi palsu.
- Menu desktop: Beranda, Profil, Tridarma, Publikasi, Portofolio Profesional, Karya Digital, Artikel, Kontak.
- Menu yang banyak dapat memakai dropdown yang aksesibel.
- Header boleh sticky bila tidak menutupi konten dan tidak mengganggu layar ponsel.
- Ponsel memakai menu drawer/panel sederhana dengan kontrol keyboard dan label yang jelas.

### 6.2 Footer
Memuat:
- Nama pemilik dan ringkasan profesional singkat.
- Tautan navigasi utama.
- Tautan akademik/profesional yang telah diverifikasi.
- Email publik bila pemilik mengizinkan.
- Copyright dengan tahun dinamis.
Jangan menampilkan alamat pribadi atau nomor telepon privat.

### 6.3 Admin CMS
Admin memakai Filament dan fokus pada efisiensi input data. Jangan memaksakan tampilan frontend publik ke dalam panel admin. Gunakan pola native Filament secara konsisten, dengan brand color navy dan aksen secukupnya.

---

## 7. Page templates

### 7.1 Homepage
Urutan yang direkomendasikan:
1. Header.
2. Hero dua kolom: teks identitas di kiri, potret profesional di kanan.
3. Intro singkat tentang bidang keahlian.
4. Ringkasan Tridarma dengan angka hanya jika dihitung dari data nyata.
5. Publikasi pilihan dalam editorial list.
6. Penelitian/pengabdian/hibah pilihan.
7. Portofolio Profesional: editor/reviewer, HKI, sertifikasi.
8. Karya Digital unggulan.
9. Artikel terbaru.
10. Contact CTA dan footer.

Hero:
- Jangan memakai judul generik seperti “Welcome to My Website”.
- Gunakan nama, gelar, jabatan, afiliasi, dan satu kalimat positioning yang ringkas.
- CTA utama: “Lihat Profil” atau “Jelajahi Karya”.
- CTA sekunder dapat mengarah ke CV jika file sudah tersedia.
- Gunakan foto asli pemilik setelah disediakan; jangan menggantinya dengan foto AI atau stock yang seolah-olah pemilik.

### 7.2 Profil
- Intro/bio dengan tata letak yang nyaman dibaca.
- Pendidikan dan pengalaman memakai timeline atau list terstruktur.
- Jabatan akademik memakai periode/TMT yang jelas.
- Keahlian ditampilkan sebagai daftar topik, bukan awan tag dekoratif.
- CV memiliki tombol unduh ke `/cv` (endpoint unduh CV PDF publik) hanya jika file CV publik telah disediakan; file CV privat tidak pernah diakses melalui rute publik.

### 7.3 Tridarma
- Landing page ringkas dengan tiga area: Pengajaran, Penelitian, Pengabdian.
- Halaman penelitian/pengabdian berupa list dengan judul, tahun/periode, peran, mitra/sumber dana yang boleh ditampilkan, dan ringkasan.
- Halaman detail menggunakan struktur: ringkasan, periode, peran, anggota, sumber dana, luaran, galeri/bukti publik.
- Hibah & Pendanaan memiliki halaman agregat; gunakan filter jenis hibah, tahun, pemberi dana, dan status.
- Status proposal harus dibedakan jelas dari hibah yang telah diberikan.
- Dokumen kontrak dan laporan privat tidak ditampilkan.

### 7.4 Publikasi
- Default berupa editorial list, bukan kumpulan kartu besar.
- Setiap item menampilkan judul, daftar penulis, tahun, nama jurnal/penerbit, jenis, DOI/tautan.
- Tampilkan badge indeksasi hanya berdasarkan data yang dimasukkan dan diverifikasi.
- Filter: tipe publikasi, tahun, dan kata kunci.
- Detail publikasi menampilkan metadata bibliografis lengkap, abstrak bila boleh, dan tombol menuju sumber resmi.
- Urutan penulis harus sesuai metadata asli.

### 7.5 Portofolio Profesional
- Landing page `/portofolio-profesional` merangkum dan menautkan subhalaman Editor & Reviewer (`/portofolio-profesional/editor-reviewer`), HKI (`/portofolio-profesional/hki`), Sertifikasi & Pelatihan (`/portofolio-profesional/sertifikasi`), dan Penghargaan (`/portofolio-profesional/penghargaan`).
- Pengalaman editor/reviewer: tampilkan jurnal, penerbit, peran, periode, ISSN/tautan.
- HKI: tampilkan jenis, judul, nomor/status resmi, tanggal, pencipta/pemegang sesuai izin.
- Sertifikasi & pelatihan: tampilkan nama, `record_type` (certification/training/workshop/course/professional development), issuer, tanggal, masa berlaku bila relevan.
- Penghargaan: tampilkan nama penghargaan, pemberi, tahun, dan keterangan relevan.
- Jangan tampilkan bukti sensitif tanpa persetujuan.

### 7.6 Karya Digital
- Kartu/list proyek dengan screenshot nyata yang diunggah pemilik.
- Setiap item menampilkan nama, ringkasan, jenis aplikasi, platform, teknologi, peran, tahun.
- Tiga atribut status harus terpisah:
  - Visibilitas entri portofolio: Publik/Tidak terdaftar/Privat.
  - Deployment: Online Production/Staging/Local Only/Belum Deploy/Offline.
  - Akses: Publik/Login diperlukan/Terbatas/Internal.
- Tombol “Buka Aplikasi” hanya untuk URL publik yang sudah diverifikasi.
- Local-only project tetap bisa ditampilkan tanpa tombol live demo.
- Detail dapat menampilkan galeri screenshot, fitur, tech stack, kontribusi, tim, versi, dokumentasi, demo, dan tautan repository yang memang publik.
- Jangan menampilkan URL intranet, IP lokal, kredensial, repository privat, atau data klien/institusi.

### 7.7 Artikel
- Editorial layout dengan judul kuat, kategori, tanggal, ringkasan, dan gambar unggulan.
- Halaman artikel memakai lebar baca terbatas.
- Gunakan daftar isi untuk tulisan panjang bila bermanfaat.
- Gambar memiliki alt text.
- Jangan gunakan placeholder lorem ipsum pada konten final.

### 7.8 Kontak
- Untuk MVP, halaman kontak (`/kontak`) hanya menampilkan kanal profesional yang telah disetujui pemilik.
- Gunakan tautan eksternal ke profil akademik resmi bila telah diverifikasi.
- Tidak menyediakan contact form pada MVP.

---

## 8. Component patterns

### Buttons
- Primary: solid `brand-700`, teks putih.
- Secondary: outline/neutral.
- Tertiary: text link.
- Destructive hanya untuk tindakan admin yang berbahaya.
- Setiap tombol memiliki hover, focus-visible, active, disabled, dan loading state.

### Links
- Warna link harus terlihat berbeda dari teks biasa.
- External link diberi affordance yang jelas.
- Jangan mengandalkan warna saja untuk menandai tautan.

### Cards
Gunakan kartu hanya saat membantu membandingkan atau mengelompokkan konten:
- Karya Digital: card dengan image dan metadata.
- Publikasi: editorial row.
- Timeline pendidikan: timeline/list.
- Statistik: ringkasan sederhana, hanya dari data nyata.
Jangan memakai shadow card pada setiap bagian halaman.

### Badges
Gunakan badge kecil untuk status yang bermakna, misalnya Published, Online Production, Local Only, atau HKI Granted. Jangan memakai badge sebagai hiasan atau memberi badge pada semua metadata.

### Tables and metadata
- Tabel untuk data yang benar-benar komparatif.
- Mobile harus menyediakan alternatif list/card atau horizontal overflow yang terkendali.
- Label metadata konsisten.

### Forms
- Label selalu terlihat; jangan hanya mengandalkan placeholder.
- Helper text menjelaskan format atau privasi bila perlu.
- Error ditempatkan dekat field.
- Field sensitif diberi peringatan visibilitas.
- Tombol submit menampilkan loading dan mencegah double submit.

### Empty/loading/error states
- Empty state harus menjelaskan bahwa belum ada data, bukan berpura-pura sudah ada.
- Loading state sederhana dan tidak berlebihan.
- Error state memberi langkah yang dapat dilakukan.
- Jangan mengisi data contoh palsu di production.

---

## 9. Responsive behavior

### Breakpoint target
- Mobile: < 640 px.
- Tablet: 640–1023 px.
- Desktop: >= 1024 px.
Breakpoint dapat mengikuti konfigurasi Tailwind selama hasil visual memenuhi aturan ini.

### Mobile rules
- Navigasi berubah ke menu mobile yang jelas.
- Hero menjadi satu kolom; teks lebih dahulu, foto setelahnya atau di posisi yang menjaga hierarchy.
- Heading display diperkecil secara proporsional.
- Grid menjadi satu kolom bila ruang tidak cukup.
- Metadata panjang boleh wrap; jangan menyebabkan horizontal overflow.
- Tabel kompleks harus punya strategi mobile.
- Target sentuh sekitar 44×44 px.
- Hindari fixed elements yang menutupi konten.
- Uji setidaknya pada lebar 360 px, 390 px, 768 px, 1024 px, dan 1440 px.

---

## 10. Motion and interaction

- Animasi harus membantu orientasi atau feedback, bukan dekorasi.
- Gunakan transisi ringan sekitar 150–220 ms.
- Jangan menggunakan parallax, auto-playing carousel, scroll-jacking, atau animasi besar tanpa alasan.
- Hormati `prefers-reduced-motion`.
- Dropdown, drawer, accordion, dan modal harus dapat diakses keyboard.
- Hover tidak boleh menjadi satu-satunya cara memperoleh informasi.

---

## 11. Accessibility and quality

- Semantic HTML: header, nav, main, section, article, footer.
- Satu H1 utama per halaman.
- Urutan heading tidak melompat tanpa alasan.
- Kontras teks normal minimal WCAG AA.
- Semua gambar informatif memiliki alt text; dekoratif memakai alt kosong.
- Semua interaksi dapat diakses keyboard.
- Focus-visible harus jelas.
- Form memiliki label dan error announcement yang dapat diakses.
- Status tidak hanya dibedakan dengan warna.
- Periksa zoom 200% dan reflow layar kecil.
- Hindari teks terlalu kecil dan area klik yang sempit.

---

## 12. Content and authenticity rules

- Jangan membuat angka publikasi, jumlah sitasi, jumlah mahasiswa, statistik pengunjung, hibah, penghargaan, indeksasi, atau klaim prestasi yang belum ada di database.
- Jangan membuat identitas atau gelar akademik baru.
- Jangan membuat logo resmi institusi atau asosiasi.
- Jangan memakai foto stock/AI seolah-olah foto pemilik.
- Jangan menampilkan data penelitian, reviewer, kontrak, atau dokumen yang bersifat rahasia.
- Gunakan placeholder yang jelas pada environment development; hapus sebelum production.
- Tanggal, jabatan, status hibah/HKI, dan informasi aplikasi harus mengikuti data yang diverifikasi.

---

## 13. Anti-generic UI guardrails

Jangan:
- Menggunakan gradient ungu/biru generik pada hero.
- Menggunakan glassmorphism tanpa alasan.
- Membuat semua bagian menjadi card putih dengan shadow yang sama.
- Menyusun semua konten dalam grid tiga kolom secara default.
- Menampilkan ikon dekoratif pada setiap heading.
- Membuat angka statistik palsu.
- Memakai carousel otomatis untuk konten penting.
- Menggunakan animasi berlebihan.
- Menggunakan emoji sebagai ikon antarmuka.
- Membuat semua tombol berbentuk pill.
- Menambahkan elemen visual yang tidak memiliki fungsi atau makna.

Lakukan:
- Berikan layout khas pada hero, daftar publikasi, timeline, detail hibah, HKI, dan Karya Digital.
- Gunakan whitespace untuk menunjukkan hierarki.
- Pastikan komposisi seimbang, tipografi kuat, dan alignment rapi.
- Gunakan aset nyata yang tersedia dan relevan.
- Tinjau setiap halaman di mobile dan desktop sebelum dianggap selesai.

---

## 14. Design review checklist

Sebelum UI dinyatakan selesai, periksa:
- [ ] Apakah halaman sesuai arah Corporate Editorial?
- [ ] Apakah struktur konten langsung menjelaskan tujuan halaman?
- [ ] Apakah hierarki heading, paragraf, metadata, dan aksi jelas?
- [ ] Apakah komponen digunakan karena fungsinya, bukan dekorasi?
- [ ] Apakah palet dan typography mengikuti token dokumen?
- [ ] Apakah tampilan responsive pada ukuran target?
- [ ] Apakah fokus keyboard, kontras, dan label kontrol memadai?
- [ ] Apakah semua angka dan klaim berasal dari data nyata?
- [ ] Apakah tidak ada dokumen/URL privat yang tampil?
- [ ] Apakah halaman diperiksa dengan anti-slop UI skill dan lulus laporan PASS/FAIL yang diwajibkan tool?

## 15. Rule for Antigravity
Sebelum mengerjakan halaman publik:
1. Baca `DESIGN.md` di root proyek.
2. Baca spesifikasi sitemap dan PRD terkait.
3. Identifikasi page template dan component pattern yang sesuai.
4. Buat layout dengan data realistis dari seed development yang jelas ditandai sebagai contoh.
5. Jalankan pemeriksaan responsive dan accessibility.
6. Jalankan anti-slop UI skill dan selesaikan temuan yang relevan.
7. Laporkan halaman/komponen yang dibuat, ukuran layar yang diuji, dan hasil pemeriksaan.

Jangan mengubah design tokens atau arah desain tanpa memperbarui dokumen ini dan mencatat alasan perubahan.
