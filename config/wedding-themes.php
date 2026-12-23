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
| words       Kalimat khas tradisi tema, dipakai selama pelanggan belum menulis kalimatnya
|             sendiri: cover, welcome, verse, verse_reference. Selalu dipakai: akad (judul
|             acara akad) dan farewell (salam penutup)
| arabic_verse    Teks Arab Ar-Rum 21, tampil hanya bila pelanggan memakai ayat itu (opsional)
| deep_sections   Bagian yang memakai warna gelap: hero, couple, countdown, gift.
|             Bila tidak ditulis: countdown dan gift
| chosen_primary  Warna Utama dari Builder mewarnai judul dan tombol (bawaan: tidak)
| colors      Palet tema, menjadi variabel CSS --theme-<nama>. Pasangan teks dan
|             latarnya dijaga >= 4,5:1 oleh WeddingThemePaletteTest
| fonts       Keluarga font per peran: heading, body, script. Peran lain yang hanya
|             dipakai satu tema boleh ditambah, menjadi --theme-font-<peran>
| fonts_url   Stylesheet Google Fonts untuk keluarga di atas
| ornaments   Bentuk SVG yang diwarnai lewat CSS mask, dan tekstur. Yang dikenal
|             komponen bersama: corner (empat sudut) dan title (bawah judul)
|
| Entri yang view-nya belum memakai komponen itu adalah draf: isinya tidak
| memengaruhi undangan sampai view temanya diganti.
|
| Asal dan lisensi setiap aset dicatat di docs/ASET_TEMA.md.
|
*/

// Bismillah and Ar-Rum 21
$arRum21 = "بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ\nوَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً";

// The same file names in every theme, though never the same photos
$demo = [
    'groom' => 'foto/groom.webp',
    'bride' => 'foto/bride.webp',
    'cover' => 'foto/cover.webp',
    'quote' => 'foto/galeri-1.webp',
    'closing' => 'foto/closing.webp',
    'gallery' => ['foto/galeri-1.webp', 'foto/galeri-2.webp', 'foto/galeri-3.webp', 'foto/galeri-4.webp'],
    'stories' => ['foto/galeri-4.webp', 'foto/galeri-2.webp', 'foto/closing.webp'],
];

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
                'img/IMG_0065.jpg',
                'img/IMG_0085.jpg',
                'img/IMG_0098.jpg',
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
        'colors' => [
            'bg' => '#F8E9E4',
            'surface' => '#FFFFFF',
            'text' => '#000000',
            'heading' => '#682B2B',
            'muted' => '#5E3B38',
            'primary' => '#682B2B',
            'on-primary' => '#FFFFFF',
            'accent' => '#BF996D',
            'border' => '#E3CDB4',
            'deep' => '#682B2B',
            'on-deep' => '#FFFFFF',
            'deep-accent' => '#E6DAAC',
        ],
        'fonts' => [
            'heading' => "'Cinzel', Georgia, serif",
            'body' => "'Poppins', system-ui, sans-serif",
            'script' => "'Great Vibes', cursive",
        ],
        'ornaments' => [
            'corner' => 'sulapa-eppa-corner.svg',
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
                'foto/galeri-2.webp',
                'foto/galeri-3.webp',
                'foto/galeri-1.webp',
            ],
        ],
    ],

    'crimson-botanical' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'deep_sections' => [],
        'music' => 'bg-music.mp3',
        'colors' => [
            'bg' => '#F6EFE6',
            'surface' => '#FFFCF7',
            'text' => '#3A1D20',
            'heading' => '#8B1E2B',
            'muted' => '#6F5053',
            'primary' => '#8B1E2B',
            'on-primary' => '#FFFDF9',
            'accent' => '#C59B5F',
            'border' => '#E5D0B2',
            'deep' => '#3D0910',
            'on-deep' => '#FBF3E6',
            'deep-accent' => '#E8C98F',
        ],
        'fonts' => [
            'heading' => "'Cinzel', Georgia, serif",
            'body' => "'DM Sans', system-ui, sans-serif",
            'script' => "'Pinyon Script', cursive",
            'quote' => "'Cormorant Garamond', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500&family=DM+Sans:wght@400;500;600;700&family=Pinyon+Script&display=swap',
        'ornaments' => [
            'title' => 'divider.svg',
            'paper' => 'parchment.webp',
            'flower-tl' => 'floral-tl.png',
            'flower-tr' => 'floral-tr.png',
            'flower-bl' => 'floral-bl.png',
            'flower-br' => 'floral-br.png',
            'crest' => 'arch-crest.svg',
            'garland' => 'arch-garland.svg',
            'heart' => 'heart.svg',
            'petals' => 'petals.svg',
            'chip' => 'atm-chip.png',
        ],
        'bank_logos' => [
            'bca' => 'bank-bca.png',
            'bri' => 'bank-bri.png',
        ],
        'demo' => [
            'groom' => 'default-groom.svg',
            'bride' => 'default-bride.svg',
            'cover' => 'default-cover.svg',
            'closing' => 'default-cover.svg',
            'gallery' => ['default-gallery-1.svg', 'default-gallery-2.svg', 'default-gallery-3.svg'],
        ],
    ],

    'floral-romance' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'colors' => [
            'bg' => '#F9E4E6',
            'surface' => '#FFF9F8',
            'text' => '#4A2A33',
            'heading' => '#8E2B4B',
            'muted' => '#6E4A55',
            'primary' => '#8E2B4B',
            'on-primary' => '#FFFFFF',
            'accent' => '#E0929F',
            'border' => '#EBC3CA',
            'deep' => '#8E2B4B',
            'on-deep' => '#FFF1F1',
            'deep-accent' => '#FFD3DA',
        ],
        'fonts' => [
            'heading' => "'Playfair Display', Georgia, serif",
            'body' => "'Lora', Georgia, serif",
            'script' => "'Pinyon Script', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Pinyon+Script&family=Playfair+Display:wght@500;600&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'corner' => 'peoni.webp',
            'seal' => 'segel.svg',
        ],
        'demo' => $demo,
    ],

    'sage-garden' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'colors' => [
            'bg' => '#E3EDDC',
            'surface' => '#F8FBF5',
            'text' => '#22372A',
            'heading' => '#2F5D3E',
            'muted' => '#45604E',
            'primary' => '#2F5D3E',
            'on-primary' => '#FFFFFF',
            'accent' => '#7FA66B',
            'border' => '#BFD3B3',
            'deep' => '#1E3D2B',
            'on-deep' => '#EAF3E4',
            'deep-accent' => '#BFD8A8',
        ],
        'fonts' => [
            'heading' => "'Marcellus', Georgia, serif",
            'body' => "'Nunito Sans', system-ui, sans-serif",
            'script' => "'Dancing Script', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500;600&family=Marcellus&family=Nunito+Sans:wght@400;600;700&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'corner' => 'eukaliptus.webp',
        ],
        'demo' => $demo,
    ],

    'white-blossom' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'colors' => [
            'bg' => '#F6F8F8',
            'surface' => '#FFFFFF',
            'text' => '#3A4447',
            'heading' => '#4C5D62',
            'muted' => '#566468',
            'primary' => '#4C5D62',
            'on-primary' => '#FFFFFF',
            'accent' => '#C3CED0',
            'border' => '#DCE4E5',
            'deep' => '#DDE4E5',
            'on-deep' => '#334044',
            'deep-accent' => '#3F5257',
        ],
        'fonts' => [
            'heading' => "'Bellefair', Georgia, serif",
            'body' => "'Mulish', system-ui, sans-serif",
            'script' => "'Bellefair', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Bellefair&family=Mulish:wght@400;500;700&display=swap',
        'ornaments' => [
            'title' => 'judul.webp',
            'corner' => 'timbul.webp',
            'plate' => 'alas.webp',
            'silhouette' => 'siluet.svg',
        ],
        'demo' => $demo,
    ],

    'rustic-sage' => [
        'colors' => [
            'bg' => '#DCC9A3',
            'surface' => '#F7EFDC',
            'text' => '#33301F',
            'heading' => '#3B4F2E',
            'muted' => '#544C33',
            'primary' => '#3B4F2E',
            'on-primary' => '#FFFFFF',
            'accent' => '#E0A100',
            'border' => '#BBA473',
            'deep' => '#3B4F2E',
            'on-deep' => '#F5EDD8',
            'deep-accent' => '#F2C14E',
        ],
        'fonts' => [
            'heading' => "'Zilla Slab', Georgia, serif",
            'body' => "'Cabin', system-ui, sans-serif",
            'script' => "'Sacramento', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;700&family=Sacramento&family=Zilla+Slab:wght@500;600;700&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'corner' => 'matahari.webp',
            'paper' => 'kraft.webp',
            'twine' => 'tali.webp',
            'bow' => 'simpul.svg',
            'peg' => 'jepit.svg',
        ],
        'demo' => $demo,
    ],

    'agung-bali' => [
        'greeting' => 'Om Swastiastu',
        'words' => [
            'cover' => 'Pawiwahan',
            'welcome' => 'Atas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa/Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i pada Upacara Pawiwahan (Pernikahan) putra-putri kami.',
            // Our own translation of the Sanskrit
            'verse' => '“Tetaplah kalian berdua di sini, janganlah terpisah. Capailah usia yang penuh, bermain bersama anak dan cucu, bersukacita di rumah kalian sendiri.”',
            'verse_reference' => 'Rg Weda X.85.42',
            'akad' => 'Pawiwahan',
            'farewell' => 'Om Shanti Shanti Shanti Om',
        ],
        'colors' => [
            'bg' => '#F6D9A8',
            'surface' => '#FFF6E4',
            'text' => '#3A1A10',
            'heading' => '#8F2F17',
            'muted' => '#6A3D28',
            'primary' => '#8F2F17',
            'on-primary' => '#FFFFFF',
            'accent' => '#F6B93B',
            'border' => '#DDAF72',
            'deep' => '#7A2412',
            'on-deep' => '#FFEFD6',
            'deep-accent' => '#F6B93B',
        ],
        'fonts' => [
            'heading' => "'Cinzel Decorative', Georgia, serif",
            'body' => "'Alegreya Sans', system-ui, sans-serif",
            'script' => "'Cinzel Decorative', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Alegreya+Sans:wght@400;500;700&family=Cinzel+Decorative:wght@400;700&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'gate' => 'candi.svg',
            'brick' => 'bata.svg',
        ],
        'demo' => $demo,
    ],

    'javanese-heritage' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'colors' => [
            'bg' => '#2C180D',
            'surface' => '#3B2314',
            'text' => '#F3E3C3',
            'heading' => '#E9B65C',
            'muted' => '#D3BE97',
            'primary' => '#E9B65C',
            'on-primary' => '#2C180D',
            'accent' => '#C98A35',
            'border' => '#6B4524',
            'deep' => '#1A0D06',
            'on-deep' => '#F3E3C3',
            'deep-accent' => '#E9B65C',
            'danger' => '#FFB59E',
        ],
        'fonts' => [
            'heading' => "'Philosopher', Georgia, serif",
            'body' => "'Alegreya', Georgia, serif",
            'script' => "'Philosopher', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Alegreya:wght@400;500;700&family=Philosopher:ital,wght@0,400;0,700;1,400&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'corner' => 'gunungan.svg',
            'silhouette' => 'gunungan-isi.svg',
            'rim' => 'gunungan-tepi.svg',
            'batik' => 'truntum.svg',
        ],
        'demo' => $demo,
    ],

    'adat-bone' => [
        'colors' => [
            'bg' => '#5D071F',
            'surface' => '#701230',
            'text' => '#FFF4E6',
            'heading' => '#E3BE62',
            'muted' => '#F0D3C4',
            'primary' => '#E3BE62',
            'on-primary' => '#3D0414',
            'accent' => '#D4B051',
            'border' => '#8E3A4E',
            'deep' => '#3D0414',
            'on-deep' => '#FFF4E6',
            'deep-accent' => '#E3BE62',
            'danger' => '#FFC2B5',
        ],
        'fonts' => [
            'heading' => "'Fraunces', Georgia, serif",
            'body' => "'Libre Franklin', system-ui, sans-serif",
            'script' => "'Parisienne', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Libre+Franklin:wght@400;500;600&family=Parisienne&display=swap',
        'ornaments' => [
            'weave' => 'anyaman.svg',
            'ribbon' => 'pita.svg',
        ],
        'demo' => $demo,
    ],

    'islamic-gold' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'words' => [
            'farewell' => 'Wassalamu’alaikum Warahmatullahi Wabarakatuh',
        ],
        'arabic_verse' => $arRum21,
        'colors' => [
            'bg' => '#141414',
            'surface' => '#1E1D1A',
            'text' => '#EDE6D6',
            'heading' => '#D4AF37',
            'muted' => '#BDB4A0',
            'primary' => '#D4AF37',
            'on-primary' => '#141414',
            'accent' => '#D4AF37',
            'border' => '#4A4128',
            'deep' => '#0A0A0A',
            'on-deep' => '#EDE6D6',
            'deep-accent' => '#D4AF37',
            'danger' => '#FFB3A6',
        ],
        'fonts' => [
            'heading' => "'Aref Ruqaa', Georgia, serif",
            'body' => "'Tajawal', system-ui, sans-serif",
            'script' => "'Aref Ruqaa', Georgia, serif",
            'arabic' => "'Amiri', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Amiri&family=Aref+Ruqaa:wght@400;700&family=Tajawal:wght@400;500;700&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'girih' => 'girih.svg',
            'star' => 'bintang.svg',
        ],
        'demo' => $demo,
    ],

    'mystical-forest' => [
        'colors' => [
            'bg' => '#0B2A24',
            'surface' => '#143A32',
            'text' => '#E6EBD9',
            'heading' => '#C7D98B',
            'muted' => '#B3C4AC',
            'primary' => '#C7D98B',
            'on-primary' => '#0B2A24',
            'accent' => '#8FB36A',
            'border' => '#2F5A4C',
            'deep' => '#061A16',
            'on-deep' => '#E6EBD9',
            'deep-accent' => '#C7D98B',
            'danger' => '#FFB9A8',
        ],
        'fonts' => [
            'heading' => "'Fauna One', Georgia, serif",
            'body' => "'Karla', system-ui, sans-serif",
            'script' => "'Mea Culpa', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Fauna+One&family=Karla:wght@400;500;700&family=Mea+Culpa&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'foliage' => 'daun.svg',
            'trail' => 'setapak.svg',
        ],
        'demo' => $demo,
    ],

    'sapphire-dreams' => [
        'colors' => [
            'bg' => '#0D1F4A',
            'surface' => '#162B5E',
            'text' => '#D8E2FA',
            'heading' => '#F1F5FF',
            'muted' => '#AEBEE6',
            'primary' => '#D8E2FA',
            'on-primary' => '#0D1F4A',
            'accent' => '#B9CBF5',
            'border' => '#36508F',
            'deep' => '#081433',
            'on-deep' => '#D8E2FA',
            'deep-accent' => '#B9CBF5',
            'danger' => '#FFB9B0',
        ],
        'fonts' => [
            'heading' => "'Italiana', Georgia, serif",
            'body' => "'Jost', system-ui, sans-serif",
            'script' => "'Italiana', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Italiana&family=Jost:wght@300;400;500;600&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'chart' => 'peta.svg',
            'stars' => 'langit.svg',
            'spark' => 'kilau.svg',
        ],
        'demo' => $demo,
    ],

    'sage-elegant' => [
        'colors' => [
            'bg' => '#E6E0F5',
            'surface' => '#FAF8FF',
            'text' => '#2E2650',
            'heading' => '#4B3A94',
            'muted' => '#554B7C',
            'primary' => '#4B3A94',
            'on-primary' => '#FFFFFF',
            'accent' => '#9C86D8',
            'border' => '#C6BAE6',
            'deep' => '#352A6E',
            'on-deep' => '#EFEAFB',
            'deep-accent' => '#CDBEF2',
        ],
        'fonts' => [
            'heading' => "'Forum', Georgia, serif",
            'body' => "'Figtree', system-ui, sans-serif",
            'script' => "'Alex Brush', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Alex+Brush&family=Figtree:wght@400;500;600&family=Forum&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'wisteria' => 'wisteria.svg',
            'butterfly' => 'kupu.svg',
        ],
        'demo' => $demo,
    ],

    'luxury-gold' => [
        'colors' => [
            'bg' => '#E9ECEE',
            'surface' => '#FBFCFC',
            'text' => '#1F2529',
            'heading' => '#6E5320',
            'muted' => '#4C565C',
            'primary' => '#1F2529',
            'on-primary' => '#FFFFFF',
            'accent' => '#C5A86F',
            'border' => '#C9CED1',
            'deep' => '#1F2529',
            'on-deep' => '#F1F3F4',
            'deep-accent' => '#D2B474',
        ],
        'fonts' => [
            'heading' => "'Poiret One', system-ui, sans-serif",
            'body' => "'Lato', system-ui, sans-serif",
            'script' => "'Poiret One', system-ui, sans-serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poiret+One&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
            'fan' => 'kipas.svg',
            'marble' => 'marmer.webp',
            'frame' => 'bingkai.svg',
        ],
        'demo' => $demo,
    ],

    'modern-elegance' => [
        'colors' => [
            'bg' => '#FFFFFF',
            'surface' => '#FFFFFF',
            'text' => '#1A1A1A',
            'heading' => '#1A1A1A',
            'muted' => '#595959',
            'primary' => '#1A1A1A',
            'on-primary' => '#FFFFFF',
            'accent' => '#1A1A1A',
            'border' => '#D6D3CD',
            'deep' => '#E7E5E1',
            'on-deep' => '#1A1A1A',
            'deep-accent' => '#1A1A1A',
        ],
        'fonts' => [
            'heading' => "'Bodoni Moda', Didot, serif",
            'body' => "'Hanken Grotesk', system-ui, sans-serif",
            'script' => "'Bodoni Moda', Didot, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,500;1,6..96,400&family=Hanken+Grotesk:wght@400;500;600&display=swap',
        'demo' => $demo,
    ],

    'special-03' => [
        'greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'colors' => [
            'bg' => '#E6BFA6',
            'surface' => '#FFF7EF',
            'text' => '#3B1D13',
            'heading' => '#6E2F1B',
            'muted' => '#63402F',
            'primary' => '#6E2F1B',
            'on-primary' => '#FFFFFF',
            'accent' => '#C08B6B',
            'border' => '#CB9C80',
            'deep' => '#5A2616',
            'on-deep' => '#FBE9DD',
            'deep-accent' => '#F3B995',
        ],
        'fonts' => [
            'heading' => "'Noto Serif Display', Georgia, serif",
            'body' => "'Source Sans 3', system-ui, sans-serif",
            'script' => "'Caveat', cursive",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Caveat:wght@500;600&family=Noto+Serif+Display:ital,wght@0,500;0,600;1,500&family=Source+Sans+3:wght@400;600&display=swap',
        'ornaments' => [
            'title' => 'judul.svg',
        ],
        'demo' => $demo,
    ],

    'hantam-lurus' => [
        'colors' => [
            'bg' => '#F4F4F1',
            'surface' => '#FFFFFF',
            'text' => '#111111',
            'heading' => '#B3261A',
            'muted' => '#4A4A47',
            'primary' => '#B3261A',
            'on-primary' => '#FFFFFF',
            'accent' => '#111111',
            'border' => '#111111',
            'deep' => '#B3261A',
            'on-deep' => '#FFFFFF',
            'deep-accent' => '#FFFFFF',
        ],
        'fonts' => [
            'heading' => "'Archivo', 'Arial Black', sans-serif",
            'body' => "'Archivo', system-ui, sans-serif",
            'script' => "'Archivo', 'Arial Black', sans-serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100,400;100,600;125,800&display=swap',
        'demo' => $demo,
    ],

    'wedding-walasuji' => [
        'arabic_verse' => $arRum21,
        'deep_sections' => ['hero', 'couple'],
        'chosen_primary' => true,
        'colors' => [
            'bg' => '#FBF6EE',
            'surface' => '#FFFFFF',
            'text' => '#2E1A1D',
            'heading' => '#5B0B14',
            'muted' => '#6E5357',
            'primary' => '#5B0B14',
            'on-primary' => '#FFFFFF',
            'accent' => '#D4AF37',
            'border' => '#E9D9A9',
            'deep' => '#3A060C',
            'on-deep' => '#FDF3E3',
            'deep-accent' => '#F1D68A',
        ],
        'fonts' => [
            'heading' => "'Cormorant Garamond', Georgia, serif",
            'body' => "'Plus Jakarta Sans', system-ui, sans-serif",
            'script' => "'Cormorant Garamond', Georgia, serif",
            'arabic' => "'Amiri', Georgia, serif",
        ],
        'fonts_url' => 'https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        'ornaments' => [
            'title' => 'divider-lippa-sabbe-ribbon.svg',
            'sky' => 'cover-hero-bg.svg',
            'pillar' => 'walasuji-gate-pillar.svg',
            'canopy' => 'canopy-arch-top.svg',
            'crest' => 'floral-crest-bottom.svg',
            'bosara' => 'bosara-emblem.svg',
            'ship' => 'phinisi-hero-ship.svg',
            'horizon' => 'phinisi-horizon-silhouette.svg',
            'border' => 'hero-border-frame.svg',
            'lippa' => 'bg-lippa-sabbe-tile.svg',
            'songket' => 'card-songket-grid.svg',
            'drape' => 'card-corner-drape.svg',
            'drape-end' => 'card-corner-drape-end.svg',
            'jewel' => 'card-diamond-jewel.svg',
            'sea' => 'mempelai-sea-backdrop.svg',
            'cap' => 'section-mandala-cap.svg',
            'diamond' => 'walasuji-diamond-frame.svg',
        ],
        'demo' => [
            'groom' => 'default-couple-groom.svg',
            'bride' => 'default-couple-bride.svg',
            'gallery' => ['default-gallery-1.svg', 'default-gallery-2.svg', 'default-gallery-3.svg'],
        ],
    ],
];
