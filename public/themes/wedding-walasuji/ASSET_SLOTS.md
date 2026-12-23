# Daftar Slot Aset Tema **Pernikahan Walasuji** (Merah & Emas)

Seluruh berkas aset berada di `public/themes/wedding-walasuji/assets/`.
Untuk mengganti gambar (`.svg` ke `.png`, `.webp`, atau `.jpg`):

1. Taruh berkas baru di folder tersebut, paling besar 200 KB.
2. Ganti nama berkasnya pada entri `wedding-walasuji` di `config/wedding-themes.php`, atau timpa berkas bawaan dengan nama yang sama.
3. Catat asal dan lisensinya di `docs/ASET_TEMA.md`, lalu jalankan `php artisan optimize:clear`.

| Kunci di config | File Bawaan | Lokasi Tampil di Template | Fungsi & Motif | Rasio / Ukuran Rekomendasi |
| :--- | :--- | :--- | :--- | :--- |
| `ornaments.sky` | `cover-hero-bg.svg` | Cover pembuka & Hero | Latar langit senja merah maroon & ombak laut | `9:16` potret (`900×1600` px) |
| `ornaments.pillar` | `walasuji-gate-pillar.svg` | Sisi kiri & kanan Cover | Pilar gerbang anyaman bambu Walasuji (kanan di-mirror otomatis) | Vertikal tipis `1:6` (`140×840` px), transparan |
| `ornaments.canopy` | `canopy-arch-top.svg` | Bagian atas Cover & Hero | Kanopi ukiran emas & rantai manik gantung | Horizontal lebar `~2.2:1` (`900×410` px), transparan |
| `ornaments.crest` | `floral-crest-bottom.svg` | Bagian bawah Cover & Hero | Ornamen bunga & tumpal Bugis lengkung bawah | Horizontal `~2:1` (`900×450` px), transparan |
| `ornaments.border` | `hero-border-frame.svg` | Bingkai keliling Hero | Bingkai garis emas ramping keliling layar | `9:16` (`900×1600` px), tengah transparan |
| `ornaments.bosara` | `bosara-emblem.svg` | Tengah atas Cover & Penutup | Ilustrasi Tudung Saji *Bosara* adat Bugis-Makassar | `1:1` (`400×400` px), transparan |
| `ornaments.ship` | `phinisi-hero-ship.svg` | Tengah layar Hero | Ilustrasi utama Kapal *Phinisi* merah-emas | `4:3` (`640×480` px), transparan |
| `ornaments.horizon` | `phinisi-horizon-silhouette.svg` | Cakrawala laut Cover & Hero | Siluet kapal Phinisi kecil yang meluncur pelan horizontal | `1.5:1` (`180×120` px), transparan |
| `ornaments.lippa` | `bg-lippa-sabbe-tile.svg` | Latar kanvas section terang | Pola kotak tenun sutra *Lippa Sabbe* gading hangat | `1:1` repeatable tile (`160×160` px) |
| `ornaments.songket` | `card-songket-grid.svg` | Permukaan dalam semua kartu oktagon | Pola titik micro-grid songket tipis | `1:1` repeatable tile (`48×48` px) |
| `ornaments.drape` | `card-corner-drape.svg` | Sudut kiri-atas kartu | Drapery kain merah-emas & rumbai | `1:1` (`160×160` px), transparan |
| `ornaments.drape-end` | `card-corner-drape-end.svg` | Sudut kanan-bawah kartu | Berkas yang sama, diputar 180° | `1:1` (`160×160` px), transparan |
| `ornaments.jewel` | `card-diamond-jewel.svg` | Atas kartu & node timeline Kisah Cinta | Bros berlian emas 45° dengan batu rubi merah | `1:1` (`64×64` px), transparan |
| `ornaments.title` | `divider-lippa-sabbe-ribbon.svg` | Di bawah setiap judul section | Pita tenun *Lippa Sabbe* merah-emas horizontal | `10:1` (`600×60` px), transparan |
| `ornaments.sea` | `mempelai-sea-backdrop.svg` | Latar penuh section Kedua Mempelai | Latar laut & layar Phinisi merah marun gelap | `1:2` (`900×1800` px) |
| `ornaments.cap` | `section-mandala-cap.svg` | Transisi atas & bawah Kedua Mempelai | Lengkungan pembatas section gelap ke terang | `2.5:1` (`900×360` px), transparan |
| `ornaments.diamond` | `walasuji-diamond-frame.svg` | Bingkai foto Mempelai Pria & Wanita | Bingkai belah ketupat anyaman Walasuji emas + rumbai | `1:1` (`500×500` px), tengah transparan |
| `demo.groom` | `default-couple-groom.svg` | Foto cadangan Mempelai Pria | Siluet mempelai pria jika user belum upload foto | `1:1` (`500×500` px) |
| `demo.bride` | `default-couple-bride.svg` | Foto cadangan Mempelai Wanita | Siluet mempelai wanita jika user belum upload foto | `1:1` (`500×500` px) |
| `demo.gallery` | `default-gallery-1.svg` | Galeri mode Demo #1 | Slide placeholder galeri saat mode demo | `4:3` (`800×600` px) |
| `demo.gallery` | `default-gallery-2.svg` | Galeri mode Demo #2 | Slide placeholder galeri saat mode demo | `4:3` (`800×600` px) |
| `demo.gallery` | `default-gallery-3.svg` | Galeri mode Demo #3 | Slide placeholder galeri saat mode demo | `4:3` (`800×600` px) |
| *(Theme Thumbnail)* | `thumbnail.jpg` | Pemilih Tema & OG WhatsApp fallback | Thumbnail kartu tema di halaman pilih tema / Admin (`ThemeSeeder`) | `2:3` (`600×900` px, JPEG `< 60 KB`) |
