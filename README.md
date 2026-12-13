# Wo-Tackle

Aplikasi kasir toko pancing dengan PHP dan MySQL. Antarmuka saat ini berjalan dalam mode demo menggunakan data di `localStorage`.

## Menjalankan aplikasi

1. Salin repositori ke `C:\laragon\www\kasir-pancing\`.
2. Jalankan Laragon, lalu buka `http://localhost/kasir-pancing/client/`.
3. Login demo: `admin` / `admin`.

## Struktur

```text
.github/
  ISSUE_TEMPLATE/
  workflows/
client/
assets/
css/
js/
includes/
src/
assets
components/
pages/
*.php
.env.example
server/
  api/README.md
  .env.example
docs/
  database_schema.sql
  test_matrix.md
.gitignore
LICENSE
README.md
```

- `client/` berisi halaman PHP, aset, dan include untuk antarmuka kasir.
- `server/api/README.md` menjelaskan kontrak endpoint yang perlu dibuat backend.
- `docs/database_schema.sql` adalah usulan skema database.
- `docs/test_matrix.md` berisi pemeriksaan manual fitur aplikasi.

Untuk menyiapkan backend, ikuti `server/api/README.md`. API belum diimplementasikan; aplikasi tetap menggunakan data demo sampai backend disambungkan.
