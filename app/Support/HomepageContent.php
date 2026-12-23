<?php

namespace App\Support;

/**
 * Homepage copy shared by the HTML page, its JSON-LD, and its Markdown version.
 */
final class HomepageContent
{
    /**
     * @return array<int, array{title: string, description: string}>
     */
    public static function steps(): array
    {
        return [
            ['title' => 'Pilih Jenis Acara & Tema', 'description' => 'Tentukan jenis undangan (Pernikahan, Ulang Tahun, Aqiqah, Khitanan, atau Wisuda) lalu pilih desain tema yang paling sesuai.'],
            ['title' => 'Lengkapi Detail Acara', 'description' => 'Isi profil, jadwal sesi acara, titik Google Maps, galeri foto, hingga rekening tanda kasih lewat builder yang rapi.'],
            ['title' => 'Sebar & Pantau RSVP', 'description' => 'Generate link personal dengan nama tamu, kirim lewat WhatsApp atau Instagram, dan pantau ucapan secara real-time.'],
        ];
    }

    /**
     * @return array<int, array{title: string, description: string, icon: string}>
     */
    public static function features(): array
    {
        return [
            ['title' => 'Form Adaptif per Acara', 'description' => 'Field data otomatis menyesuaikan Pernikahan, Ulang Tahun, Aqiqah, Khitanan, hingga Wisuda lengkap dengan detail khas tiap acara.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['title' => 'RSVP & Buku Doa Digital', 'description' => 'Tamu bisa mengonfirmasi kehadiran dan menuliskan doa restu langsung dari halaman undangan.', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['title' => 'Sebar Nama Tamu Personal', 'description' => 'Hasilkan link khusus per tamu dan template pesan WhatsApp yang ramah untuk setiap jenis acara.', 'icon' => 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z'],
            ['title' => 'Integrasi Google Maps', 'description' => 'Navigasi langsung ke lokasi acara untuk 1 hingga 2 sesi berbeda agar tamu tidak tersesat.', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
            ['title' => 'Countdown & Galeri Foto', 'description' => 'Hitung mundur otomatis menuju hari H disertai galeri foto responsif dan musik latar opsional.', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['title' => 'Amplop & Tanda Kasih', 'description' => 'Tampilkan nomor rekening atau e-wallet dengan tombol salin sekali klik untuk kemudahan tamu.', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
        ];
    }

    /**
     * @return array<int, array{q: string, a: string}>
     */
    public static function faqs(): array
    {
        return [
            [
                'q' => 'Jenis acara apa saja yang didukung ExoInvite saat ini?',
                'a' => 'Saat ini tersedia 5 jenis undangan aktif dengan formulir dan tema khusus masing-masing: Pernikahan, Ulang Tahun (gaya Elegant & Playful), Aqiqah, Khitanan, serta Wisuda / Ujian.',
            ],
            [
                'q' => 'Apakah saya bisa mencoba tampilan undangan sebelum mendaftar?',
                'a' => 'Tentu! Klik menu Live Demo di bagian atas atau pilih salah satu tombol Live Demo di halaman ini untuk mencoba langsung tampilan asli undangan di layar HP maupun desktop.',
            ],
            [
                'q' => 'Apakah isi undangan masih bisa diedit setelah dipublikasikan?',
                'a' => 'Ya, Anda bisa memperbarui detail jadwal, lokasi Google Maps, foto galeri, hingga mengganti tema kapan saja melalui Dashboard — tautan undangan yang sudah dibagikan otomatis menampilkan versi terbaru.',
            ],
            [
                'q' => 'Bagaimana cara mengirim undangan dengan nama tamu berbeda-beda?',
                'a' => 'Gunakan fitur Sebar Undangan di Dashboard. Cukup masukkan daftar nama tamu, pilih gaya template pesan, lalu klik Generate Link Personal untuk mengirim ke WhatsApp atau salin pesan untuk DM Instagram.',
            ],
            [
                'q' => 'Apakah tamu perlu menginstal aplikasi untuk membuka undangan?',
                'a' => 'Tidak perlu. Seluruh undangan terbuka langsung lewat browser HP (Chrome, Safari, maupun browser bawaan WhatsApp) dengan cepat dan tetap rapi di segala ukuran layar.',
            ],
            [
                'q' => 'Apakah sudah termasuk RSVP, buku doa, dan amplop/kado digital?',
                'a' => 'Ya! Setiap jenis undangan mendukung konfirmasi kehadiran (RSVP), ucapan doa real-time, integrasi Google Maps & Simpan Kalender, galeri foto lightbox, musik latar, serta kartu rekening/e-wallet digital opsional.',
            ],
        ];
    }
}
