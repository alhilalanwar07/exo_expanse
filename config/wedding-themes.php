<?php

/*
|--------------------------------------------------------------------------
| Manifest tema pernikahan
|--------------------------------------------------------------------------
|
| Satu entri per tema, dengan kunci yang sama dengan nama view-nya. Semua
| path relatif terhadap public/themes/<slug>/assets/.
|
| music       Musik bawaan bila pelanggan belum memilih (opsional)
| bank_logos  Potongan nama bank => logo. Nama yang lebih spesifik lebih dulu
| demo        Foto yang hanya tampil di mode demo, tidak pernah di undangan pelanggan
|
| Khusus tema yang memakai komponen <x-themes.wedding.*>:
|
| greeting    Salam pembuka di bagian mempelai (opsional)
| colors      Palet tema, menjadi variabel CSS --theme-<nama>. Pasangan teks dan
|             latarnya dijaga >= 4,5:1 oleh WeddingThemePaletteTest
| fonts       Keluarga font per peran: heading, body, script
| fonts_url   Stylesheet Google Fonts untuk keluarga di atas
| ornaments   Bentuk SVG yang diwarnai lewat CSS mask, dan tekstur. Yang dikenal
|             komponen bersama: corner (empat sudut) dan title (bawah judul)
|
| Asal dan lisensi setiap aset dicatat di docs/ASET_TEMA.md.
|
*/

return [

    '3d-silent-haven' => [
        'music' => 'media/Arsy-Widianto-Tiara-Andini-Terindah-Di-Dunia.mp3',
        'bank_logos' => [
            'bca syariah' => 'img/logo-bcas-full-color-1.png',
            'bcas' => 'img/logo-bcas-full-color-1.png',
            'bca' => 'img/1200px-Bank_Central_Asia.svg-1.png',
            'bni' => 'img/bank_bni-1.png',
            'aceh' => 'img/bank_bank-aceh-1.png',
        ],
        'demo' => [
            'groom' => 'img/IMG_0172.jpg',
            'bride' => 'img/IMG_0246.jpg',
            'cover' => 'img/IMG_9903-1.jpg',
            'quote' => 'img/IMG_0250.jpg',
            'closing' => 'img/IMG_9928-1.jpg',
            'gallery' => [
                'img/IMG_0065.jpg',
                'img/IMG_0085.jpg',
                'img/IMG_0098.jpg',
                'img/IMG_0110.jpg',
                'img/IMG_0146.jpg',
                'img/IMG_0160.jpg',
                'img/IMG_0172-6f8f52.jpg',
                'img/IMG_0198.jpg',
                'img/IMG_0250-b5823b.jpg',
                'img/IMG_0261.jpg',
            ],
            'stories' => [
                'img/IMG_9873-1.jpg',
                'img/IMG_9875.jpg',
                'img/IMG_9881.jpg',
            ],
        ],
    ],

    '3d-adat-bugis-02' => [
        'music' => '759IcESZZqg.mp3',
        'bank_logos' => [
            'bca syariah' => 'logo-bcas-full-color-1.png',
            'bcas' => 'logo-bcas-full-color-1.png',
            'bca' => '1200px-Bank_Central_Asia.svg-1.png',
            'bni' => 'bank_bni-1.png',
            'aceh' => 'bank_bank-aceh-1.png',
        ],
    ],

    'royal-gold' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'colors' => [
            'bg' => '#FDF8F0',
            'surface' => '#FFFDF9',
            'text' => '#3F382C',
            'heading' => '#7A5A12',
            'muted' => '#6B6150',
            'primary' => '#7A5A12',
            'on-primary' => '#FFFFFF',
            'accent' => '#C9A227',
            'border' => '#E3D5B4',
            'deep' => '#231A12',
            'on-deep' => '#F3E9D6',
            'deep-accent' => '#DDBB55',
        ],
        'fonts' => [
            'heading' => "'Cormorant Garamond', Georgia, serif",
            'body' => "'Montserrat', system-ui, sans-serif",
            'script' => "'Great Vibes', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Great+Vibes&family=Montserrat:wght@400;500;600&display=swap',
        'ornaments' => [
            'corner' => 'ornamen/sudut.svg',
            'title' => 'ornamen/hiasan.svg',
            'leather' => 'ornamen/kulit.webp',
        ],
        'demo' => [
            'groom' => 'foto/groom.webp',
            'bride' => 'foto/bride.webp',
            'cover' => 'foto/cover.webp',
            'quote' => 'foto/quote.webp',
            'closing' => 'foto/closing.webp',
            'gallery' => [
                'foto/galeri-2.webp',
                'foto/galeri-3.webp',
                'foto/galeri-1.webp',
                'foto/galeri-5.webp',
                'foto/galeri-6.webp',
                'foto/galeri-4.webp',
            ],
            'stories' => [
                'foto/galeri-1.webp',
                'foto/closing.webp',
                'foto/quote.webp',
            ],
        ],
    ],

];
