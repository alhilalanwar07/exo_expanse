<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas publik situs
    |--------------------------------------------------------------------------
    |
    | Dipakai untuk canonical, JSON-LD, llms.txt, kartu server MCP, dan halaman
    | kontak. Alamatnya tetap (tidak ikut host permintaan) supaya www dan
    | non-www menunjuk ke satu alamat yang sama.
    |
    */

    'url' => env('SITE_URL', 'https://exoinvite.site'),

    'name' => 'ExoInvite',

    'description' => 'Platform undangan digital untuk Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda. Responsif di HP, lengkap dengan RSVP, peta lokasi, dan amplop digital.',

    'contact_email' => env('SITE_CONTACT_EMAIL', 'admin@exoinvite.site'),

    // URL lengkap profil resmi, misalnya 'https://www.instagram.com/nama-akun'.
    // Selama kosong, sameAs tidak ditulis di JSON-LD.
    'same_as' => [],

    // Tanggal terakhir isi halaman tentang, kontak, syarat, dan privasi diubah.
    'pages_updated_at' => '2026-12-23',

];
