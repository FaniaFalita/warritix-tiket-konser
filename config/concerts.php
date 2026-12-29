<?php

/*
|--------------------------------------------------------------------------
| Data konser WARRITIX
|--------------------------------------------------------------------------
| Simpan file ini di: config/concerts.php
| Data sementara (sebelum memakai database). Ubah isinya sesuai kebutuhan.
*/

return [

    // Jumlah kursi per baris pada denah
    'seats_per_row' => 10,

    // Jenis tiket. Harga akhir = harga dasar konser + 'extra'
    'ticket_types' => [
        'festival' => [
            'label'       => 'Festival',
            'extra'       => 0,
            'description' => 'Bagian belakang, pilihan paling terjangkau.',
            'perks'       => ['Akses ke seluruh pertunjukan', 'Area belakang'],
            'rows'        => ['I', 'J', 'K', 'L'],
        ],
        'silver' => [
            'label'       => 'Silver',
            'extra'       => 100000,
            'description' => 'Bagian tengah dengan pandangan panggung yang jelas.',
            'perks'       => ['Area tengah', 'Pandangan panggung jelas'],
            'rows'        => ['F', 'G', 'H'],
        ],
        'gold' => [
            'label'       => 'Gold',
            'extra'       => 300000,
            'description' => 'Dekat panggung dengan jalur masuk khusus.',
            'perks'       => ['Dekat panggung', 'Jalur masuk khusus'],
            'rows'        => ['C', 'D', 'E'],
        ],
        'vip' => [
            'label'       => 'VIP',
            'extra'       => 650000,
            'description' => 'Barisan terdepan dengan fasilitas terbaik.',
            'perks'       => ['Barisan terdepan', 'Akses VIP lounge', 'Jalur masuk khusus'],
            'rows'        => ['A', 'B'],
        ],
    ],

    // Syarat & ketentuan (tampil di halaman detail)
    'terms' => [
        'Setiap pembelian maksimal 6 tiket per transaksi.',
        'Tiket yang sudah dibeli tidak dapat dikembalikan atau ditukar, kecuali konser dibatalkan oleh penyelenggara.',
        'Pengunjung wajib membawa e-ticket dan kartu identitas yang valid saat masuk ke venue.',
        'Dilarang membawa makanan, minuman, kamera profesional, senjata tajam, dan barang berbahaya.',
        'Penyelenggara berhak mengubah jadwal, susunan acara, atau pengisi acara sewaktu-waktu.',
        'Pintu venue dibuka 2 jam sebelum acara dimulai. Pengunjung yang terlambat tidak mendapat penggantian.',
        'Dengan membeli tiket, pembeli dianggap telah membaca dan menyetujui seluruh syarat dan ketentuan.',
    ],

    // Daftar konser (key = slug yang dipakai di URL)
    'events' => [

        'summer-music-festival' => [
            'name'        => 'Summer Music Festival',
            'artist'      => 'Various Artists',
            'location'    => 'Jakarta International Stadium',
            'date'        => '15 December 2026',
            'time'        => '16:00 WIB',
            'category'    => 'Festival',
            'price'       => 350000,
            'poster'      => 'poster-one',
            'tag'         => 'POPULAR',
            'poster_text' => 'MUSIC FESTIVAL',
            'description' => 'A spectacular music festival featuring live performances, unforgettable moments, and amazing stage production.',
        ],

        'live-in-harmony' => [
            'name'        => 'Live in Harmony',
            'artist'      => 'Harmony Live',
            'location'    => 'ICE BSD, Tangerang',
            'date'        => '20 December 2026',
            'time'        => '19:00 WIB',
            'category'    => 'Pop',
            'price'       => 450000,
            'poster'      => 'poster-two',
            'tag'         => 'NEW EVENT',
            'poster_text' => 'LIVE IN HARMONY',
            'description' => 'An exciting pop concert with beautiful live performances and a memorable atmosphere.',
        ],

        'after-hours-concert' => [
            'name'        => 'After Hours Concert',
            'artist'      => 'After Hours',
            'location'    => 'Jakarta Convention Center',
            'date'        => '10 January 2027',
            'time'        => '19:30 WIB',
            'category'    => 'R&B',
            'price'       => 550000,
            'poster'      => 'poster-three',
            'tag'         => 'SPECIAL EVENT',
            'poster_text' => 'AFTER HOURS',
            'description' => 'Experience a special R&B music night with a cozy atmosphere and outstanding live performances.',
        ],

    ],
];