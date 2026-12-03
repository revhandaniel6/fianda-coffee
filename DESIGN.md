# DESIGN.md - Fianda Coffee Roastery and Eatery Payakumbuh

## Design Read
Reading this as: Editorial roastery, online ordering, and table reservation web app for Payakumbuh locals and visitors, in a warm parchment-and-espresso editorial style with full light/dark mode support, dial ENERGY 2 / RHYTHM 3 / MOTION 2.

## Brand Identity & Character
- **Product:** Fianda Coffee Roastery and Eatery Payakumbuh (Jl. Tan Malaka No.146, Napar, Kec. Payakumbuh Utara, Kota Payakumbuh, Sumatera Barat 26219).
- **Personality:** Hangat, membumi, jujur sebagai roastery lokal sejak 2018 (bukan kedai minimalis dingin, bukan pula template SaaS).
- **Identity Motif:** Garis bingkai tipis bernuansa buku menu cetak (*editorial ledger rules* 1px) dipadukan aksen tembaga sangrai dan label tag persegi tajam (radius kecil 4px untuk tag/input, 8px untuk kartu/panel, pill hanya jika fungsional seperti tab filter/stepper tidak disamaratakan).

## Color System (R-29: 2 Core + 1 Accent + Neutrals)
- **Light Mode (Warm Roastery Parchment):**
  - Background Base: `#FBF7F1` (krem kertas sangrai hangat)
  - Surface Elevated: `#F2E9DD` (krem gandum / kartu hangat)
  - Surface Card / Modal: `#FFFFFF`
  - Border / Rule: `#D8C9B8` (border komponen >= 3:1 pada input/tombol pakai `#7C6A58`)
  - Ink Primary: `#1E1713` (espresso pekat, rasio kontras ~16:1 pada `#FBF7F1`)
  - Ink Muted: `#5C4D42` (cokelat sangrai sedang, rasio kontras > 6.5:1 pada `#FBF7F1` & `#F2E9DD`)
  - Accent (Burnt Copper / Gula Aren): `#9F3D1A` (rasio kontras > 5.5:1 dengan teks putih `#FFFFFF`)
  - Accent Hover: `#833012`
  - Status Success / Error (paired with text/icon): `#1D6B42` / `#B42318`
- **Dark Mode (Evening Roastery Lounge):**
  - Background Base: `#14100E` (arang kayu sangrai)
  - Surface Elevated: `#1F1916`
  - Surface Card / Modal: `#28201C`
  - Border / Rule: `#4A3D35` (kontrol aktif `#8E7B6E`)
  - Ink Primary: `#F6EFE7`
  - Ink Muted: `#CFC2B5`
  - Accent (Warm Roasted Amber): `#E07A52` (teks gelap `#14100E` di atas `#E07A52`, atau putih di atas `#A4421D` untuk tombol)
  - Status Success / Error (paired with text/icon): `#4ADE80` / `#F87171`

## Typography (R-06)
- **Display / Headings:** `'Fraunces', Georgia, serif` - serif organik dengan nuansa hangat untuk menggambarkan proses sangrai tradisional dan suasana kafe editorial.
- **Body / UI:** `'Plus Jakarta Sans', system-ui, -apple-system, sans-serif` - keterbacaan tinggi untuk bahasa Indonesia, menu, harga, dan form.
- **Code / Order IDs only:** `ui-monospace, SFMono-Regular, Menlo, monospace` dengan `font-variant-numeric: tabular-nums` khusus untuk kode pesanan (`FND-...`) dan jam buka.

## Dial Enforcement
- **ENERGY 2 (Balanced):** Hero editorial kontras tinggi tanpa ornamen AI/glow, aksen tembaga hanya pada CTA utama, indikator tab aktif, dan badge keranjang.
- **RHYTHM 3 (Varied):**
  1. Hero asimetris (teks & jam buka kiri, foto roastery kanan + kartu rating Google terverifikasi).
  2. Pita narasi roastery & status buka real-time WIB 2 kolom offset (berbeda struktur dari hero).
  3. Sorotan dua menu andalan (layout editorial horizontal) lalu daftar katalog interaktif berfilter (grid terstruktur + tombol tambah cepat).
  4. Bagian ulasan Google Maps apa adanya + form catatan pengunjung langsung ke database.
  5. Bagian split Reservasi Meja (form lengkap) + Peta & Alamat lengkap Payakumbuh.
  6. Footer editorial dua kolom fungsional.
- **MOTION 2 (Purposeful Transitions):** Hover lift halus pada kartu menu interaktif, transisi drawer keranjang & modal konfirmasi, serta reveal halus saat scroll yang sepenuhnya dimatikan pada `prefers-reduced-motion: reduce`.

## Decision Log (R-31)
- **Mengapa krem `#FBF7F1` & arang `#14100E`?** Mencerminkan warna kertas menu roastery di siang hari dan kehangatan lounge kopi di malam hari hingga 23.30 WIB, dengan toggle tema penuh.
- **Mengapa Fraunces + Plus Jakarta Sans?** Fraunces memberi karakter kafe sangrai yang khas, sementara Plus Jakarta Sans menjaga ketajaman teks harga dan deskripsi berbahasa Indonesia.
- **Mengapa tidak memakai glassmorphism massal atau gradient biru-ungu?** Semua permukaan dibuat solid dan taktil seperti kertas dan kayu untuk kontras maksimal (R-25) dan identitas kafe lokal (R-01, R-10).
- **Mengapa tidak ada bagian FAQ atau statistik fiktif?** Hanya fakta terverifikasi dari Google Business (rating 4,7/5 dari 185 ulasan, jam operasional, alamat, harga tercantum) yang ditampilkan (R-17, R-28, R-36).
