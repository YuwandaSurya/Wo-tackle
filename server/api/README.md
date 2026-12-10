# Kontrak API (untuk teman backend)

Semua endpoint: balas **JSON** (`Content-Type: application/json`), kirim body JSON.
Endpoint selain login wajib cek `$_SESSION['admin']`, kalau belum login balas HTTP 401.
Buat file PHP di folder `api/` dengan nama persis seperti di bawah.

| File | Method | Body / Query | Balasan sukses |
|---|---|---|---|
| `login.php` | POST | `{username, password}` | `{"success":true}` / `{"success":false}` |
| `logout.php` | POST | - | `{"success":true}` |
| `produk.php` | GET | - | `[{id,nama,barcode,harga,stok}]` |
| `produk_simpan.php` | POST | `{id?,nama,barcode,harga,stok}` (id kosong = tambah, ada = update) | `{"success":true}` |
| `transaksi.php` | POST | `{items:[{id,nama,harga,qty}], total, metode:"Tunai"\|"QRIS"}` | `{no,waktu,items:[{nama,harga,qty}],total,metode}` |
| `riwayat.php` | GET | - | `[{no,waktu,items:[{nama,qty}],total,metode}]` (terbaru di atas) |
| `qris_buat.php` | POST | `{total}` | `{id, qr_url}` |
| `qris_status.php` | GET | `?id=...` | `{status:"PENDING"\|"PAID"\|"FAILED"}` |

Catatan penting:
1. `transaksi.php`: simpan transaksi + detail + **kurangi stok** dalam satu transaksi database (`BEGIN`/`COMMIT`). Kalau stok tidak cukup, balas HTTP 400 `{"message":"Stok X tidak cukup"}` (pesan ditampilkan ke admin).
2. Hitung ulang `total` di server dari harga di database; jangan percaya total dari browser.
3. QRIS dinamis butuh penyedia (mis. Midtrans / Xendit). `qr_url` = gambar QR dari penyedia.
4. Pakai prepared statement (PDO) untuk semua query.

## Cara menyambungkan
1. Salin `server/.env.example` menjadi `server/.env` dan isi konfigurasi database. Jangan commit file `.env`.
2. Import `docs/database_schema.sql` di phpMyAdmin (Laragon).
3. Buat file API di folder `server/api/`.
4. Di `client/assets/js/api.js`, ganti isi tiap fungsi `Api.*` dari versi mock menjadi `fetch('../server/api/....php')`. Contoh:
   ```js
   async getProduk(){ const r = await fetch('../server/api/produk.php'); return r.json(); },
   async login(u,p){
     const r = await fetch('../server/api/login.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({username:u,password:p})});
     return (await r.json()).success;
   },
   ```
5. Di `client/includes/config.php` ubah `DEMO_MODE` menjadi `false` (mengaktifkan proteksi session PHP).
