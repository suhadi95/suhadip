# Proposal Redesign Visual: Contemporary Academic Editorial

**Dokumen:** `docs/DESIGN-REDESIGN-PROPOSAL.md`  
**Status:** Proposal (Tahap Discovery & Planning, belum diimplementasikan)  
**Referensi Desain Utama:** `https://dominiklukes.net/`  
**Arah Desain:** Contemporary Academic Editorial  
**Batasan:** Redesign hanya mencakup lapisan presentasi visual (CSS, token desain, layout Blade, komponen UI publik, dan interaksi JS ringan). Seluruh struktur database, migration, model, controller, route, autentikasi, Filament CMS, alur publikasi, fitur Karya Digital, dan mekanisme `/cv` dipertahankan sepenuhnya.

---

## 1. Design Reference Analysis (`https://dominiklukes.net/`)

Analisis ini disusun berdasarkan inspeksi langsung terhadap stylesheet Astro yang disajikan oleh `https://dominiklukes.net/` (`BaseLayout.B6oAeLEg.css`, `front.D4KxiU-x.css`, `bands.DsL8-9DJ.css`, `topics.BrPRaAOn.css`, `writing.DHPLgVgY.css`, `research.CPBHO0kC.css`, `record.tPxK8W4i.css`), struktur DOM aktual, serta tampilan light dan dark mode.

### 1.1 Karakter Visual Umum
1. **Editorial restraint yang kuat:** Situs menggunakan latar kertas hangat (*warm paper cream*, `hsl(42 45% 98%)` pada light mode) yang dipadukan dengan tipografi serif penuh (`Lora`) sehingga terasa seperti jurnal akademik atau esai panjang, bukan produk SaaS.
2. **Permukaan datar tanpa shadow berlebih:** Lapisan editorial secara eksplisit menonaktifkan `box-shadow` (`box-shadow: none !important`) pada kartu, header, tombol, dan potret. Pemisahan antarbagian mengandalkan garis tipis `1px solid` (`hsl(215 22% 82%)`) dan kontras permukaan lembut (`--soft-bg`: `hsl(208 55% 96%)`). Shadow hanya muncul pada elemen mengambang seperti panel mega-menu dan dialog modal.
3. **Nol gradient dekoratif:** Tidak ada deklarasi CSS gradient pada stylesheet yang diperiksa.
4. **Sudut tegas yang tenang:** Radius sudut kecil (`4px` / `0.2rem`) pada kartu dan tombol, kontras dengan ikon bulat `50%` berlatar lembut (`#e4eef6`) dan garis ikon tipis (`1.65px`).

### 1.2 Analisis Halaman dan Struktur Konten Referensi
- **Homepage (`/`):** Menggunakan ritme multi-band yang bervariasi:
  - *Hero 2 kolom (`1fr 1.08fr`):* Identitas, pengantar ringkas, CTA utama (`What I do` dan `Search the site`), serta kotak info acara/agenda terdekat di kiri; foto ber-saturasi lembut (`filter: saturate(.65)`) dan kotak ringkasan konteks di kanan.
  - *Featured Reading Band:* Grid asimetris (`1.32fr 1fr 1fr`) dengan garis batas atas dan bawah, menampilkan pengantar di kiri dan dua kartu sorotan berwarna pastel lembut (`#eef6fc` dan `#f4f0e7`).
  - *Direktori Bidang Kerja (`#what-i-do`):* Grid 4 kolom yang dipisahkan garis vertikal `1px solid` di sisi kiri tiap kolom (bukan 4 kotak kartu terpisah), lengkap dengan ikon bulat 48px.
  - *Band Horizontal / Carousel Terkurasi:* Mengelompokkan Guides, Apps and tools, Agent work, Writing, dan Talks dengan jump bar di atasnya.
  - *Themes, Recent Activity, Contact, dan Cite This Page:* Diakhiri blok sitasi halaman yang terpusat (`max-width: 75ch`).
- **About (`/about/`):** Tata letak esai satu kolom dengan lebar baca terkendali (`max-inline-size: 60ch`, terukur sekitar `736px`), tautan kembali ke beranda, header dengan ikon + `h1` + paragraf pembuka, pemisah horizontal, potret, biografi naratif terstruktur per `h2`, tombol menuju CV/foto/kontak, serta riwayat situs.
- **Research (`/research/`):** Tata letak repositori akademik 2 kolom asimetris (`.r-layout`: `minmax(0, 1fr) 13rem`) dengan *sticky year jump-rail* di kanan pada desktop:
  - Bagian atas memuat kartu profil singkat, tautan Scholar/Academia/BibTeX, dan tabel ringkasan jumlah luaran.
  - Bar filter sticky (`.rtools`) berisi pencarian teks, dropdown topik, toggle teks penuh, penghitung hasil, dan pill filter tipe luaran.
  - Daftar karya dikelompokkan per tahun (`2021` hingga `1992`), masing-masing berupa baris editorial dengan judul tertaut, baris metadata `penulis · venue · tahun · tipe`, tautan teks penuh/abstrak/sumber, dan tombol `Cite`.
  - Halaman detail (`/research/...`) memakai grid 2 kolom (`minmax(0, 1fr) 22rem`): konten utama/abstrak di kiri, sidebar metadata sticky di kanan (*Where it lives*, *About this item*, *Topics*, *Cite this*, *Related*).
- **Teaching (`/teaching/`):** Dibagi dua pola yang berbeda sesuai jenis konten: grid 2 kolom untuk *Courses and workshops* (judul, venue/tanggal, ringkasan), lalu daftar terstruktur untuk *Hands-on activities*.
- **Writing (`/writing/`):** Menggunakan struktur `.r-layout` yang sama dengan Research (daftar editorial berbatas garis tipis per item + sticky year rail di kanan). Setiap item menampilkan judul, venue miring, tanggal, jenis, ringkasan 1 kalimat (`60ch`), dan tautan.
- **Apps (`/apps/`) dan Resources (`/resources/`):**
  - `/apps/` memakai pencarian, filter kategori, dan grid 2 kolom per kategori dengan kartu berisi ikon, judul, pill status/platform (`Released`, `macOS, Windows`), screenshot `16:10` (`object-fit: contain`), deskripsi ringkas, serta tautan `Details`, `Visit site`, dan `Source`.
  - `/resources/` memakai grid 2 kolom kartu tinggi dengan thumbnail sampul/screenshot, tautan detail dan eksternal, serta deskripsi ringkas.
- **Navigasi dan Footer:**
  - Header sticky (`min-height: 76px` desktop, `64px` mobile) dengan border bawah `1px`, menampilkan nama brand, 5 tautan utama (`Writing`, `Speaking`, `Consulting`, `Apps`, `Resources`), dan tombol `More` yang membuka mega-menu terkelompok (*Main sections*, *Research and teaching*, *Agents and webs*, *About*). Pada viewport yang menyempit, item navigasi secara progresif masuk ke menu `More` sebelum beralih ke drawer `Menu` pada `<=680px`.
  - Footer berlatar `--soft-bg` dengan 4 kolom terstruktur yang mencerminkan peta situs aktual, ditambah colophon lisensi dan metadata di bagian bawah.

---

## 2. Current Website Design Audit

Audit dilakukan terhadap `DESIGN.md`, `resources/css/app.css`, `resources/js/app.js`, dan seluruh template Blade publik di `resources/views/components/public/` serta `resources/views/public/`.

### 2.1 Ringkasan Kondisi Saat Ini
Implementasi saat ini sudah **rapi, fungsional, aksesibel, dan bebas dari AI slop berat** (sudah memiliki `min-h-[44px]` pada tombol/tautan, `:focus-visible`, `prefers-reduced-motion`, `<dialog>` untuk mobile drawer, dan tidak memakai gradient ungu atau animasi berlebihan). Namun secara karakter visual, tampilannya masih condong ke **Corporate Clean UI** (serba kotak `rounded-xl border border-line bg-surface`, font sans-serif `Manrope` + `Inter`, latar abu-abu dingin `#F6F8FA`) daripada **Contemporary Academic Editorial**.

### 2.2 Audit Per Bagian dan Keputusan

| Bagian / Halaman | Kondisi Saat Ini | Temuan Utama | Keputusan |
|---|---|---|---|
| **Header & Navigasi** (`header.blade.php`) | Sticky bar putih (`h-16 lg:h-[72px]`), 8 link sejajar di desktop, drawer `<dialog>` di `<1024px`. | 8 link top-level (`Beranda` s.d. `Kontak`) cukup padat di layar `1024px-1180px`, terutama label `Portofolio Profesional` yang panjang. Tidak ada indikator visual pengelompokan untuk subhalaman Tridarma, Profil, dan Portofolio Profesional. | **Perbarui** |
| **Footer** (`footer.blade.php`) | Latar gelap `bg-brand-950`, 3 kolom (identitas, grid 2 kolom navigasi, tautan kanal), copyright dinamis. | Kontras baik, tetapi terasa seperti footer korporat standar (`bg-brand-950` kontras keras dengan `bg-canvas`). Gaya editorial dengan permukaan lembut (`surface-soft` / warm tint) dan garis pemisah tipis akan lebih menyatu. | **Perbarui** |
| **Homepage** (`home.blade.php`) | 9 section bergantian `bg-surface` dan `bg-canvas`, hampir semua memakai pola header section + grid kartu `rounded-xl border border-line`. | Mengikuti pola `Alternating Background Only` dan terlalu banyak kotak berborder (`Ringkasan Tridarma` 4 kotak, `Portofolio Profesional` 3 kotak, `Karya Digital` 3 kotak, `Artikel` 3 kotak, `Contact CTA` kotak). | **Desain Ulang** |
| **Profile & Biografi** (`profile/index.blade.php`) | Page header dengan 5 pill/tombol aksi, lalu grid 8/4 (biografi + aside afiliasi), diikuti 4 section list/grid. | Struktur data sudah lengkap dan benar. Namun bagian `Jabatan Akademik`, `Pengalaman`, dan `Keahlian` dibungkus kotak `rounded-xl` terpisah; keahlian memakai grid kartu 3 kolom yang terlalu berat untuk sekadar nama topik. | **Perbarui** |
| **Tridarma, Research & Pengajaran** (`tridarma/index.blade.php`, `teaching.blade.php`, `grants-index.blade.php`) | `tridarma/index` memakai 3 kartu identik + daftar hibah. `teaching` memakai grid kartu 3 kolom untuk mata kuliah + daftar riwayat. `grants-index` memakai filter bar 5 kolom + daftar baris. | 3 kartu Pengajaran/Penelitian/Pengabdian terasa repetitif dengan pola kartu lain. Mata kuliah pada `teaching.blade.php` lebih efektif ditampilkan sebagai daftar terstruktur per jenjang/kode atau baris editorial. | **Perbarui** |
| **Publikasi** (`publications/index.blade.php`, `show.blade.php`) | Index memakai filter 4 kolom + daftar baris editorial dalam satu kotak `divide-y`. Detail memakai grid 8/4 dengan abstrak dan sidebar metadata bibliografis. | Sudah paling mendekati gaya editorial. Perlu peningkatan pada tipografi judul publikasi (serif editorial), penyajian metadata bibliografis/DOI yang lebih ringkas, dan pemisahan grup per tahun agar mudah dipindai. | **Perbarui** |
| **Portofolio Profesional** (`professional/index.blade.php`, `hki.blade.php`, dll.) | Landing page menampilkan 4 section berurutan dalam kotak `divide-y`. | Fungsionalitas baik. Bisa dibuat lebih ringan dengan menghilangkan kotak pembungkus luar dan memakai garis pemisah horizontal + tipografi yang kuat. | **Perbarui** |
| **Karya Digital** (`digital-works/index.blade.php`, `show.blade.php`) | Index memakai grid 3 kolom kartu dengan screenshot 16:9, 3 badge status sekaligus di atas judul, dan tech stack teks biasa. Detail memakai grid 8/4. | Bagian yang sangat penting bagi identitas situs. Penumpukan 3 badge sekaligus di atas judul kartu membuat bagian atas kartu penuh sesak. Grid 2 kolom di desktop (seperti `/apps/` pada referensi) memberi ruang lebih lega untuk screenshot dan pembedaan status deployment vs akses. | **Desain Ulang** |
| **Artikel** (`articles/index.blade.php`, `show.blade.php`) | Index memakai grid 3 kolom kartu. Detail (`show.blade.php`) memakai `max-w-[820px]` dengan `editorial-prose`. | Halaman detail artikel (`show.blade.php`) sudah sangat baik strukturnya; perlu peningkatan tipografi baca serif dan ritme jarak. Halaman index sebaiknya beralih ke daftar editorial atau grid 2 kolom asimetris agar tidak terasa seperti blog template 3 kolom. | **Perbarui** |
| **Kontak** (`contact.blade.php`) | 2 kartu sejajar (`lg:col-span-6`) dengan border dan padding besar. | Sederhana dan jujur (tanpa form di MVP). Bisa disederhanakan menjadi tata letak 2 kolom bersih tanpa kotak berborder berat, cukup dipisahkan garis tipis. | **Pertahankan (dengan penyelarasan token)** |
| **Komponen UI** (`page-header`, `status-badge`, `empty-state`) | `page-header` rapi dengan breadcrumb; `status-badge` memakai warna semantic; `empty-state` memakai kotak putih berborder. | `page-header` dan `empty-state` perlu diselaraskan dengan palet hangat, border tipis, dan radius yang lebih tenang (`4px-6px` alih-alih `12px`). | **Perbarui** |
| **Responsive Layout** | Breakpoint Tailwind standar (`sm`, `md`, `lg`). Drawer mobile `<dialog>` sudah aksesibel keyboard. | Transisi di tablet (`640px-1023px`) pada header (tombol `Menu` muncul hingga `<1024px`) dan beberapa grid 4 kolom yang langsung melompat dari 1 ke 2 ke 4 perlu dirapikan. | **Pertahankan & Haluskan** |

---

## 3. Typography Analysis

### 3.1 Analisis Tipografi Referensi (`https://dominiklukes.net/`)
- **Font family terverifikasi:** Situs referensi menimpa base sans-serif awalnya dengan **`Lora`** (self-hosted: Regular 400, Bold 700, Italic 400) untuk `body`, seluruh heading (`h1, h2, h3`), nama brand, dan tautan navigasi. Label micro uppercase (`.eyebrow`) memakai `Arial, sans-serif`, dan elemen kode/shortcut (`kbd`, `time`) memakai `ui-monospace, Menlo, monospace`.
- **Skala & metrik terverifikasi:**
  - Body: `1.1875rem` (`19px`), weight `400`, `line-height: 1.6`, kerning dan ligature aktif.
  - Hero `h1`: `clamp(2.5rem, 3.8vw, 3.65rem)` (`40px-58.4px`), weight `400` (regular, bukan bold!), `line-height: 1.12`, `letter-spacing: -0.025em`. Ini adalah kunci utama nuansa editorial modern: judul besar tampil berwibawa lewat skala dan proporsi huruf serif, bukan lewat ketebalan `700/800`.
  - `h2`: `2rem` (`32px`), `line-height: 1.15`, `letter-spacing: -0.025em`.
  - Navigasi: `1rem-1.05rem` (`16px-16.8px`), weight `400`, `line-height: 1.2`.
  - Metadata / teks pendukung (`--supporting-text`): `1.125rem` (`18px`) pada referensi untuk deskripsi kartu, namun label eyebrow turun ke `0.68rem-0.75rem` uppercase dengan tracking `0.06em-0.18em`.

### 3.2 Evaluasi Kandidat Font

#### Kandidat Serif
| Kandidat | Karakter Visual | Keterbacaan Digital & Bahasa Indonesia | Kesesuaian dengan Referensi & Konten |
|---|---|---|---|
| **Newsreader** | Serif editorial kontemporer karya Production Type; proporsi ringkas, kontras stroke sedang, italic sangat ekspresif; memiliki *optical size* (`opsz`). | Sangat baik di layar pada ukuran display (`36px-52px`) maupun teks baca (`17px-19px`). Mendukung aksen dan tanda baca lengkap. | **Sangat tinggi.** Memberi nuansa koran/jurnal akademik kontemporer yang lebih segar dan modern dibanding serif buku klasik. |
| **Source Serif 4** | Serif akademik/dokumen yang kokoh (Adobe); x-height nyaman, stroke lebih merata, sangat netral dan otoritatif. | Keterbacaan luar biasa untuk paragraf panjang, abstrak, dan daftar publikasi. Tersedia bobot 400-700 lengkap dengan italic. | **Sangat tinggi.** Lebih kokoh dan formal untuk data Tridarma, HKI, dan publikasi, meski sedikit lebih "resmi" dibanding karakter hangat `Lora`. |
| **Literata** | Dirancang untuk Google Play Books (membaca panjang di layar); x-height tinggi, bentuk huruf terbuka. | Sangat nyaman untuk artikel panjang, tetapi ukuran display besarnya terasa agak membulat dan kurang tajam sebagai headline utama. | **Sedang-Tinggi.** Lebih cocok sebagai body artikel panjang daripada headline hero. |
| **Lora** | Serif kontemporer berakar kaligrafi modern (Cyreal); kurva lembut namun tegas. Ini adalah font yang **dipakai langsung** oleh `dominiklukes.net`. | Terbukti nyaman pada `18px-19px` di referensi; namun pada bobot reguler di ukuran kecil (`13px-14px`) untuk tabel metadata Indonesia yang padat, detail serifnya bisa terasa agak ramai. | **Tinggi** untuk nuansa sastra/humaniora; perlu pendamping sans-serif untuk metadata padat (DOI, SKS, nomor HKI, status Karya Digital). |

#### Kandidat Sans-Serif Pendamping
| Kandidat | Karakter Visual | Peran Ideal | Evaluasi |
|---|---|---|---|
| **Inter** | Neo-grotesque geometris yang netral, x-height tinggi, angka tabular (`tabular-nums`) sangat jelas. | Navigasi, filter form, tabel, badge status, metadata DOI/tahun, dan UI Karya Digital. | **Sangat baik** jika dibatasi hanya untuk UI chrome, metadata, dan kontrol, bukan sebagai font dominan seluruh halaman (menghindari kesan default AI). |
| **Source Sans 3** | Humanist sans-serif pasangan resmi `Source Serif 4`; lebih hangat, terbuka, dan tidak terasa seperti "aplikasi SaaS". | Navigasi, label form, metadata bibliografis, badge status, dan keterangan Karya Digital. | **Sangat baik** dan memiliki harmoni struktural terbaik bila dipasangkan dengan serif akademik (`Source Serif 4` atau `Newsreader`). |

### 3.3 Kesimpulan Analisis Tipografi
Menggunakan serif penuh 100% seperti `dominiklukes.net` (Lora untuk semua elemen termasuk navigasi dan kartu) bekerja sangat baik untuk situs berbahasa Inggris yang didominasi esai. Namun untuk situs portofolio akademik Indonesia yang memuat **metadata terstruktur padat** (tabel mata kuliah/SKS, nomor HKI, status deployment vs akses Karya Digital, filter publikasi, dan label form), pendekatan **Editorial Hybrid** lebih efektif:
- **Serif** memegang peran utama sebagai suara intelektual: seluruh heading (`h1-h4`), nama pemilik/brand, judul publikasi, judul artikel, dan teks baca utama (`editorial-prose` serta paragraf pengantar).
- **Sans-serif pendamping** memegang peran fungsional: navigasi utama (opsional/terukur), label filter, tombol aksi, badge status, tabel metadata, dan detail teknis Karya Digital.

---

## 4. Recommended Visual Direction

### 4.1 Design Read & Three Dials (Anti-Slop Part 3)
> **Design Read:** Membaca situs ini sebagai **portofolio akademik dan repositori karya pribadi** untuk **akademisi, peneliti, mahasiswa, dan mitra institusi**, dalam gaya **Contemporary Academic Editorial**, dengan setelan dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

- **ENERGY 2 (Balanced):** Tidak berteriak seperti situs agensi (Energy 3), tetapi tidak pula datar tanpa identitas (Energy 1). Identitas hadir melalui kontras kertas hangat vs tinta dark neutral, skala judul serif yang berwibawa, dan satu aksen muted blue yang tenang.
- **RHYTHM 2 (Consistent with deliberate breaks):** Halaman tidak mengulang pola "judul section + 3 kartu putih" terus-menerus. Publikasi tampil sebagai baris editorial berbatas garis tipis, Karya Digital sebagai kartu screenshot 2 kolom, Pengajaran sebagai daftar terstruktur, dan Profil sebagai tata letak esai 2 kolom asimetris.
- **MOTION 1 (Calm / Hover states only):** Tidak ada animasi scroll-reveal yang mengganggu pembacaan, tidak ada parallax atau elemen melayang terus-menerus. Interaksi terbatas pada transisi warna hover/focus `150ms` dan pembukaan drawer/dialog yang menghormati `prefers-reduced-motion`.

### 4.2 Prinsip Identitas ("Swap Test")
Jika nama pemilik diganti, desain ini tetap langsung terbaca sebagai **situs akademisi dan pengembang karya digital** karena kombinasi khas: latar kertas hangat, tipografi serif pada judul dan kutipan/abstrak, daftar bibliografi berindeks tahun, serta pembedaan status Karya Digital yang jujur tanpa hiasan SaaS.

---

## 5. Recommended Color Palette

Palet ini mengadaptasi kehangatan editorial `dominiklukes.net` dengan **mengurangi dominasi navy** agar website tidak terasa seperti portal korporat atau institusi resmi. Prioritas palet: **warm paper** sebagai kanvas utama, **ink/dark neutral** untuk teks, **muted blue** sebagai aksen tenang, **soft neutral** untuk permukaan sekunder, dan **border tipis** sebagai pemisah konten.

### 5.1 Core & Neutral Palette (Light Mode Utama)
| Token | Hex | HSL Perkiraan | Peran & Alasan (R-31) |
|---|---|---|---|
| `canvas` | `#FAF8F3` | `42° 44% 97%` | Latar utama halaman (*warm paper cream*). Alasan: mengurangi silau putih murni saat membaca daftar publikasi dan artikel panjang, langsung memberi karakter editorial kertas. |
| `surface` | `#FFFFFF` | `0° 0% 100%` | Permukaan panel fokus, kartu Karya Digital, dan input form agar tetap memiliki pemisahan halus dari `canvas`. |
| `surface-soft` | `#F3EFE6` | `42° 33% 93%` | Soft warm neutral untuk latar footer, panel ringkasan metadata, dan area sekunder agar menyatu harmonis dengan `canvas` tanpa nuansa korporat dingin. |
| `ink` | `#1F242B` | `215° 16% 15%` | Dark neutral charcoal ink untuk teks heading (`h1-h4`) dan teks penekanan. Alasan: menggantikan deep corporate navy agar tampilan terasa lebih literer dan tenang (kontras > 14:1 di atas `canvas`). |
| `body` | `#2E343D` | `216° 14% 21%` | Teks paragraf utama. Alasan: dark neutral yang lembut di mata untuk pembacaan panjang (kontras > 11:1 di atas `canvas`). |
| `muted` | `#5C626B` | `216° 8% 39%` | Metadata sekunder (tahun, penerbit, label form). Alasan: netral hangat yang tetap memenuhi WCAG AA (`>= 4.5:1`) di atas `canvas` dan `surface-soft`. |
| `line` | `#DED8CC` | `40° 20% 84%` | Border tipis `1px` bernuansa warm neutral sebagai pemisah utama antarbaris konten dan batas elemen. |

### 5.2 Brand & Accent Palette (Muted Blue & Warm Subtle Accent)
| Token | Hex | Peran & Alasan (R-31) |
|---|---|---|
| `accent-blue` (`brand-700`) | `#355C7D` | **Muted blue** sebagai aksen utama untuk tautan interaktif, tombol utama, dan indikator aktif navigasi. Alasan: tenang, intelektual, dan tidak mencolok seperti biru korporat/SaaS. |
| `accent-blue-hover` (`brand-800`) | `#274661` | State hover tombol utama dan tautan teks di dalam `editorial-prose`. |
| `accent-blue-soft` (`brand-100`) | `#EAEFF4` | Latar sangat lembut untuk state aktif menu mobile atau badge informasional. |
| `accent-ochre` (`accent-700`) | `#8A6A3B` | Aksen sekunder hangat yang dipakai sangat hemat (mis. teks afiliasi kecil atau garis penanda tipis). |
| `accent-ochre-soft` (`accent-100`) | `#F5F0E5` | Latar sorotan editorial hangat bila diperlukan pada catatan khusus. |

### 5.3 Status Colors (Fungsional Saja, R-09 & R-25)
- **Success:** `#1E6B4B` (latar `#EAF5F0`, border `#BCE0CF`) untuk *Online Production*, *HKI Granted/Registered*, *Hibah Didanai*.
- **Warning:** `#8F570D` (latar `#FDF6E9`, border `#EED4A3`) untuk *Proposal/Evaluasi*, *Staging*.
- **Danger:** `#9E2F2D` (latar `#FDF0F0`, border `#F2C6C6`) untuk error validasi/state gagal.
- **Neutral:** `#4D545E` (latar `#EFECE4`, border `#DED8CC`) untuk *Local Only*, *Internal*, *Belum Deploy*.

*Catatan Dark Mode:* Untuk menjaga fokus dan menghindari kompleksitas/risiko regresi pada MVP redesign (R-34), disarankan tetap **Light-first** (warm paper) sebagai mode tunggal pada fase ini, dan menjadikan Dark Mode sebagai peningkatan opsional di fase terpisah apabila pemilik menginginkannya.

---

## 6. Typography Pairing (Evaluasi & Perbandingan Visual)

**Status Keputusan:** **Belum dikunci.** Pilihan final serif (`Newsreader` vs `Lora`) menunggu persetujuan pemilik proyek, dengan **`Source Sans 3`** sebagai kandidat utama font UI pendamping.

### 6.1 Perbandingan Visual Konten yang Sama: `Newsreader` vs `Lora`

Perbandingan berikut mengevaluasi karakter anatomis dan perilaku tipografi `Newsreader` dan `Lora` pada enam elemen konten nyata website ini (dipasangkan dengan `Source Sans 3` untuk kontrol UI dan metadata tabel):

| Elemen Konten (Contoh Nyata) | Tampilan & Karakter dengan `Newsreader` | Tampilan & Karakter dengan `Lora` |
|---|---|---|
| **1. Nama pemilik website**<br>*"Dr. [Nama Lengkap], M.Kom."* | Proporsi huruf lebih ramping dan tajam dengan *optical size* display; memberi kesan masthead jurnal/editorial kontemporer. | Stroke lebih membulat dan hangat dengan kurva kaligrafis; memberi kesan humanis seperti buku esai sastra (`dominiklukes.net`). |
| **2. Heading homepage (Hero `h1`)**<br>*"Dosen & Peneliti Rekayasa Perangkat Lunak"* | Sangat tegas pada bobot `500` (`42-50px`) tanpa perlu `700`; garis vertikal yang rapi menjaga ritme dengan foto potret. | Tampil akrab dan berwibawa pada bobot `400`/`500`, namun pada ukuran `48px+` lekukan serifnya sedikit lebih dekoratif. |
| **3. Heading halaman publikasi (`h1` & judul item)**<br>*"Publikasi Ilmiah"* / *"Evaluasi Kinerja Sistem Informasi Akademik..."* | Judul panjang (12-18 kata) tetap ringkas secara horizontal karena lebar huruf `Newsreader` sedikit lebih ekonomis; pemindaian daftar publikasi terasa cepat. | Judul panjang mengambil ruang baris sedikit lebih lebar; nyaman dibaca satu per satu, namun daftar padat terasa lebih penuh. |
| **4. Judul artikel (`h1` & daftar)**<br>*"Catatan Arsitektur Aplikasi Web Berkelanjutan untuk Riset"* | Memiliki kontras garis tipis-tebal yang presisi dan *italic* yang sangat ekspresif untuk istilah asing (*software engineering*, *open science*). | Hangat dan mengalir natural; sangat kuat untuk esai reflektif dan tulisan populer akademik. |
| **5. Paragraf biografi (`18px`, `line-height: 1.7`)**<br>*"Menekuni bidang rekayasa perangkat lunak, sistem informasi, dan pengembangan karya digital untuk pendidikan tinggi..."* | Keterbacaan tinggi dengan x-height sedang dan jarak antarhuruf yang rapi; tidak melelahkan mata di layar standar maupun HiDPI. | Sangat nyaman untuk pembacaan panjang berkat *counter* huruf yang terbuka; memang dirancang untuk bacaan layar bergaya buku. |
| **6. Metadata akademik (dipasangkan `Source Sans 3`)**<br>*"2025 · Jurnal Teknologi Informasi · Vol. 12, No. 2 · DOI: 10.xxxx"* | Transisi visual dari judul `Newsreader` ke metadata `Source Sans 3` terasa sangat mulus karena keduanya memiliki ketegasan struktur modern. | Transisi dari judul `Lora` ke `Source Sans 3` tetap harmonis, meski kontras antara serif kaligrafis `Lora` dan sans-serif humanis sedikit lebih terasa. |

### 6.2 Evaluasi pada 5 Kriteria Kunci

| Kriteria | `Newsreader` | `Lora` |
|---|---|---|
| **Karakter akademik** | Sangat kuat (nuansa jurnal ilmiah & pers universitas kontemporer). | Kuat (nuansa penulis, peneliti humaniora, & buku akademik). |
| **Keterbacaan** | Sangat tinggi pada judul panjang maupun paragraf (`opsz` menyesuaikan skala). | Sangat tinggi pada paragraf `17-19px`; pada ukuran kecil (`< 14px`) detail serif agak rapat. |
| **Elegansi** | Tajam, modern, dan tidak kaku. | Lembut, klasik, dan berkarakter hangat. |
| **Kecocokan dengan Bahasa Indonesia** | Sangat baik; kata berimbuhan panjang (*pengembangan*, *pertanggungjawaban*) tidak memakan terlalu banyak lebar baris. | Baik; kata majemuk panjang cenderung lebih cepat turun ke baris berikutnya pada kolom sempit. |
| **Kecocokan Desktop & Mobile** | Sangat baik di kedua layar; efisiensi lebar huruf membantu judul H1 di layar `360px-390px` tidak membengkak ke terlalu banyak baris. | Baik di desktop lebar; di mobile `360px`, judul panjang dengan ukuran besar lebih cepat memakan tinggi layar. |

### 6.3 Font UI Pendamping & Rekomendasi Akhir
- **Font UI Pendamping (Kandidat Utama):** **`Source Sans 3`** (`system-ui, -apple-system, sans-serif` sebagai fallback) untuk navigasi header, label filter, tombol aksi, status badge, tabel pengajaran/HKI, dan panel spesifikasi Karya Digital.
- **Rekomendasi Akhir:**
  1. **Pilihan Utama yang Direkomendasikan:** **`Newsreader` (Heading & Teks Editorial Panjang) + `Source Sans 3` (UI & Metadata)**, karena lebih ringkas untuk judul publikasi berbahasa Indonesia yang panjang, lebih rapi di layar mobile `360px`, dan bertransisi sangat natural dengan `Source Sans 3`.
  2. **Alternatif yang Tetap Sangat Layak:** **`Lora` + `Source Sans 3`**, jika pemilik menginginkan nuansa yang lebih hangat/kaligrafis dan lebih dekat dengan `dominiklukes.net`.
  - *Keputusan akhir pemilihan serif tetap menunggu persetujuan pemilik proyek sebelum implementasi.*

---

## 7. Design Tokens

*(Catatan: Token `--font-display` dan `--font-editorial` di bawah masih bersifat tentatif hingga pilihan antara `Newsreader` dan `Lora` disetujui.)*

### 7.1 Typography Scale (Desktop & Mobile Fluid)
| Token | Ukuran (Mobile -> Desktop) | Weight | Line Height | Letter Spacing | Penggunaan |
|---|---|---:|---:|---:|---|
| `--text-hero` | `clamp(2.125rem, 3.4vw, 3.125rem)` (34-50px) | `500` | `1.14` | `-0.02em` | Judul H1 Hero Beranda (`Serif Terpilih`) |
| `--text-h1` | `clamp(1.875rem, 2.8vw, 2.5rem)` (30-40px) | `500` | `1.16` | `-0.02em` | Judul H1 Halaman (`Serif Terpilih`) |
| `--text-h2` | `clamp(1.5rem, 2.1vw, 1.875rem)` (24-30px) | `500` | `1.22` | `-0.015em` | Judul Section (`Serif Terpilih`) |
| `--text-h3` | `1.25rem-1.375rem` (20-22px) | `600` | `1.3` | `-0.01em` | Judul Item / Kartu (`Serif Terpilih`) |
| `--text-h4` | `1.0625rem-1.125rem` (17-18px) | `600` | `1.35` | `0` | Subjudul / Sidebar (`Source Sans 3`) |
| `--text-lead` | `1.125rem-1.25rem` (18-20px) | `400` | `1.6` | `0` | Paragraf pembuka / lead |
| `--text-body` | `1rem` (16px UI) / `1.125rem` (18px prose) | `400` | `1.65-1.75` | `0` | Paragraf & deskripsi |
| `--text-small` | `0.875rem` (14px) | `400/500` | `1.5` | `0` | Metadata, penulis, venue |
| `--text-caption` | `0.75rem-0.8125rem` (12-13px) | `500/600` | `1.4` | `0.04em` | Eyebrow, badge, label form |

### 7.2 Spacing, Container & Grid System
- **Container Max-Width:**
  - Layout utama & header/footer: `1200px` (memadai untuk 8 item nav dan grid konten tanpa terasa terlalu lebar seperti `1420px` di layar standar).
  - Lebar baca esai/artikel/biografi (`editorial-prose`): `65ch` (sekitar `720px-760px`).
- **Padding Horizontal Container:**
  - Mobile (`< 640px`): `20px` (`px-5`).
  - Tablet (`640px-1023px`): `28px` (`px-7`).
  - Desktop (`>= 1024px`): `40px` (`px-10`).
- **Spacing Scale (kelipatan 4/8):** `4, 8, 12, 16, 24, 32, 40, 48, 64, 80, 96 px`.
  - Jarak antarsection homepage: `64px-80px` desktop, `44px-56px` mobile (bervariasi sesuai fungsi section, tidak dipaksa sama rata).
- **Grid System:**
  - Desktop (`>= 1024px`): 12-column grid untuk komposisi asimetris (mis. 7/5 pada Hero, 8/4 pada halaman detail, 3/9 untuk section header di kiri + daftar di kanan).
  - Karya Digital: 2 kolom pada desktop/tablet (`sm:grid-cols-2`), 1 kolom pada mobile.
  - Publikasi, Pengajaran, HKI, Artikel index: 1 kolom daftar editorial (`divide-y`) dengan lebar teks terkendali, atau 9/3 jika dipasangkan dengan *year jump-rail* / sidebar filter.

### 7.3 Border, Radius, Elevation, Link & Button
- **Border:** `1px solid var(--color-line)` (`#DED8CC`) sebagai pemisah utama antarkonten dan baris editorial.
- **Border Radius (R-11):**
  - Input, tombol, badge: `6px` (`rounded-md`).
  - Kartu Karya Digital & panel: `8px` (`rounded-lg`).
  - Foto profil/portrait: `6px` (`rounded-md`). Tidak ada pill shape (`rounded-full`) kecuali untuk indikator kecil jika benar-benar bermakna.
- **Elevation / Shadow (R-12):** `shadow-none` sebagai default di seluruh halaman (permukaan datar). Shadow halus (`shadow-lg`) hanya dipakai pada panel dropdown desktop dan mobile `<dialog>` drawer yang mengambang di atas halaman.
- **Links & Buttons:**
  - Tautan teks di dalam konten: warna `accent-blue` (`#355C7D`), `underline` dengan `text-underline-offset: 4px` dan ketebalan garis tipis (`decoration-line` saat idle, `decoration-accent-blue` saat hover) agar mudah dikenali tanpa mengandalkan warna saja (R-39).
  - Primary button: solid `bg-accent-blue text-white hover:bg-accent-blue-hover`, `min-h-[44px]`, `rounded-md`.
  - Secondary button: `border border-line bg-surface text-ink hover:bg-surface-soft`, `min-h-[44px]`, `rounded-md`.

### 7.4 Responsive Breakpoints
- **Mobile:** `< 640px` (1 kolom, tipografi skala kecil, menu drawer).
- **Tablet / Small Laptop:** `640px - 1023px` (2 kolom untuk kartu Karya Digital & metadata, filter bar 2x2).
- **Desktop:** `>= 1024px` (layout 12-kolom penuh, sticky sidebar pada halaman detail).
- **Header Nav Breakpoint:** Pada `1024px-1180px`, item navigasi sekunder dapat diringkas atau diletakkan dalam dropdown agar tidak berdesakan.

---

## 8. Homepage Redesign Proposal

Tujuan redesign beranda adalah **mengubah beranda dari "9 section kotak kartu bertumpuk" menjadi "halaman depan editorial yang ringkas dan berimbang"** (R-05, RHYTHM 2). Beranda berperan sebagai **kurasi pintu masuk** (menampilkan sorotan proporsional dan mengarahkan ke halaman indeks masing-masing), **bukan** memaksakan seluruh data tampil penuh di satu halaman.

### 8.1 Wireframe Final Homepage (Desktop)

```text
+------------------------------------------------------------------------+
| [Nama Pemilik (Serif)]    Beranda  Profil  Tridarma  Publikasi  ...    |
+------------------------------------------------------------------------+
|                                                                        |
|  1. IDENTITAS AKADEMIK (Hero 2 kolom lapang di atas warm paper)        |
|  Afiliasi (teks kecil)                    +------------------------+   |
|  Nama Lengkap & Gelar (Serif 48-50px)     |                        |   |
|  Jabatan / Positioning 1 kalimat          |   Potret Profesional   |   |
|  Bio ringkas 2-3 baris (max 60ch)         |   (aspect 4:4.5)       |   |
|  [Lihat Profil]  [Publikasi]  Unduh CV    +------------------------+   |
|                                                                        |
+------------------------------------------------------------------------+
|  2. FOKUS KEAHLIAN (Strip asimetris 3/9 tanpa kartu)                   |
|  Fokus Keahlian           |  * Keahlian 1    * Keahlian 2              |
|  Bidang kajian utama      |  * Keahlian 3    * Keahlian 4              |
|  Semua keahlian ->        |                                            |
+------------------------------------------------------------------------+
|  3. SOROTAN TRIDARMA (Ringkas: 3 item terpilih + tautan penuh)         |
|  Sorotan Tridarma                                      Jelajahi ->     |
|  --------------------------------------------------------------------  |
|  Pengajaran  | Ringkasan mata kuliah aktif / tautan Pengajaran         |
|  Penelitian  | 1-2 judul riset terpilih (Tahun, Peran)                 |
|  Hibah       | 1 sorotan hibah terbaru [Status Didanai]                |
+------------------------------------------------------------------------+
|  4. PUBLIKASI PILIHAN (Maks. 3-4 item editorial)          Semua ->     |
|  --------------------------------------------------------------------  |
|  2025 · Artikel Jurnal · [Scopus Q2]                                   |
|  Judul Publikasi Ilmiah (Serif 21px)                                   |
|  Penulis · Nama Jurnal · DOI: 10.xxxx                                  |
|  --------------------------------------------------------------------  |
|  2024 · Prosiding · Judul Publikasi Berikutnya                         |
+------------------------------------------------------------------------+
|  5. KARYA DIGITAL UNGGULAN (Maks. 2 karya, grid 2 kolom)  Semua ->     |
|  +------------------------------+  +------------------------------+    |
|  | [Screenshot 16:10]           |  | [Screenshot 16:10]           |    |
|  | Judul Aplikasi (Serif)       |  | Judul Aplikasi (Serif)       |    |
|  | Ringkasan 2 baris...         |  | Ringkasan 2 baris...         |    |
|  | Online Production · Publik   |  | Local Only · Terbatas        |    |
|  | Detail ->    [Buka Aplikasi] |  | Detail ->                    |    |
|  +------------------------------+  +------------------------------+    |
+------------------------------------------------------------------------+
|  6. PORTOFOLIO PROFESIONAL & ARTIKEL TERBARU (2 kolom proporsional)    |
|  Aktivitas Profesional (ringkas) |  Artikel Terbaru (2-3 judul)        |
|  - Editor/Reviewer (1-2 item)    |  12 Okt 2025 | Judul Artikel 1      |
|  - HKI / Sertifikasi (1-2 item)  |  04 Sep 2025 | Judul Artikel 2      |
|  Lihat portofolio lengkap ->     |  Semua artikel ->                   |
+------------------------------------------------------------------------+
|  FOOTER (surface-soft #F3EFE6, border-top 1px, navigasi & kontak)      |
+------------------------------------------------------------------------+
```

### 8.2 Perubahan Kunci pada Homepage
1. **Memangkas kepadatan dari 9 section penuh menjadi 6 band proporsional:** Menghilangkan blok 4 kotak metrik Tridarma yang terpisah dan menggabungkan *Portofolio Profesional* serta *Artikel Terbaru* dalam komposisi 2 kolom yang seimbang di bagian bawah agar halaman tidak terlalu panjang dan tidak terasa repetitif.
2. **Kurasi, bukan duplikasi:** Setiap section hanya menampilkan 2 hingga 4 item unggulan/terbaru sebagai pintu masuk ke halaman indeks (`Tridarma`, `Publikasi`, `Karya Digital`, `Portofolio Profesional`, `Artikel`).
3. **Menghilangkan nested boxes:** `Fokus Keahlian`, `Sorotan Tridarma`, `Publikasi Pilihan`, dan `Artikel Terbaru` tampil langsung di atas `canvas` dengan pemisah garis tipis `1px` (`border-line`).
4. **Karya Digital tetap menonjol:** Grid 2 kolom ber-screenshot 16:10 memberi bobot visual yang layak bagi karya perangkat lunak/sistem tanpa bersaing dengan kotak-kotak kartu lain di beranda.
5. **Contact CTA terintegrasi:** Tautan ke `/kontak` dan email publik hadir bersih di footer atau satu baris penutup ringan tanpa memerlukan kotak banner tersendiri.

---

## 9. Individual Page Redesign Proposal

Seluruh rute pada `docs/02-SITEMAP.md` dipertahankan tanpa penambahan atau pengurangan halaman.

### 9.1 Profil (`/profil` dan subhalaman `/profil/pendidikan`, `/pengalaman`, `/jabatan-akademik`, `/keahlian`)
- **Perubahan:** Mengadopsi tata letak esai `/about/` pada referensi. Header halaman bersih (tanpa deretan 5 tombol kotak di header; subnavigasi Profil dapat berupa tab/daftar tautan teks rapi bergaris bawah aktif).
- **Biografi & Afiliasi:** Kolom kiri (`lg:col-span-8`) menampilkan biografi dengan tipografi serif terpilih (kandidat utama: `Newsreader`, alternatif: `Lora`) `18px` `max-w-[65ch]`. Kolom kanan (`lg:col-span-4`) menampilkan foto dan metadata afiliasi/ORCID/Scopus/SINTA dalam panel `surface-soft` berborder tipis `1px` (tanpa sudut bulat besar).
- **Timeline Pendidikan & Jabatan Akademik:** Menggunakan daftar kronologis bersih dengan tahun/TMT di sisi kiri (atau di atas judul) dan garis tipis horizontal, bukan kotak-kotak terpisah.
- **Keahlian:** Daftar terstruktur dengan penekanan tipografi dan kategori, bukan grid kartu.

### 9.2 Tridarma (`/tridarma`, `/pengajaran`, `/penelitian`, `/pengabdian`, `/hibah`)
- **Landing `/tridarma`:** Mengganti 3 kartu seragam (`Pengajaran`, `Penelitian`, `Pengabdian`) dengan 3 kolom direktori bergaris pemisah vertikal (seperti `#what-i-do` pada referensi) yang berisi ringkasan singkat, angka nyata dari database, dan tautan langsung. Di bawahnya tampil daftar `Hibah & Pendanaan` terbaru dengan pemisahan status `Proposal` vs `Didanai` yang jelas.
- **Pengajaran (`/tridarma/pengajaran`):** Daftar mata kuliah dikelompokkan rapi sebagai baris terstruktur (Kode, SKS, Jenjang, Nama Mata Kuliah, deskripsi singkat) alih-alih grid 3 kolom kartu. Riwayat aktivitas pengajaran tetap berupa daftar kronologis per tahun akademik.
- **Penelitian, Pengabdian & Hibah (Index & Detail):** Index memakai daftar editorial `divide-y`. Detail (`/tridarma/penelitian/{slug}`, `/pengabdian/{slug}`, `/hibah/{slug}`) memakai grid 8/4 dengan ringkasan/luaran di kiri dan panel metadata sticky (periode, peran, anggota, sumber dana publik, status hibah) di kanan.

### 9.3 Publikasi (`/publikasi` dan `/publikasi/{slug}`)
- **Wireframe Halaman Index Publikasi:**
```text
+------------------------------------------------------------------------+
| Beranda / Publikasi                                                    |
| Publikasi Ilmiah (Serif Terpilih 40px)                                |
| Deskripsi singkat halaman...                                           |
+------------------------------------------------------------------------+
| [Filter: Jenis v] [Tahun v] [Cari judul, DOI, penulis...]  [Terapkan]  |
+------------------------------------------------------------------------+
| 2025                                                 |                 |
| ---------------------------------------------------  |  TAHUN (Sticky) |
| Artikel Jurnal · [Scopus Q2]                         |  2025           |
| Judul Publikasi Lengkap (Serif Terpilih 21px)        |  2024           |
| Penulis 1, Penulis 2                                 |  2023           |
| Nama Jurnal · Vol. 12, No. 2 · DOI: 10.xxxx          |  ...            |
| [Detail]  [Sumber Resmi ->]                          |                 |
| ---------------------------------------------------  |                 |
+------------------------------------------------------------------------+
```
- **Index:** Mengelompokkan hasil berdasarkan tahun terbit (`publication_year`) jika sedang tidak diurutkan lain, atau menampilkan label tahun yang menonjol di sisi kiri setiap baris editorial. Menghilangkan kotak luar `rounded-xl` di sekeliling daftar; cukup garis pembatas `1px` antaritem.
- **Detail (`/publikasi/{slug}`):** Grid 8/4 dengan serif terpilih (`Newsreader` / `Lora`) untuk judul dan abstrak di kolom kiri (`max-w-[65ch]`), urutan penulis bernomor bersih di bawah abstrak, serta sidebar sticky di kanan berisi tabel metadata bibliografis (Jenis, Tahun, Jurnal/Penerbit, Vol/No/Halaman, ISSN/ISBN, DOI, Indeksasi terverifikasi) dan tombol `Sumber Resmi` / `Unduh Naskah`.

### 9.4 Portofolio Profesional (`/portofolio-profesional` dan 4 subhalaman)
- **Landing `/portofolio-profesional`:** Subnavigasi tab teks bersih (Editor & Reviewer, HKI, Sertifikasi & Pelatihan, Penghargaan) di bawah header. Keempat bagian ditampilkan sebagai daftar editorial ringkas dengan garis pemisah tipis dan badge status bermakna (`Granted`, `Registered`, `Reviewer`, `Workshop`, dll.).
- **HKI (`/portofolio-profesional/hki`):** Mempertahankan filter jenis HKI & status hukum resmi, dengan penyajian baris yang jelas memisahkan nomor permohonan/sertifikat, tanggal, pencipta, pemegang hak, dan tautan verifikasi resmi.

### 9.5 Karya Digital (`/karya-digital` dan `/karya-digital/{slug}`)
- **Index (`/karya-digital`):**
  - Filter bar tetap (Jenis Karya, Lingkungan Deployment, Kata Kunci) dengan desain lebih rata dan ringkas.
  - Daftar proyek menggunakan **grid 2 kolom** pada tablet/desktop (`grid-cols-1 md:grid-cols-2 gap-8`) agar setiap karya memiliki ruang untuk screenshot 16:10 (`object-cover` atau `object-contain` yang rapi), judul serif terpilih, ringkasan 2-3 baris, serta pemisahan visual yang jelas antara **Lingkungan Deployment** (`deployment_environment`) dan **Mode Akses** (`access_mode`) sebagai dua informasi berbeda (tidak menumpuk 3 pill badge sekaligus di atas judul: tampilkan tipe karya sebagai teks kecil di atas judul, sementara dua penanda terpisah untuk Lingkungan Deployment dan Mode Akses diletakkan di baris metadata bawah bersama tahun dan tombol `Buka Aplikasi` hanya jika `canShowOpenAppButton()` bernilai true).
- **Detail (`/karya-digital/{slug}`):**
  - Grid 8/4: kolom kiri menampilkan screenshot utama (dengan `fetchpriority="high"`), deskripsi & fitur (`editorial-prose`), galeri screenshot 2 kolom, dan daftar tim/kolaborasi. Kolom kanan menampilkan panel `surface-soft` berisi spesifikasi terpisah (`Visibilitas Portofolio`, `Lingkungan Deployment`, `Mode Akses`, `Status Pengembangan`, `Peran`, `Rilis/Versi`, `Platform`, `Tech Stack`) serta tombol aksi resmi yang relevan.

### 9.6 Artikel (`/artikel` dan `/artikel/{slug}`)
- **Index (`/artikel`):** Beralih dari grid 3 kolom kartu ke **daftar editorial** (1 kolom lebar `max-w-[820px]` atau 2 kolom dengan thumbnail opsional di sisi kanan/kiri) agar terasa seperti halaman *Writing* seorang akademisi, bukan blog kartu generik. Setiap baris memuat kategori, tanggal terbit, waktu baca (jika ada), judul serif terpilih, dan cuplikan 1-2 kalimat.
- **Detail (`/artikel/{slug}`):** Mempertahankan struktur `max-w-[820px]` yang sudah sangat baik, ditingkatkan dengan tipografi serif terpilih (`Newsreader` / `Lora`) untuk judul dan isi artikel (`18px`, `line-height: 1.75`, `max-w-[65ch]`), gambar unggulan di bawah header tanpa sudut membulat berlebihan (`rounded-md`), dan daftar topik terkait di bagian bawah.

### 9.7 Kontak (`/kontak`)
- Tetap 100% tanpa contact form (sesuai batasan MVP). Menggunakan tata letak 2 kolom bersih di atas `canvas` dengan panel `surface` berborder `1px`: kolom kiri untuk email publik (jika tersedia), afiliasi, dan lokasi kantor; kolom kanan untuk daftar tautan profil akademik eksternal yang terverifikasi.

---

## 10. Component Redesign Proposal

| Komponen | Desain Saat Ini | Desain Usulan (Contemporary Academic Editorial) | Alasan (R-31) |
|---|---|---|---|
| **Header & Navigasi** | 8 link sejajar dalam bar putih `h-[72px]` dengan `backdrop-blur`. | Bar solid/halus `bg-canvas/95` dengan garis bawah `1px solid line` (tanpa shadow). Mempertahankan 8 item navigasi sesuai `docs/02-SITEMAP.md` tanpa menambah atau menghapus route. Di desktop `>=1024px`, tautan memakai `Source Sans 3` `15px` dengan indikator garis bawah `accent-blue` aktif. Mobile (`<1024px`) memakai tombol `Menu` berlabel dan `<dialog>` drawer aksesibel. | Menyatukan nuansa editorial header dengan kanvas hangat sambil menjaga kepatuhan penuh pada sitemap. |
| **Footer** | Latar `bg-brand-950` (gelap pekat). | Latar `bg-surface-soft` (`#F3EFE6`) dengan `border-t border-line` dan teks `ink`/`body`. Memuat 3 kolom (Identitas + email publik, Navigasi utama, Profil eksternal) dan baris copyright bawah dengan tautan CV publik jika tersedia. | Menghindari blok navy korporat yang berat dan menjaga kesatuan nada warm paper hingga bagian akhir halaman. |
| **Page Header** | `bg-surface`, `rounded-xl` tombol aksi, breadcrumb. | Latar `canvas` atau `surface` dengan `border-b border-line`, H1 serif terpilih (`Newsreader` / `Lora`) `30-40px` weight `500`, deskripsi `max-w-[65ch]`. Tombol subnavigasi di halaman induk (`Profil`, `Tridarma`, `Portofolio`) diubah menjadi strip tab garis bawah yang bersih, bukan deretan tombol kotak. | Membedakan navigasi subbagian dari tombol aksi utama (CTA). |
| **Editorial List Row** | Di dalam kotak `rounded-xl border border-line bg-surface divide-y`. | Daftar langsung di atas kanvas atau permukaan lembut tanpa kotak pembungkus luar yang membulat; dipisahkan oleh `border-b border-line` tipis dengan padding vertikal lega (`py-6`). | Menghilangkan efek "nested boxes" dan memberi ruang napas editorial. |
| **Filter Bar** | Kotak `rounded-xl border bg-surface p-5`. | Panel rata `border border-line rounded-md bg-surface p-4` dengan label jelas di atas input (`Source Sans 3` `13px` semibold) dan tombol reset teks yang bersih. | Konsisten dengan radius tegas (`6px`) dan menjaga fokus pada daftar hasil di bawahnya. |
| **Status Badge** | Pill kecil `rounded-md` dengan warna semantic. | Tetap `rounded` (`4px`), tanpa uppercase berlebihan dan tanpa dot animasi; hanya dipakai untuk status bermakna (status HKI, status hibah, deployment/akses Karya Digital, indeksasi terverifikasi). | Mematuhi R-09 dan R-31. |
| **Empty State** | Kotak `rounded-xl bg-surface p-8`. | Blok teks tenang berborder kiri `border-l-2 border-line pl-5 py-4` (atau kotak tipis `rounded-md`) yang menjelaskan penyebab kosong dan aksi reset filter jika ada. | Tidak membebani halaman kosong dengan kartu besar. |

---

## 11. Responsive Design Strategy

Mengacu pada `antislop-layoutmobile` dan R-03:

1. **Tiga State Breakpoint Nyata (bukan hanya mobile vs desktop):**
   - **Mobile (`< 640px`):** 1 kolom penuh, padding horizontal `20px`, Hero menempatkan teks identitas di atas dan potret di bawah (atau potret ringkas di atas dengan `aspect-[4/4]`), filter form menumpuk vertikal dengan seluruh input/select `min-h-[44px]`, tombol dan tautan memiliki target sentuh minimum `44x44px` dengan jarak `>= 8px`.
   - **Tablet (`640px - 1023px`):** 2 kolom untuk grid Karya Digital, filter form 2x2, metadata detail tetap nyaman tanpa kolom sempit.
   - **Desktop (`>= 1024px`):** Layout 12-kolom aktif, sidebar detail `lg:col-span-4` menjadi `sticky top-24` agar metadata bibliografis/spesifikasi tetap mudah dijangkau saat membaca abstrak atau deskripsi panjang.
2. **Pencegahan Overflow & Long Strings:**
   - Seluruh link DOI, URL resmi, dan judul panjang wajib memiliki `min-width: 0` pada flex/grid child dan `overflow-wrap: break-word` agar tidak memecah layout ponsel `360px`.
   - Gambar menggunakan `width`, `height`, dan `max-w-full` untuk mencegah Cumulative Layout Shift (CLS) dan horizontal scroll.
3. **Navigasi Mobile:**
   - Tetap menggunakan `<dialog>` drawer dengan tombol `Menu` berlabel (bukan hamburger polos tanpa teks), fokus otomatis saat dibuka, penutupan dengan `Escape` dan klik backdrop, serta tombol `Unduh CV (PDF)` di dalam drawer jika file publik tersedia.

---

## 12. Implementation Priority

Implementasi redesign dilakukan bertahap tanpa menyentuh backend, database, controller, route, atau Filament CMS:

1. **Fase 1: Foundation, Tokens & Tipografi**
   - Mengunci pilihan font serif (`Newsreader` atau `Lora`) bersama `Source Sans 3` setelah persetujuan pemilik proyek, lalu memperbarui pemuatan font di `resources/views/components/layouts/public.blade.php` dengan `display=swap`.
   - Memperbarui token warna (`#FAF8F3`, `#1F242B`, `#355C7D`, `#F3EFE6`, `#DED8CC`), variabel font, skala `.editorial-prose`, dan aturan radius/border di `resources/css/app.css`.
   - Memperbarui `DESIGN.md` agar tetap sinkron sebagai sumber kebenaran visual (setelah proposal dan font disetujui).
2. **Fase 2: Global Shell & Shared Components**
   - Menyelaraskan `header.blade.php`, `footer.blade.php`, `page-header.blade.php`, `status-badge.blade.php`, dan `empty-state.blade.php`.
3. **Fase 3: Homepage & Halaman Daftar Editorial**
   - Redesign `public/home.blade.php` (ritme bervariasi, penghapusan kotak berlebih).
   - Penyelarasan `publications/index.blade.php`, `articles/index.blade.php`, dan `tridarma/grants-index.blade.php`.
4. **Fase 4: Karya Digital, Profil, Tridarma, Portofolio Profesional & Detail Pages**
   - Redesign `digital-works/index.blade.php` (grid 2 kolom, pemisahan badge yang bersih) dan `digital-works/show.blade.php`.
   - Penyelarasan `profile/*`, `tridarma/*`, `professional/*`, `publications/show.blade.php`, `articles/show.blade.php`, dan `contact.blade.php`.
5. **Fase 5: Verifikasi Lintas Layar, Aksesibilitas & Test Suite**
   - Uji visual pada lebar `360px`, `390px`, `768px`, `1024px`, dan `1440px`.
   - Jalankan `npm run build` dan `php artisan test` untuk memastikan nol regresi pada seluruh rute publik dan fitur.

---

## 13. Potential Risks

1. **FOUT (Flash of Unstyled Text) atau keterlambatan font eksternal:** Memuat dua keluarga font (serif terpilih `Newsreader` atau `Lora` + `Source Sans 3`) dari Google Fonts dapat menyebabkan pergeseran tata letak sementara jika koneksi lambat. *Mitigasi:* Gunakan `preconnect`, `display=swap`, dan fallback sistem yang metriknya dekat (`Georgia` untuk serif, `system-ui` untuk sans), atau pertimbangkan self-host font di `public/fonts/` bila dibutuhkan di fase lanjutan.
2. **Kontras warna hangat (`#FAF8F3`) dengan teks muted atau status badge:** Latar krem hangat sedikit menurunkan luminansi dibanding putih murni `#FFFFFF`. *Mitigasi:* Seluruh token `muted` (`#5C626B`) dan warna teks badge harus diverifikasi rasio kontrasnya `>= 4.5:1` di atas `#FAF8F3` maupun `#F3EFE6`.
3. **Kepadatan menu desktop pada lebar `1024px-1180px`:** 8 tautan navigasi utama dengan font `15px` dapat memicu wrapping jika nama/padding terlalu lebar. *Mitigasi:* Atur `whitespace-nowrap`, `text-sm` (`14px-15px`), dan `gap`/`px` yang terukur pada `lg`, serta uji langsung pada lebar `1024px`.
4. **Ketidaksinkronan antara `DESIGN.md` lama dan implementasi baru:** `AGENTS.md` mewajibkan UI mengikuti `DESIGN.md`. *Mitigasi:* Sebelum mulai implementasi Fase 1, perbarui `DESIGN.md` terlebih dahulu atas persetujuan pemilik proyek agar tetap menjadi satu-satunya sumber kebenaran.

---

## 14. Acceptance Criteria

Redesign dinyatakan selesai dan lulus apabila seluruh kriteria berikut terpenuhi:
1. **Identitas Visual:** Seluruh halaman publik konsisten menggunakan palet *warm paper* (`#FAF8F3`), teks dark neutral (`#1F242B`/`#2E343D`), aksen muted blue (`#355C7D`), permukaan sekunder soft neutral (`#F3EFE6`), tipografi serif terpilih (`Newsreader` atau `Lora`) untuk heading/judul editorial, dan `Source Sans 3` untuk UI/metadata, tanpa gradient dekoratif, tanpa `box-shadow` berlebih pada kartu, dan tanpa pola kotak bersarang.
2. **Fungsionalitas Utuh:** Tidak ada perubahan pada database, model, controller, route, Filament admin, alur status `Published`, filter pencarian, mekanisme `/cv`, maupun aturan visibilitas Karya Digital (`canShowOpenAppButton()`, pemisahan status deployment vs akses).
3. **Aksesibilitas (WCAG AA & Keyboard):** Kontras teks normal `>= 4.5:1`, teks besar `>= 3:1`, seluruh kontrol interaktif memiliki `min-h-[44px]`/`min-w-[44px]`, navigasi `Tab` dan focus-visible jelas, serta mobile `<dialog>` drawer beroperasi penuh dengan keyboard (`Escape` untuk menutup).
4. **Responsivitas:** Terverifikasi tanpa horizontal overflow dan tanpa elemen terpotong pada lebar `360px`, `390px`, `768px`, `1024px`, dan `1440px`.
5. **Anti-Slop & Test Suite:** Lulus pemeriksaan `antislop` (tidak ada em dash, angka fiktif, badge hiasan, atau tombol mati) serta seluruh automated test (`php artisan test`) dan asset build (`npm run build`) berjalan sukses tanpa error.
