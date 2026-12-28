<?php

return [
    'meta' => [
        'title' => 'Roja Ijlal — Portofolio Mahasiswa Ilmu Komputer',
        'description' => 'Portofolio Roja Ijlal, mahasiswa Ilmu Komputer di Universitas Bina Bangsa Getsempena yang ingin menjadi developer dan sedang belajar membangun web dengan Laravel.',
        'og_description' => 'Mahasiswa Ilmu Komputer di Universitas Bina Bangsa Getsempena yang ingin menjadi developer dan sedang belajar membangun web dengan Laravel.',
        'author' => 'Roja Ijlal',
        'theme_color' => '#050b07',
        'locale' => 'id_ID',
        'asset_version' => '12',
    ],

    'profile' => [
        'brand_mark' => 'R',
        'first_name' => 'Roja',
        'last_name' => 'Ijlal',
        'full_name' => 'Roja Ijlal',
        'role' => 'Mahasiswa Ilmu Komputer',
        'campus' => 'Universitas Bina Bangsa Getsempena',
        'major' => 'Ilmu Komputer',
        'focus' => 'Menjadi developer',
        'learning' => 'Membangun web dengan Laravel',
        'hobby_summary' => 'Hiking, lari casual & badminton',
        'photo' => 'assets/img/roja-ijlal.jpg',
        'photo_alt' => 'Roja Ijlal duduk di atas batu di tepi laut sambil memancing dengan latar perbukitan hijau saat senja',
        'email' => 'ijlaloja0@gmail.com',
        'stickers' => [
            'Calon Developer',
            'Sedang belajar Laravel',
        ],
    ],

    'nav' => [
        ['label' => 'Tentang', 'href' => '#tentang', 'is_cta' => false],
        ['label' => 'Pendidikan', 'href' => '#pendidikan', 'is_cta' => false],
        ['label' => 'Kegiatan', 'href' => '#kegiatan', 'is_cta' => false],
        ['label' => 'Kontak', 'href' => '#kontak', 'is_cta' => true],
    ],

    'ticker' => [
        'Portofolio Roja Ijlal',
        'Mahasiswa Ilmu Komputer',
        'Calon Developer',
        'Sedang Belajar Laravel',
    ],

    'marquee' => [
        'Roja Ijlal',
        'Mahasiswa Ilmu Komputer',
        'Calon Developer',
        'Belajar Laravel',
    ],

    'education' => [
        [
            'num' => '01',
            'school' => 'Universitas Bina Bangsa Getsempena',
            'major' => 'Ilmu Komputer',
            'level' => 'Perguruan Tinggi',
            'delay' => 0,
        ],
        [
            'num' => '02',
            'school' => 'SMK Negeri 1 Aceh Barat Daya',
            'major' => null,
            'level' => 'Sekolah Menengah Kejuruan',
            'delay' => 50,
        ],
        [
            'num' => '03',
            'school' => 'MTSS Lama Inong',
            'major' => null,
            'level' => 'Sekolah Menengah Pertama',
            'delay' => 100,
        ],
        [
            'num' => '04',
            'school' => 'SD Negeri 1 Tegal Sari',
            'major' => null,
            'level' => 'Sekolah Dasar',
            'delay' => 150,
        ],
    ],

    'hiking' => [
        'num' => '01',
        'sticker' => 'Hiking',
        'title' => 'Hiking',
        'text' => 'Menjelajahi jalur pegunungan dan hutan untuk melatih daya tahan fisik, fokus, serta konsistensi dalam menghadapi setiap tantangan.',
        'tags' => ['Daya tahan', 'Fokus', 'Konsistensi'],
        'photos' => [
            [
                'modifier' => 'one',
                'src' => 'assets/img/kegiatan-hiking-1.jpg',
                'alt' => 'Roja Ijlal berdiri di atas bebatuan sambil memandang lembah dan barisan pegunungan',
                'caption' => 'Panorama lembah',
                'num' => '01',
            ],
            [
                'modifier' => 'two',
                'src' => 'assets/img/kegiatan-hiking-2.jpg',
                'alt' => 'Roja Ijlal beristirahat di atas akar pohon besar di tengah hutan berkabut',
                'caption' => 'Hutan berkabut',
                'num' => '02',
            ],
        ],
    ],

    'activities' => [
        [
            'num' => '02',
            'slug' => 'lari-casual',
            'theme' => 'orange',
            'title' => 'Lari Casual',
            'text' => 'Menjalani lari santai sebagai rutinitas untuk menjaga kebugaran, stamina, dan keseimbangan pikiran.',
            'image' => 'assets/img/kegiatan-lari-casual.jpg',
            'alt' => 'Roja Ijlal berlari santai di jalan pedesaan sambil merekam diri dengan ponsel',
            'caption' => 'Lari pagi',
            'delay' => 70,
        ],
        [
            'num' => '03',
            'slug' => 'badminton',
            'theme' => 'lime',
            'title' => 'Badminton',
            'text' => 'Bermain badminton untuk melatih refleks, fokus, dan sportivitas sekaligus menjaga kebugaran tubuh.',
            'image' => 'assets/img/kegiatan-badminton.jpg',
            'alt' => 'Roja Ijlal bermain badminton di lapangan indoor hijau dengan raket di tangan',
            'caption' => 'Di lapangan',
            'delay' => 140,
        ],
    ],

    'socials' => [
        [
            'platform' => 'whatsapp',
            'label' => 'WhatsApp',
            'handle' => '+62 822-4739-8109',
            'href' => 'https://wa.me/6282247398109',
        ],
        [
            'platform' => 'instagram',
            'label' => 'Instagram',
            'handle' => '@oja_ijlal',
            'href' => 'https://www.instagram.com/oja_ijlal',
        ],
        [
            'platform' => 'tiktok',
            'label' => 'TikTok',
            'handle' => '@ojaa2006',
            'href' => 'https://www.tiktok.com/@ojaa2006',
        ],
    ],
];
