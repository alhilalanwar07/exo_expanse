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

];
