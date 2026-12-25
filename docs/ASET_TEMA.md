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

## crimson-botanical (Flora Merah Marun)

Desain dan sebagian besar aset tema ini sudah ada sebelum catatan ini dibuat (commit `10f0538`).

**Asal dan lisensinya belum diketahui, perlu dipastikan pemilik proyek:**

| Berkas | Isi |
|---|---|
| `floral-tl.png`, `floral-tr.png`, `floral-bl.png`, `floral-br.png` | Bunga cat air di empat sudut |
| `parchment.webp` | Kertas perkamen, dari `parchment-bg.jpg` yang lama (hanya diubah ke WebP) |
| `atm-chip.png` | Chip kartu |
| `bg-music.mp3` | Musik bawaan |
| `default-groom.svg`, `default-bride.svg`, `default-cover.svg` | Gambar demo |
| `default-gallery-1.svg`, `default-gallery-2.svg`, `default-gallery-3.svg` | Gambar demo galeri |

`bank-bca.png` dan `bank-bri.png` adalah logo merek milik bank masing-masing, hanya untuk menandai rekening.

**Buatan sendiri**, digambar ulang dari bentuk yang dulu ditulis di view: `arch-crest.svg`, `arch-garland.svg`,
`divider.svg`, `heart.svg`, `petals.svg`.

`thumbnail.jpg`: gambar katalog lama.

## wedding-walasuji (Pernikahan Walasuji)

Semua ilustrasi berupa SVG yang ditulis untuk tema ini (commit `1556fbe`), dan berkasnya tidak memuat sumber lain.
Letak dan ukuran tiap berkas ada di `public/themes/wedding-walasuji/ASSET_SLOTS.md`.

- Sampul dan pembuka: `cover-hero-bg.svg`, `walasuji-gate-pillar.svg`, `canopy-arch-top.svg`,
  `floral-crest-bottom.svg`, `hero-border-frame.svg`, `bosara-emblem.svg`, `phinisi-hero-ship.svg`,
  `phinisi-horizon-silhouette.svg`
- Latar dan kartu: `bg-lippa-sabbe-tile.svg`, `card-songket-grid.svg`, `card-corner-drape.svg`,
  `card-corner-drape-end.svg` (yang sebelumnya, diputar 180°), `card-diamond-jewel.svg`,
  `divider-lippa-sabbe-ribbon.svg`
- Mempelai: `mempelai-sea-backdrop.svg`, `section-mandala-cap.svg`, `walasuji-diamond-frame.svg`
- Gambar demo: `default-couple-groom.svg`, `default-couple-bride.svg`, `default-gallery-1.svg`,
  `default-gallery-2.svg`, `default-gallery-3.svg`

`thumbnail.jpg`: gambar katalog lama.

## 3d-adat-bugis-02 (3D Adat Bugis)

Hanya `sulapa-eppa-corner.svg` yang tercatat: sudut bingkai photobooth bermotif sulapa eppa, buatan sendiri. Aset lain di
tema ini berasal dari ekspor Elementor, dan lisensinya perlu dipastikan pemilik proyek.

## Tema dengan desain baru

Keterangan ini berlaku untuk semua tema di bawah.

- **Foto demo:** Unsplash, [Unsplash License](https://unsplash.com/license), dengan bentuk URL sumber yang sama seperti
  Emas Kerajaan. Semua foto dipotong ulang, warnanya diolah ke palet tema seperti tertulis di tiap bagian, lalu disimpan
  sebagai WebP.
- **Buatan sendiri:** digambar atau dihitung dengan skrip untuk proyek ini, tanpa menyalin berkas lain.

## floral-romance (Romansa Bunga)

Olahan warna foto: bayangan ke marun, terang ke merah muda.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1582794543139-8ac9cb0f7b11` |
| `foto/groom.webp` | `1617137968427-85924c800a22` |
| `foto/bride.webp` | `1529634597503-139d3726fed5` |
| `foto/closing.webp` | `1522383225653-ed111181a951` |
| `foto/galeri-1.webp` | `1455390582262-044cdead277a` |
| `foto/galeri-2.webp` | `1591886960571-74d43a9d4166` |
| `foto/galeri-3.webp` | `1527061011665-3652c757a4d4` |
| `foto/galeri-4.webp` | `1518895949257-7621c3c786d7` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Ranting berbunga |
| `segel.svg` | Buatan sendiri | Segel lilin |
| `peoni.webp` | Unsplash `1527061011665-3652c757a4d4`, Unsplash License | Bunga dipisahkan dari latarnya, warnanya diredam ke marun |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## sage-garden (Taman Hijau)

Olahan warna foto: bayangan ke hijau tua, terang ke putih hangat.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1470058869958-2a77ade41c02` |
| `foto/groom.webp` | `1558171813-4c088753af8f` |
| `foto/bride.webp` | `1523694576729-dc99e9c0f9b4` |
| `foto/closing.webp` | `1522673607200-164d1b6ce486` |
| `foto/galeri-1.webp` | `1585320806297-9794b3e4eeae` |
| `foto/galeri-2.webp` | `1487798452839-c748a707a6b2` |
| `foto/galeri-3.webp` | `1501004318641-b39e6451bec6` |
| `foto/galeri-4.webp` | `1521543387600-c745f8e83d77` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Ranting eukaliptus |
| `eukaliptus.webp` | Unsplash `1533038590840-1cde6e668a91`, Unsplash License | Daun dipisahkan dari latarnya |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## white-blossom (Bunga Putih)

Olahan warna foto: warna dipudarkan, bayangan ke abu kebiruan.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1522748906645-95d8adfd52c7` |
| `foto/groom.webp` | `1497339100210-9e87df79c218` |
| `foto/bride.webp` | `1519657337289-077653f724ed` |
| `foto/closing.webp` | `1502635385003-ee1e6a1a742d` |
| `foto/galeri-1.webp` | `1561181286-d3fee7d55364` |
| `foto/galeri-2.webp` | `1525310072745-f49212b5ac6d` |
| `foto/galeri-3.webp` | `1589674781759-c21c37956a44` |
| `foto/galeri-4.webp` | `1502977249166-824b3a8a4d6d` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `timbul.webp` | Buatan sendiri | Dahan bunga timbul, dihitung dari bentuk dan bayangannya |
| `judul.webp` | Buatan sendiri | Dahan kecil timbul |
| `alas.webp` | Buatan sendiri | Alas foto timbul |
| `siluet.svg` | Buatan sendiri | Bentuk bunga untuk memotong foto |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## rustic-sage (Hijau Pedesaan)

Olahan warna foto: bayangan ke zaitun, terang ke krem.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1470509037663-253afd7f0f51` |
| `foto/groom.webp` | `1593030761757-71fae45fa0e7` |
| `foto/bride.webp` | `1478146896981-b80fe463b330` |
| `foto/closing.webp` | `1465146344425-f00d5f5c8f07` |
| `foto/galeri-1.webp` | `1496661415325-ef852f9e8e7c` |
| `foto/galeri-2.webp` | `1597848212624-a19eb35e2651` |
| `foto/galeri-3.webp` | `1507504031003-b417219a0fde` |
| `foto/galeri-4.webp` | `1455659817273-f96807779a8a` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Simpul dan daun |
| `simpul.svg` | Buatan sendiri | Pita tali |
| `jepit.svg` | Buatan sendiri | Penjepit kayu |
| `kraft.webp` | Buatan sendiri | Tekstur kertas dari derau acak |
| `tali.webp` | Buatan sendiri | Pilinan tali |
| `matahari.webp` | Unsplash `1597848212624-a19eb35e2651`, Unsplash License | Bunga dipisahkan dari latarnya |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## agung-bali (Agung Bali)

Olahan warna foto: bayangan ke cokelat bata, terang ke jingga muda.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1501179691627-eeaa65ea017c` |
| `foto/groom.webp` | `1531778272849-d1dd22444c06` |
| `foto/bride.webp` | `1529519195486-16945f0fb37f` |
| `foto/closing.webp` | `1518548419970-58e3b4079ab2` |
| `foto/galeri-1.webp` | `1537996194471-e657df975ab4` |
| `foto/galeri-2.webp` | `1555400038-63f5ba517a47` |
| `foto/galeri-3.webp` | `1558005137-d9619a5c539f` |
| `foto/galeri-4.webp` | `1604999333679-b86d54738315` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Untaian marigold |
| `candi.svg` | Buatan sendiri | Separuh candi bentar |
| `bata.svg` | Buatan sendiri | Pola bata |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## javanese-heritage (Pusaka Jawa)

Olahan warna foto: warna dipudarkan ke cokelat sogan.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1596402184320-417e7178b2cd` |
| `foto/groom.webp` | `1505022610485-0249ba5b3675` |
| `foto/bride.webp` | `1617038260897-41a1f14a8ca0` |
| `foto/closing.webp` | `1588668214407-6ea9a6d8c272` |
| `foto/galeri-1.webp` | `1603006905003-be475563bc59` |
| `foto/galeri-2.webp` | `1566559532512-004a6df74db5` |
| `foto/galeri-3.webp` | `1519791883288-dc8bd696e667` |
| `foto/galeri-4.webp` | `1572726729207-a78d6feb18d7` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Sulur dan truntum |
| `gunungan.svg` | Buatan sendiri | Gunungan wayang |
| `gunungan-isi.svg` | Buatan sendiri | Bentuk gunungan untuk memotong foto |
| `gunungan-tepi.svg` | Buatan sendiri | Garis tepi gunungan |
| `truntum.svg` | Buatan sendiri | Digambar mengikuti pola batik truntum |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## adat-bone (Adat Bone)

Olahan warna foto: bayangan ke marun tua, terang ke krem.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1579783902614-a3fb3927b6a5` |
| `foto/groom.webp` | `1507679799987-c73779587ccf` |
| `foto/bride.webp` | `1599643478518-a784e5dc4c8f` |
| `foto/closing.webp` | `1552733407-5d5c46c3bb3b` |
| `foto/galeri-1.webp` | `1496062031456-07b8f162a322` |
| `foto/galeri-2.webp` | `1525772764200-be829a350797` |
| `foto/galeri-3.webp` | `1519378058457-4c29a0a2efac` |
| `foto/galeri-4.webp` | `1457089328109-e5d9bd499191` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `anyaman.svg` | Buatan sendiri | Digambar mengikuti anyaman songkok recca |
| `pita.svg` | Buatan sendiri | Deret wajik |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## islamic-gold (Emas Islami)

Olahan warna foto: warna dipudarkan, terang ke emas muda.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1519817650390-64a93db51149` |
| `foto/groom.webp` | `1598808503746-f34c53b9323e` |
| `foto/bride.webp` | `1605100804763-247f67b3557e` |
| `foto/closing.webp` | `1591604129939-f1efa4d9f7fa` |
| `foto/galeri-1.webp` | `1585036156171-384164a8c675` |
| `foto/galeri-2.webp` | `1564769625905-50e93615e769` |
| `foto/galeri-3.webp` | `1602874801007-bd458bb1b8b6` |
| `foto/galeri-4.webp` | `1542816417-0983c9c9ad53` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Bintang delapan dan garis |
| `girih.svg` | Buatan sendiri | Pola geometri girih |
| `bintang.svg` | Buatan sendiri | Bintang delapan |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## mystical-forest (Pesona Rimba)

Olahan warna foto: bayangan ke hijau malam, terang ke hijau kekuningan.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1448375240586-882707db888b` |
| `foto/groom.webp` | `1447752875215-b2761acb3c5d` |
| `foto/bride.webp` | `1535632066927-ab7c9ab60908` |
| `foto/closing.webp` | `1503516459261-40c66117780a` |
| `foto/galeri-1.webp` | `1441974231531-c6227db76b6e` |
| `foto/galeri-2.webp` | `1518531933037-91b2f5f229cc` |
| `foto/galeri-3.webp` | `1425913397330-cf8af2ff40a1` |
| `foto/galeri-4.webp` | `1476231682828-37e571bc172f` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Pakis |
| `daun.svg` | Buatan sendiri | Tirai daun |
| `setapak.svg` | Buatan sendiri | Jalan setapak |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## sapphire-dreams (Mimpi Safir)

Olahan warna foto: bayangan ke biru malam, terang ke putih kebiruan.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1519681393784-d120267933ba` |
| `foto/groom.webp` | `1444703686981-a3abbc4d4fe3` |
| `foto/bride.webp` | `1573408301185-9146fe634ad0` |
| `foto/closing.webp` | `1436891620584-47fd0e565afb` |
| `foto/galeri-1.webp` | `1534447677768-be436bb09401` |
| `foto/galeri-2.webp` | `1522030299830-16b8d3d049fe` |
| `foto/galeri-3.webp` | `1509773896068-7fd415d91e2e` |
| `foto/galeri-4.webp` | `1464802686167-b939a6910659` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Rasi kecil |
| `peta.svg` | Buatan sendiri | Peta bintang (hiasan, bukan peta langit sebenarnya) |
| `langit.svg` | Buatan sendiri | Taburan bintang |
| `kilau.svg` | Buatan sendiri | Bintang bersinar |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## sage-elegant (Lembayung Anggun)

Olahan warna foto: bayangan ke ungu tua, terang ke putih lembayung.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1499002238440-d264edd596ec` |
| `foto/groom.webp` | `1594938298603-c8148c4dae35` |
| `foto/bride.webp` | `1545232979-8bf68ee9b1af` |
| `foto/closing.webp` | `1453747063559-36695c8771bd` |
| `foto/galeri-1.webp` | `1507290439931-a861b5a38200` |
| `foto/galeri-2.webp` | `1603561591411-07134e71a2a9` |
| `foto/galeri-3.webp` | `1444021465936-c6ca81d39b84` |
| `foto/galeri-4.webp` | `1471899236350-e3016bf1e69e` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Kupu-kupu dan ranting |
| `wisteria.svg` | Buatan sendiri | Juntaian wisteria |
| `kupu.svg` | Buatan sendiri | Kupu-kupu |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## luxury-gold (Emas Mewah)

Olahan warna foto: warna dipudarkan, bayangan ke abu arang.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1519167758481-83f550bb49b3` |
| `foto/groom.webp` | `1592878904946-b3cd8ae243d0` |
| `foto/bride.webp` | `1515562141207-7a88fb7ce338` |
| `foto/closing.webp` | `1571896349842-33c89424de2d` |
| `foto/galeri-1.webp` | `1524824267900-2fa9cbf7a506` |
| `foto/galeri-2.webp` | `1484156818044-c040038b0719` |
| `foto/galeri-3.webp` | `1469371670807-013ccf25f16a` |
| `foto/galeri-4.webp` | `1542314831-068cd1dbfeeb` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Kipas art deco |
| `kipas.svg` | Buatan sendiri | Pola kipas |
| `bingkai.svg` | Buatan sendiri | Bingkai bersudut undak |
| `marmer.webp` | Buatan sendiri | Tekstur marmer dari derau acak |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## modern-elegance (Anggun Modern)

Olahan warna foto: dijadikan hitam-putih.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1544078751-58fee2d8a03b` |
| `foto/groom.webp` | `1617127365659-c47fa864d8bc` |
| `foto/bride.webp` | `1611652022419-a9419f74343d` |
| `foto/closing.webp` | `1513278974582-3e1b4a4fa21e` |
| `foto/galeri-1.webp` | `1549416878-b9ca95e26903` |
| `foto/galeri-2.webp` | `1533038590840-1cde6e668a91` |
| `foto/galeri-3.webp` | `1550784718-990c6de52adf` |
| `foto/galeri-4.webp` | `1519682337058-a94d519337bc` |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## special-03 (Spesial 03)

Olahan warna foto: warna dipudarkan ke sepia.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1516589178581-6cd7833ae3b2` |
| `foto/groom.webp` | `1474552226712-ac0f0961a954` |
| `foto/bride.webp` | `1474552226712-ac0f0961a954` |
| `foto/closing.webp` | `1513279922550-250c2129b13a` |
| `foto/galeri-1.webp` | `1509610973147-232dfea52a97` |
| `foto/galeri-2.webp` | `1452780212940-6f5c0d14d848` |
| `foto/galeri-3.webp` | `1518568814500-bf0f8d125f46` |
| `foto/galeri-4.webp` | `1507915977619-6ccfe8003ae6` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `judul.svg` | Buatan sendiri | Coretan pena |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## hantam-lurus (Hantam Lurus)

Olahan warna foto: dijadikan tiga warna: hitam, merah, dan putih kertas.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1511405889574-b01de1da5441` |
| `foto/groom.webp` | `1494774157365-9e04c6720e47` |
| `foto/bride.webp` | `1494774157365-9e04c6720e47` |
| `foto/closing.webp` | `1510076857177-7470076d4098` |
| `foto/galeri-1.webp` | `1516589091380-5d8e87df6999` |
| `foto/galeri-2.webp` | `1519671482749-fd09be7ccebf` |
| `foto/galeri-3.webp` | `1530103862676-de8c9debad1d` |
| `foto/galeri-4.webp` | `1513151233558-d860c5398176` |

`thumbnail.webp`: gambar katalog, screenshot sampul tema ini sendiri.

## generic (tema buatan sendiri di Theme Builder)

Dipakai semua tema yang dibuat admin, jadi foto dan ornamennya netral dan cocok dengan palet apa pun.

Olahan warna foto: kejenuhan warna diturunkan, sedikit dihangatkan, dan kontrasnya dilembutkan.

| Berkas | ID foto |
|---|---|
| `foto/cover.webp` | `1529636798458-92182e662485` |
| `foto/groom.webp` | `1600091166971-7f9faad6c1e2` |
| `foto/bride.webp` | `1594552072238-b8a33785b261` |
| `foto/closing.webp` | `1507525428034-b723cf961d3e` |
| `foto/galeri-1.webp` | `1606800052052-a08af7148866` |
| `foto/galeri-2.webp` | `1563241527-3004b7be0ffd` |
| `foto/galeri-3.webp` | `1535254973040-607b474cb50d` |
| `foto/galeri-4.webp` | `1519225421980-715cb0215aed` |

| Ornamen | Sumber dan lisensi | Keterangan |
|---|---|---|
| `ornamen/sudut.svg` | Buatan sendiri | Dua ranting berdaun yang bertemu di sudut |
| `ornamen/hiasan.svg` | Buatan sendiri | Ranting pemisah di bawah judul |
