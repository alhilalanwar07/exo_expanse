# Backlog Perbaikan & Daftar Pekerjaan Mendatang (ExoInvite)

Dokumen ini mencatat seluruh item perbaikan, perluasan fitur tema, dan pekerjaan yang **belum dilakukan namun direncanakan akan dikerjakan** agar setiap iterasi tetap terstruktur dan tidak ada yang terlewat.

---

## 1. Perluasan Fitur Opsional "Turut Mengundang" & "Hashtag" ke Tema Lain

### Referensi Percontohan (Pilot — Selesai)
- [x] `resources/views/livewire/themes/3d-silent-haven.blade.php`
  - **Builder & Domain**: sudah mendukung toggle **Ada / Tiada**, nilai default otomatis (beserta tombol *Reset Default*), dan input yang dapat diubah bebas oleh pengguna melalui tab **Settings** pada Builder (`WeddingTypeDefinition` & `Builder`).
  - **Kunci JSON `custom_styles`** (tanpa migrasi database):
    - `hashtag_enabled` (`bool`, default `true` untuk backward compatibility)
    - `hashtag` (`string`, default otomatis `#NamaPriaNamaWanita` mengikuti `name_order`, otomatis diberi awalan `#`)
    - `turut_mengundang_enabled` (`bool`, default `true` untuk backward compatibility)
    - `turut_mengundang` (`string`, default otomatis keluarga besar orang tua kedua mempelai mengikuti `name_order`)

### Prioritas 1 — Tema yang Sudah Memiliki Markup Hashtag / Turut Mengundang
Tinggal menyambungkan render tema ke flag `hashtag_enabled` & `turut_mengundang_enabled` serta konsistensi fallback seperti di `3d-silent-haven.blade.php`:
- [x] `resources/views/livewire/themes/3d-adat-bugis-02.blade.php` — sambungkan toggle `hashtag_enabled` & `turut_mengundang_enabled` + normalisasi `#` & urutan `name_order`
- [x] `resources/views/livewire/themes/crimson-botanical.blade.php` — sambungkan toggle `hashtag_enabled` & `turut_mengundang_enabled` + normalisasi `#` & urutan `name_order`
- [x] `resources/views/livewire/themes/wedding-walasuji.blade.php` — sambungkan toggle `turut_mengundang_enabled` & tambahkan slot `hashtag` opsional (`hashtag_enabled`)

### Prioritas 2 — Tema Wedding Lainnya (Tambahkan Section Turut Mengundang & Hashtag Opsional)
Tambahkan dukungan tampilan opsional Hashtag & Turut Mengundang (mengikuti palet & tipografi masing-masing tema):
- [x] `resources/views/livewire/themes/adat-bone.blade.php`
- [x] `resources/views/livewire/themes/agung-bali.blade.php`
- [x] `resources/views/livewire/themes/floral-romance.blade.php`
- [ ] `resources/views/livewire/themes/generic.blade.php`
- [ ] `resources/views/livewire/themes/hantam-lurus.blade.php`
- [x] `resources/views/livewire/themes/islamic-gold.blade.php`
- [x] `resources/views/livewire/themes/javanese-heritage.blade.php`
- [x] `resources/views/livewire/themes/luxury-gold.blade.php`
- [ ] `resources/views/livewire/themes/modern-elegance.blade.php`
- [x] `resources/views/livewire/themes/mystical-forest.blade.php`
- [x] `resources/views/livewire/themes/royal-gold.blade.php`
- [x] `resources/views/livewire/themes/rustic-sage.blade.php`
- [x] `resources/views/livewire/themes/sage-elegant.blade.php`
- [x] `resources/views/livewire/themes/sage-garden.blade.php`
- [x] `resources/views/livewire/themes/sapphire-dreams.blade.php`
- [ ] `resources/views/livewire/themes/special-03.blade.php`
- [x] `resources/views/livewire/themes/white-blossom.blade.php`

### Catatan Pembersihan Setelah Semua Tema Wedding Mendukung
- [ ] Perbarui teks bantuan di `resources/views/livewire/pages/invitation/builder.blade.php` (hilangkan keterangan *"aktif di tema percontohan 3D Naungan Hening"* setelah seluruh tema Wedding mendukung penuh).
- [ ] Tampilkan di Builder bahwa Agung Bali mengganti teks bawaan yang belum diubah (sapaan, ayat, "The Wedding of") dengan kalimatnya sendiri; daftarnya di `words` pada `config/wedding-themes.php`.

---

## 2. Roadmap Opsi 3 — Undangan Halal Bihalal / Bukber & Acara Perusahaan

Peluncuran bertahap **5 → 7 jenis acara aktif** tanpa migrasi database:
- [x] **PR #22** — Fondasi Domain Grup (`AbstractGroupEventTypeDefinition`) & `HalalBihalalTypeDefinition` *(Merged)*
- [x] **PR #23** — `CorporateTypeDefinition` & Metadata UI *(Merged)*
- [ ] **PR #24** — Form Builder Modular Acara Grup & Editor Rundown Dinamis *(Branch `feat/builder-group-event-forms`, menunggu merge)*
- [ ] **PR #25** — Tema Starter Halal Bihalal / Bukber: **Noor Silaturahmi** (`themes.noor-silaturahmi` + katalog starter)
- [ ] **PR #26** — Tema Starter Acara Perusahaan: **Corporate Summit** (`themes.corporate-summit` + katalog starter)
- [ ] **PR #27** — Aktivasi `HALAL_BIHALAL` & `CORPORATE` (`isAvailable()`), integrasi Hero Preview & Cover Placeholder
- [ ] **PR #28** — Penyelarasan Copywriting & Layout 7 Jenis Acara (Welcome, Dashboard, Auth, Blog) + sinkronisasi Admin `/admin/themes`

---

## 3. Ide / Catatan Perbaikan Berikutnya
- [ ] Perluas opsi **Warna Tulisan** (`custom_styles.text_color`) dan **Foto Background** (`custom_styles.background_image`) dari pilot `3d-silent-haven.blade.php` ke tema Wedding lain, lalu hilangkan keterangan *"aktif di tema 3D Naungan Hening"* di Builder.
- [ ] *(Tambahkan item baru di sini setiap kali ada ide perbaikan tema, UX Builder, atau fitur baru yang ditunda untuk iterasi berikutnya.)*
