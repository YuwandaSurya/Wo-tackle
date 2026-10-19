# Kasir Toko Pancing — Frontend

Stack: PHP, MySQL, Laragon. Bagian ini = FRONTEND (sudah jalan dengan data dummy).

## Cara jalankan
1. Salin folder ini ke `C:\laragon\www\kasir-pancing\`
2. Start Laragon, buka `http://localhost/kasir-pancing/` (demo login: admin / admin)

## Struktur
```
login.php, kasir.php, produk.php, riwayat.php   halaman
includes/   config.php (DEMO_MODE), header.php, footer.php
assets/css/style.css
assets/js/  api.js (LAPISAN DATA, diganti backend), common.js, kasir.js, produk.js, riwayat.js
api/        README.md = kontrak endpoint (diisi backend)
database/   schema.sql = usulan tabel
```
Tugas backend: baca `api/README.md`, import `database/schema.sql`, buat file di `api/`, lalu ganti `assets/js/api.js`.
