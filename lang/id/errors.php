<?php

return [
    'app_name' => 'Portofolio Akademik',
    'actions' => [
        'back_home' => 'Kembali ke Beranda',
        'search_portfolio' => 'Cari di Portofolio',
        'retry' => 'Muat Ulang Halaman',
    ],
    '404' => [
        'code' => '404',
        'label' => 'Halaman Tidak Ditemukan',
        'title' => 'Halaman yang Anda tuju tidak tersedia',
        'description' => 'Tautan mungkin sudah berubah, dipindahkan, atau tidak dipublikasikan. Anda dapat kembali ke beranda atau menelusuri arsip akademik melalui pencarian.',
    ],
    '500' => [
        'code' => '500',
        'label' => 'Gangguan Server',
        'title' => 'Terjadi kendala pada sistem',
        'description' => 'Permintaan Anda belum dapat diproses saat ini. Silakan muat ulang beberapa saat lagi atau kembali ke halaman utama.',
    ],
    '503' => [
        'code' => '503',
        'label' => 'Pemeliharaan Terjadwal',
        'title' => 'Situs sedang dalam pemeliharaan',
        'description' => 'Kami sedang melakukan pembaruan sistem untuk menjaga keandalan layanan. Silakan kunjungi kembali beberapa saat lagi.',
    ],
];
