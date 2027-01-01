<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Author;
use App\Models\Profile;
use App\Models\Publication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScholarPublicationSeeder extends Seeder
{
    private const SCHOLAR_PROFILE_URL = 'https://scholar.google.com/citations?user=0N4FFn0AAAAJ&hl=id';

    public function run(): void
    {
        DB::transaction(function (): void {
            $profile = Profile::query()
                ->where('full_name', 'Suhadi Parman')
                ->first() ?? Profile::query()->first();

            if ($profile === null) {
                $profile = Profile::query()->create([
                    'full_name' => 'Suhadi Parman',
                    'google_scholar_url' => self::SCHOLAR_PROFILE_URL,
                ]);
            }

            $ownerAuthor = Author::query()->updateOrCreate(
                ['slug' => 'suhadi-parman'],
                [
                    'full_name' => 'Suhadi Parman',
                    'google_scholar_url' => self::SCHOLAR_PROFILE_URL,
                    'is_owner' => true,
                ]
            );

            $now = now();

            foreach ($this->publications() as $item) {
                $slug = Str::limit(Str::slug($item['title']), 255, '');
                $slug = rtrim($slug, '-');

                $publication = Publication::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'profile_id' => $profile->id,
                        'title' => $item['title'],
                        'publication_type' => $item['publication_type'],
                        'publication_year' => $item['publication_year'],
                        'journal_or_publisher' => $item['journal_or_publisher'],
                        'volume' => $item['volume'],
                        'issue' => $item['issue'],
                        'pages' => $item['pages'],
                        'official_url' => $item['official_url'],
                        'is_indexing_verified' => false,
                        'show_abstract_publicly' => true,
                        'featured' => false,
                        'status' => ContentStatus::Published,
                        'published_at' => $now,
                    ]
                );

                $syncData = [];
                foreach ($item['authors'] as $index => $authorName) {
                    if ($this->isOwnerName($authorName)) {
                        $author = $ownerAuthor;
                    } else {
                        $authorSlug = Str::slug($authorName);
                        if ($authorSlug === '') {
                            continue;
                        }
                        $author = Author::query()->firstOrCreate(
                            ['slug' => $authorSlug],
                            [
                                'full_name' => $authorName,
                                'is_owner' => false,
                            ]
                        );
                    }

                    $syncData[$author->id] = [
                        'author_order' => $index + 1,
                        'is_corresponding' => false,
                    ];
                }

                $publication->authors()->sync($syncData);
            }
        });
    }

    private function isOwnerName(string $name): bool
    {
        $normalized = Str::lower(trim($name));

        return in_array($normalized, ['s parman', 'suhadi parman'], true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function publications(): array
    {
        return [
            [
                'title' => 'Penerapan artificial intelligence pada media desain grafis menggunakan analisis interpretasi edmund feldman',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '14',
                'issue' => '1',
                'pages' => '66-78',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:u5HHmVD_uO8C',
                'authors' => ['I Rachmawati', 'DF Rosyid', 'S Parman', 'YA Solihah', 'GM Putra'],
            ],
            [
                'title' => 'Sistem kendali alat pemberi pakan kucing otomatis menggunakan modul nodemcu',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2021,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '11',
                'issue' => '2',
                'pages' => '166-177',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:u-x6o8ySG0sC',
                'authors' => ['H Abbas', 'K Kusnadi', 'W Ilham', 'S Parman'],
            ],
            [
                'title' => 'Rancang bangun sistem informasi manajemen aset menggunakan metode straight line (studi kasus: SMK Samudra Nusantara Cirebon)',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Informatika dan Teknik Elektro Terapan',
                'volume' => '12',
                'issue' => '1',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:8k81kl-MbHgC',
                'authors' => ['Y Purnama', 'P Sokibi', 'S Parman'],
            ],
            [
                'title' => 'Ambient media advertisement of catur insan cendekia university to improve brand awareness',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'ADI Journal on Recent Innovation (AJRI)',
                'volume' => '5',
                'issue' => '1Sp',
                'pages' => '97-110',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:QIV2ME_5wuYC',
                'authors' => ['D Iriani', 'S Parman', 'AF Hafizh', 'I Rachmawati', 'YA Solihah'],
            ],
            [
                'title' => 'Penggunaan Teknologi augmented reality untuk Meningkatkan Pengalaman Pelanggan Dalam pemasaran produk real estate',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '13',
                'issue' => '2',
                'pages' => '189-200',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:qxL8FJ1GzNcC',
                'authors' => ['S Parman', 'R Fahrudin', 'MA Lesmana', 'PSR Putra'],
            ],
            [
                'title' => 'Seminar makna keindahan dalam visual karya fotografi seni pada pameran seni rupa kuningan Biennale Niaga',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2022,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '1',
                'issue' => '1',
                'pages' => '36-44',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:YsMSGLbcyi4C',
                'authors' => ['I Rachmawati', 'D Iriani', 'AS Mutohari', 'YA Solihah', 'S Parman'],
            ],
            [
                'title' => 'Rancang Bangun Sistem Penyemprot Disinfektan Otomatis Berbasis IoT Untuk Mencegah Penyebaran Virus Corona',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2022,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '12',
                'issue' => '1',
                'pages' => '33-43',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:9ZlFYXVOiuMC',
                'authors' => ['H Hartati', 'L Dahlia', 'K Kusnadi', 'V Asih', 'P Sokibi', 'S Parman'],
            ],
            [
                'title' => 'Rancang Bangun Sistem Informasi Manajemen Aset Menggunakan Metode Straight Line (Penyusutan Garis Lurus)(Studi Kasus: Smk Samudra Nusantara Cirebon)',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'JITET (Jurnal Inform. dan Tek. Elektro Ter.',
                'volume' => '12',
                'issue' => '1',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:HDshCWvjkbEC',
                'authors' => ['Y Purnama', 'P Sokibi', 'S Parman'],
            ],
            [
                'title' => 'Perancangan Media Promosi Website Desa Wisata Sitiwinangun',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '13',
                'issue' => '1',
                'pages' => '81-88',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:3fE2CSJIrl8C',
                'authors' => ['N Sutisna', 'AS Mutohari', 'A Wijaya', 'I Rachmawati', 'S Parman', 'D Iriani'],
            ],
            [
                'title' => 'Food photography training with natural light concept using smartphone at SMKN 2 Cirebon City',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2022,
                'journal_or_publisher' => 'Community Empowerment',
                'volume' => '7',
                'issue' => '6',
                'pages' => '1110-1114',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:ULOm3_A8WrAC',
                'authors' => ['K Kusnadi', 'I Rachmawati', 'S Parman', 'A Wijaya', 'R Fahrudin', 'M Asfi'],
            ],
            [
                'title' => 'Sosialisasi Permainan Edukatif dalam Meningkatkan Konsentrasi Belajar Melalui Bermain untuk Pendidikan Anak Usia Dini pada PAUD Nursalam Kab. Cirebon',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2022,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '1',
                'issue' => '1',
                'pages' => '94-102',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:eQOLeE2rZwMC',
                'authors' => ['G Amaliyah', 'D Iriani', 'I Rachmawati', 'AS Mutohari', 'YA Solihah', 'S Parman'],
            ],
            [
                'title' => 'Perancangan E-Book Interaktif sebagai Media Informasi Koleksi:(Studi Kasus: Museum Sandi)',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2025,
                'journal_or_publisher' => 'Filosofi: Publikasi Ilmu Komunikasi, Desain, Seni Budaya',
                'volume' => '2',
                'issue' => '2',
                'pages' => '26-38',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:KlAtU1dfN6UC',
                'authors' => ['EW Sari', 'S Parman', 'R Fahrudin'],
            ],
            [
                'title' => 'Peningkatan Kinerja Mitra Usaha S3Shop Melalui Digitalisasi Sistem Persediaan Barang dan Optimalisasi Pemasaran E-Commerce Produk Brand Lokal',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2025,
                'journal_or_publisher' => 'Jurnal Abdi Insani',
                'volume' => '12',
                'issue' => '3',
                'pages' => '1074-1084',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:Zph67rFs4hoC',
                'authors' => ['A Supriyadi', 'R Fahrudin', 'S Parman', 'S Anugrah', 'F Hasyim', 'AO Arrahman'],
            ],
            [
                'title' => 'Perancangan Desain Karakter Untuk “Heart At War” Pada Leolit Games',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'SYNAKARYA-Jurnal Desain Komunikasi Visual',
                'volume' => '5',
                'issue' => '2',
                'pages' => '31-48',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:M3ejUd6NZC8C',
                'authors' => ['RA Malik', 'I Rachmawati', 'S Parman'],
            ],
            [
                'title' => 'Pendampingan Pengemasan Dan Pemasaran Produk Sayuran Organik Dan Budidaya Lele Secara Aquaponik Di Yayasan Harapanku Kota Cirebon',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Abdi Nusa: Jurnal Pengabdian Kepada Masyarakat',
                'volume' => '4',
                'issue' => '1',
                'pages' => '91-96',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:dhFuZR0502QC',
                'authors' => ['C Lukita', 'S Parman', 'M Asfi'],
            ],
            [
                'title' => 'Sosialisasi dan Pendampingan Table Manner untuk Anak-Anak Difabel',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Yumary: Jurnal Pengabdian kepada Masyarakat',
                'volume' => '4',
                'issue' => '3',
                'pages' => '317-326',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:7PzlFSSx8tAC',
                'authors' => ['C Lukita', 'S Akbari', 'GNDP Gitama', 'L Magdalena', 'K Kusnadi', 'S Parman'],
            ],
            [
                'title' => 'Exploring the Boundaries of Creativity in the Digital Age by Understanding the Impact and Implications of AI Work in Photography Competitions',
                'publication_type' => PublicationType::ConferencePaper,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Proceeding of Internasional Seminar on Arts, Artificial Intelligence …',
                'volume' => null,
                'issue' => null,
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:4TOpqqG69KYC',
                'authors' => ['I Rachmawati', 'S Parman', 'YA Solihah'],
            ],
            [
                'title' => 'Kegiatan sosial pemberdayaan kreatifitas anak-anak penyandang disabilitas melalui program handycraft',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '2',
                'issue' => '3',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:W7OEmFMy1HYC',
                'authors' => ['S Pranata', 'S Suwandi', 'K Kusnadi', 'DA Puspitarini', 'AE Surachman'],
            ],
            [
                'title' => 'The Design of the Drajat Cirebon Public Health Center Service Flow Video As Visitor Service Flow Information',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2022,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '1',
                'issue' => '2',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:Wp0gIr-vW9MC',
                'authors' => ['D Iriani', 'S Parman', 'K Kusnadi', 'I Rachmawati', 'Y Awalaturrohmah'],
            ],
            [
                'title' => 'Kansei Engineering Method Survey Paper in Designing and Implementing Market Needs',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2022,
                'journal_or_publisher' => 'Devotion: Journal of Research and Community Service',
                'volume' => '3',
                'issue' => '3',
                'pages' => '234-249',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:2osOgNQ5qMEC',
                'authors' => ['S Parman', 'D Perdana', 'S Kurniawan', 'R Juanda'],
            ],
            [
                'title' => 'Design of Web-Based Smart Classroom Booking System Using Waterfall Method',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2025,
                'journal_or_publisher' => 'Journal of Applied Informatics Science',
                'volume' => '1',
                'issue' => '2',
                'pages' => '29-32',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:ZeXyd9-uunAC',
                'authors' => ['S Parman', 'KA Fernanda', 'MFK Asim', 'YA Romadon', 'MA Rizky'],
            ],
            [
                'title' => 'PERANCANGAN USER INTERFACE WEBSITE SEBAGAI SARANA PERNJUALAN PADA KYZER PRINTING',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '14',
                'issue' => '2',
                'pages' => '163-169',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:WF5omc3nYNoC',
                'authors' => ['S Parman', 'I Rachmawati', 'DF Rosyid', 'YA Solihah', 'VD Kartika', 'T Khodijah'],
            ],
            [
                'title' => 'Perancangan User Interface Aplikasi Pemesanan Dapoer Mbahh Berbasis Mobile Dengan Pendekatan Design Thinking Untuk Meningkatkan Efisiensi Operasional',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Teknologi Informasi dan Komunikasi (TIKomSiN)',
                'volume' => '12',
                'issue' => '2',
                'pages' => '42-48',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:5nxA0vEk-isC',
                'authors' => ['IF Roestamadji', 'K Kusnadi', 'R Fahrudin', 'S Parman'],
            ],
            [
                'title' => 'PEMBUATAN 3D KARAKTER DESAIN MENGGUNAKAN TEKNIK LOD UNTUK OPTIMASI PADA GAME MOBILE',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Teknologi Informasi dan Komunikasi (TIKomSiN)',
                'volume' => '12',
                'issue' => '2',
                'pages' => '16-25',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:9yKSN-GCB0IC',
                'authors' => ['AR Arianto', 'K Kusnadi', 'S Parman'],
            ],
            [
                'title' => 'MENINGKATKAN SELF-CONFIDENCE ANAK-ANAK BERKEBUTUHAN KHUSUS MELALUI KEGIATAN FASHION SHOW “BEAUTY IN IMPERFECTION” PADA PERINGATAN HARI DOWN SYNDROME INTERNASIONAL',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'Pedamas (Pengabdian Kepada Masyarakat)',
                'volume' => '1',
                'issue' => '04',
                'pages' => '666-676',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:UeHWp8X0CEIC',
                'authors' => ['C Lukita', 'K Kusnadi', 'S Parman', 'R Fahrudin', 'S Suwandi', 'T Turini'],
            ],
            [
                'title' => 'Kegiatan sosial pemberdayaan anak-anak penyandang disabilitas dalam peningkatan life skill melalui akuaponik',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '2',
                'issue' => '2',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:Y0pCki6q_DkC',
                'authors' => ['A Amroni', 'IR Dewi', 'R Fahrudin', 'P Sokibi', 'A Sevtiana', 'S Parman'],
            ],
            [
                'title' => 'SURVEY PAPER METODE KANSEI ENGINEERING DALAM PERANCANGAN DAN IMPLEMENTASI KEBUTUHAN PASAR',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2021,
                'journal_or_publisher' => 'NUSANTARA: Jurnal Ilmu Pengetahuan Sosial',
                'volume' => '8',
                'issue' => '8',
                'pages' => '2612-2625',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:YOwf2qJgpHMC',
                'authors' => ['S Parman', 'D Perdana', 'S Kurniawan', 'R Juanda'],
            ],
            [
                'title' => 'Lecturer-Student Collaboration in Assisting the Implementation of a Progressive Web App-Based Point of Sales System in a Retail MSMe',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'journal_or_publisher' => 'Journal of Applied Community Service',
                'volume' => '2',
                'issue' => '2',
                'pages' => '62-72',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:TQgYirikUcIC',
                'authors' => ['GK Nufus', 'O Arnilia', 'A Pamudji', 'S Malikha', 'M Ashim', 'R Injani'],
            ],
            [
                'title' => 'Sistem Informasi Penyusunan Modul Berbasis Web pada Program PJJ UIN SSC',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'journal_or_publisher' => 'INTI TALAFA',
                'volume' => '18',
                'issue' => '2',
                'pages' => '213-228',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:mB3voiENLucC',
                'authors' => ['HG Sokid', 'Suhadi Parman', 'Layli Hardiyanti', 'Lasiah Lasiah'],
            ],
            [
                'title' => 'Perancangan dan Implementasi Sistem Informasi Manajemen Operasional dan Penggajian Berbasis Web Menggunakan Model Waterfall',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'journal_or_publisher' => 'Infotek: Jurnal Informatika dan Teknologi',
                'volume' => '9',
                'issue' => '2',
                'pages' => '764-775',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:-f6ydRqryjwC',
                'authors' => ['S Parman', 'GK Nufus', 'K Gunardi', 'MI Wilsa'],
            ],
            [
                'title' => 'Design of a Web-Based Academic Information System Using the Zachman Framework: A Case Study at MAN 4 Cirebon',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'journal_or_publisher' => 'Journal of Applied Digital and Information Systems',
                'volume' => '1',
                'issue' => '1',
                'pages' => '37-45',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:hC7cP41nSMkC',
                'authors' => ['A Irfansyah', 'DPA Putra', 'J Juliana', 'RMRP Ardiningrat', 'M Febima'],
            ],
            [
                'title' => 'IMPLEMENTASI TEKNOLOGI VIRTUAL REALITY SEBAGAI MEDIA PEMBELAJARAN INTERAKTIF DALAM MENINGKATKAN PEMAHAMAN SISTEM TATA SURYA PADA SISWA SEKOLAH DASAR',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'journal_or_publisher' => 'Jurnal Digit: Digital of Information Technology',
                'volume' => '16',
                'issue' => '1',
                'pages' => '61-70',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:qUcmZB5y_30C',
                'authors' => ['S Parman', 'I Rachmawati', 'YA Solihah', 'I Mubarok', 'S Salsabila'],
            ],
            [
                'title' => 'Redesain Logo Band Regian Music dalam Upaya Meningkatkan Nilai Profesionalitas Visual',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2025,
                'journal_or_publisher' => 'Filosofi: Publikasi Ilmu Komunikasi, Desain, Seni Budaya',
                'volume' => '2',
                'issue' => '2',
                'pages' => '15-25',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:hqOjcs7Dif8C',
                'authors' => ['D Apriyanto', 'S Parman', 'L Norhan'],
            ],
            [
                'title' => 'Analysis System of Forecasting on Egg Production and Demand Using the Least Square Method',
                'publication_type' => PublicationType::ConferencePaper,
                'publication_year' => 2025,
                'journal_or_publisher' => 'Cirebon Annual Multidiciplinary International Conference (CAMIC)',
                'volume' => null,
                'issue' => null,
                'pages' => '219-225',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:IWHjjKOFINEC',
                'authors' => ['C Nas', 'L Norhan', 'WN Dewi', 'S Parman', 'I Rachmawati', 'RF Daud'],
            ],
            [
                'title' => 'PERANCANGAN USER INTERFACE (UI) ELEKTRONIK STANDAR OPERASIONAL PROSEDUR (E-SOP) SEBAGAI UPAYA MENINGKATKAN EFISIENSI OPERASIONAL',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'JURNAL RUPA MATRA',
                'volume' => '3',
                'issue' => '1',
                'pages' => '79-88',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:ufrVoPGSRksC',
                'authors' => ['S Parman', 'YA Solihah'],
            ],
            [
                'title' => 'Penggunaan Metode Design Thinking dalam Pembuatan UI/UX Design Aplikasi Penjualan Juara Pedas Cirebon',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'As-Syirkah: Islamic Economic & Financial Journal',
                'volume' => '3',
                'issue' => '4',
                'pages' => '1881–1899-1881–1899',
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:Se3iqnhoufwC',
                'authors' => ['T Monika', 'P Sokibi', 'S Parman'],
            ],
            [
                'title' => 'Visual Brand Identity Counseling for Martabak Mini Sobirin as an Effort to Increase Brand Awareness',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2024,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '2',
                'issue' => '3',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:kNdYIx-mwKoC',
                'authors' => ['S Parman', 'A Wijaya', 'GMPGM Putra', 'DID Iriani', 'AS Mutohari', 'A Wahid'],
            ],
            [
                'title' => 'PELATIHAN ASPEK MARKETING MIX UNTUK USAHA KERAJINAN TANGAN BAGI IBU IBU RUMAH TANGGA KELURAHAN PEKALIPAN',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '1',
                'issue' => '3',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:LkGwnXOMwfcC',
                'authors' => ['S Pranata', 'S Parman', 'WE Septian', 'S Akbari', 'C Maretha'],
            ],
            [
                'title' => 'KEGIATAN EDUKASI DAN PRAKTIK AKUAPONIK UNTUK MENINGKATKAN LIFE SKILL DAN KEMANDIRIAN ANAK-ANAK PENYANDANG DISABILITAS',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2023,
                'journal_or_publisher' => 'Jurnal Pengabdian UCIC',
                'volume' => '2',
                'issue' => '2',
                'pages' => null,
                'official_url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=id&user=0N4FFn0AAAAJ&pagesize=100&citation_for_view=0N4FFn0AAAAJ:_FxGoFyzp5QC',
                'authors' => ['C Nas', 'L Magdalena', 'R Fahrudin', 'L Norhan', 'A Sevtiana', 'S Parman'],
            ],
        ];
    }
}
