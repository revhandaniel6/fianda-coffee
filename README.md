# Fianda Coffee Roastery & Eatery Payakumbuh

Website untuk **Fianda Coffee Roastery and Eatery Payakumbuh** (`Jl. Tan Malaka No.146, Napar, Kec. Payakumbuh Utara, Kota Payakumbuh, Sumatera Barat 26219`).

## 1. Edisi GitHub Pages (Domain github.io)
Website versi statis dapat dibuka langsung melalui domain GitHub Pages:
- https://revhandaniel6.github.io/fianda-coffee/

Folder sumber GitHub Pages berada di `docs/` (`index.html`, `lacak.html`, `admin.html`). Karena GitHub Pages hanya melayani berkas statis tanpa PHP/SQLite, pesanan, reservasi meja, dan pembaruan katalog di versi ini disimpan pada penyimpanan lokal browser (`localStorage`).

## 2. Edisi Fullstack PHP 8.1 + SQLite
Untuk penyimpanan database SQLite terpusat dan panel kasir multi-perangkat:
Klik ganda `start.bat` atau jalankan di PowerShell/CMD dari folder proyek:
```powershell
php -S 127.0.0.1:8080 -t public
```
Lalu buka:
- **Halaman Pelanggan:** `http://127.0.0.1:8080`
- **Lacak Pesanan & Reservasi:** `http://127.0.0.1:8080/lacak.php`
- **Panel Kasir & Dapur:** `http://127.0.0.1:8080/admin.php` (akun bawaan: username `kasir`, sandi `fianda146`)

Database SQLite (`database/fianda.sqlite`) dibuat dan diisi data awal secara otomatis saat permintaan pertama diterima.
