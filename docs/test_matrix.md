# Test Matrix

Dokumen ini berisi skenario pengujian manual untuk memeriksa fungsi utama aplikasi kasir pada mode demo, mulai dari login hingga riwayat transaksi.

| Area | Skenario | Hasil yang diharapkan |
|----|----|----|
| Login | Login dengan `admin` / `admin` | Berhasil masuk ke halaman kasir |
| Login | Login dengan kredensial yang salah | Pesan kesalahan ditampilkan |
| Navigasi | Buka halaman Kasir, Produk, dan Riwayat | Halaman yang dipilih terbuka dan navigasi aktif ditandai |
| Produk | Buka daftar produk dan simpan perubahan | Daftar tampil dan perubahan tersimpan di `localStorage` |
| Transaksi | Tambahkan produk ke keranjang lalu selesaikan transaksi | Transaksi tercatat dan stok demo berkurang |
| Riwayat | Buka riwayat setelah transaksi selesai | Transaksi terbaru tampil di urutan teratas |
| Penyegaran | Muat ulang halaman setelah perubahan data | Data demo tetap tersedia di browser yang sama |
