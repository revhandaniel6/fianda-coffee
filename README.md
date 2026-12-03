# Fianda Coffee Roastery & Eatery Payakumbuh (Fullstack Web App)

Aplikasi web fullstack untuk **Fianda Coffee Roastery and Eatery Payakumbuh** (`Jl. Tan Malaka No.146, Napar, Kec. Payakumbuh Utara, Kota Payakumbuh, Sumatera Barat 26219`) berbasis **PHP 8.1 + SQLite**.

## Cara Menjalankan Langsung

### Windows (1 Klik atau Terminal)
Klik ganda `start.bat` atau jalankan di PowerShell/CMD dari folder proyek:
```powershell
php -S 127.0.0.1:8080 -t public
```
Lalu buka:
- **Halaman Pelanggan:** `http://127.0.0.1:8080`
- **Lacak Pesanan & Reservasi:** `http://127.0.0.1:8080/lacak.php`
- **Panel Kasir & Dapur:** `http://127.0.0.1:8080/admin.php` (akun bawaan: username `kasir`, sandi `fianda146`)

Database SQLite (`database/fianda.sqlite`) dibuat dan diisi data awal secara otomatis saat permintaan pertama diterima.

## Fitur Utama
- **Katalog Menu & Pemesanan Online:** Filter kategori, pencarian langsung, keranjang persisten, pilihan layanan Dine-in, Pickup Kasir, atau Delivery area Payakumbuh (Fianda Booster & eatery).
- **Reservasi Meja:** Pemesanan area Indoor, Outdoor, dan Rooftop lengkap dengan validasi jam operasional nyata WIB Payakumbuh (`09.00 - 23.00`, Jumat `09.00 - 23.30`).
- **Pelacakan Status:** Pencarian kode pesanan (`FND-...`), kode reservasi (`RSV-...`), atau nomor WhatsApp.
- **Ulasan Asli & Catatan Pengunjung:** Menampilkan rating 4,7/5 (185 ulasan Google) beserta formulir catatan tamu yang tersimpan di SQLite.
- **Panel Kasir & Dapur (`/admin.php`):** Login sesi staf, pemantauan metrik harian langsung dari SQLite, pembaruan status pesanan/reservasi, serta CRUD katalog menu & harga.
