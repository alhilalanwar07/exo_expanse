# Aset tema undangan

Asal, lisensi, dan perubahan setiap gambar di `public/themes/<slug>/assets/` untuk tema yang memakai komponen
`<x-themes.wedding.*>`. `WeddingThemeAssetsTest` gagal bila ada berkas yang belum dicatat di sini.

## Aturan

- Hanya gambar yang lisensinya mengizinkan pemakaian komersial dan pengubahan: Unsplash License, CC0, domain publik,
  atau buatan sendiri. Mengubah warna tidak menghapus hak cipta pembuat aslinya.
- Ditolak: hasil pencarian gambar tanpa lisensi jelas, situs undangan lain, Unsplash+, dan lisensi NC, ND, atau SA.
- Foto demo tidak menampilkan wajah yang bisa dikenali, karena lisensi foto tidak mencakup izin orang di dalamnya.
- Paling besar 200 KB per berkas, sisi terpanjang 1.600 px, dan disimpan di repo (tanpa hotlink).

## royal-gold (Emas Kerajaan)

### Foto demo

Sumber: Unsplash, [Unsplash License](https://unsplash.com/license) (bebas dipakai komersial dan diubah, tanpa wajib
menyebut pembuat). URL sumber berbentuk `https://images.unsplash.com/photo-<ID>`. Metadata foto-foto ini tidak memuat
nama pembuatnya.

Perubahan pada semua foto: dipotong ulang, bayangan dihangatkan ke cokelat, bagian terang ke krem, hijau dan biru
diredam, lalu disimpan sebagai WebP.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1519741497674-611481863552` |
| `foto/quote.webp` | `1515934751635-c81c6bc9a2d8` |
| `foto/groom.webp` | `1494955870715-979ca4f13bf0` |
| `foto/bride.webp` | `1525258946800-98cfd641d0de` |
| `foto/closing.webp` | `1532712938310-34cb3982ef74` |
| `foto/galeri-1.webp` | `1520854221256-17451cc331bf` |
| `foto/galeri-2.webp` | `1487530811176-3780de880c2d` |
| `foto/galeri-3.webp` | `1529634806980-85c3dd6d34ac` |
| `foto/galeri-4.webp` | `1550005809-91ad75fb315f` |
| `foto/galeri-5.webp` | `1523438885200-e635ba2c371e` |
| `foto/galeri-6.webp` | `1465495976277-4387d4b0b4c6` |

### Ornamen

| Berkas | Sumber dan lisensi | Perubahan |
|---|---|---|
| `ornamen/sudut.svg` | "Decorative Vine" oleh Merlin2525, [Openclipart 216893](https://openclipart.org/detail/216893), CC0 | Sulur dipotong, diputar, dan dicerminkan menjadi sudut, ditambah wajik dan titik |
| `ornamen/hiasan.svg` | Sama seperti di atas | Sulur direbahkan, ditambah garis meruncing di kedua sisi |
| `ornamen/kulit.webp` | Buatan sendiri (tekstur dari derau acak) | - |

### Gambar katalog

`thumbnail.webp`: screenshot sampul tema ini sendiri.
