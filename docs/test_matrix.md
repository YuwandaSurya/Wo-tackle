# Test Matrix Awal Wo-Tackle

Matriks ini diturunkan dari Tabel 2.3 dokumen Tugas 1 (T11). Kolom Status akan diperbarui saat pengujian dijalankan pada Tugas 4.

| ID | Modul | Skenario | Jenis | Hasil yang diharapkan | Status |
|---|---|---|---|---|---|
| TC-01 | Otorisasi | Kasir mengakses endpoint Pengadaan Supplier atau Rekap Alasan Retur | Negatif | HTTP 403, akses ditolak di sisi server (khusus Admin) | Belum diuji |
| TC-02 | Produk | Tambah produk baru dengan kode barang unik dan harga >= 0 | Positif | HTTP 201, produk tersimpan dengan status aktif | Belum diuji |
| TC-03 | Produk | Tambah atau edit produk memakai kode barang yang sudah ada | Negatif | HTTP 409, pesan kode duplikat tampil, data tidak berubah | Belum diuji |
| TC-04 | Produk | Simpan produk dengan harga negatif atau stok negatif | Batas | Ditolak dengan pesan validasi | Belum diuji |
| TC-05 | Produk | Hapus produk yang sudah pernah masuk riwayat transaksi | Negatif | Ditolak, sistem mengarahkan untuk menonaktifkan produk | Belum diuji |
| TC-06 | Produk | Menonaktifkan dan mengaktifkan kembali status produk | Positif | Produk nonaktif hilang dari katalog kasir, riwayat lama tetap utuh | Belum diuji |
| TC-07 | Kasir | Scan kode barang (Enter) saat pencarian cocok tepat 1 produk aktif | Positif | Produk langsung masuk keranjang, kolom cari dikosongkan | Belum diuji |
| TC-08 | Kasir | Filter katalog berdasarkan status Tersedia, Menipis (<=5), dan Habis | Positif | Daftar produk dan chip ringkasan sesuai sisa stok | Belum diuji |
| TC-09 | Keranjang | Menambah kuantitas melebihi sisa stok | Batas | Ditolak dengan peringatan stok tidak cukup | Belum diuji |
| TC-10 | Keranjang | Membatalkan barang dari keranjang sebelum bayar | Positif | Barang batal tidak masuk riwayat keluar dan tidak dihitung penjualan | Belum diuji |
| TC-11 | Transaksi | Pembayaran tunai dengan uang diterima kurang dari total | Negatif | Ditolak, transaksi tidak tersimpan, stok tidak berubah | Belum diuji |
| TC-12 | Transaksi | Pembayaran sah (tunai atau QRIS) untuk dua jenis barang | Positif | Kode TRX-AAAAMMDD-NNN unik, stok berkurang, tercatat OUT | Belum diuji |
| TC-13 | QRIS | Pembuatan QRIS dinamis untuk dua transaksi berbeda | Positif | Payload EMVCo dan kode referensi berbeda, CRC16 valid | Belum diuji |
| TC-14 | QRIS | Mengubah isi keranjang setelah QRIS dibuat lalu konfirmasi bayar | Negatif | Ditolak, QRIS harus dibuat ulang sesuai total terbaru | Belum diuji |
| TC-15 | Transaksi | Dua kasir menyelesaikan transaksi bersamaan pada hari yang sama | Integrasi | Kode TRX tidak bentrok, pengurangan stok atomik dan konsisten | Belum diuji |
| TC-16 | Pengadaan | Pengadaan valid (supplier, tanggal, barang, jumlah, harga beli) | Positif | HTTP 201, stok bertambah, tercatat IN | Belum diuji |
| TC-17 | Pengadaan | Pengadaan dengan jumlah 0, negatif, atau tanpa supplier | Negatif | Ditolak dengan pesan galat, stok tidak berubah | Belum diuji |
| TC-18 | Retur | Retur manual barang kondisi baik dengan alasan pembeli valid | Positif | HTTP 201, alasan tersimpan, stok aktif bertambah | Belum diuji |
| TC-19 | Retur | Retur manual barang rusak atau cacat dengan alasan pembeli | Positif | HTTP 201, tercatat di stok rusak, stok layak jual tidak bertambah | Belum diuji |
| TC-20 | Retur | Retur manual tanpa mengisi alasan pembeli | Negatif | Ditolak, alasan wajib diisi | Belum diuji |
| TC-21 | Retur | Jumlah retur melebihi jumlah yang dibeli pada transaksi asal | Batas | Ditolak, stok dan riwayat tidak berubah | Belum diuji |
| TC-22 | Retur | Retur kedua pada barang yang sama melebihi sisa jumlah dibeli | Batas | Ditolak, total retur kumulatif tidak boleh melebihi jumlah terjual | Belum diuji |
| TC-23 | Laporan | Pendapatan harian (tunai dan QRIS) setelah ada retur | Positif | Total sesuai transaksi sah, barang retur tidak masuk pendapatan | Belum diuji |
| TC-24 | Laporan | Admin membuka rekap alasan retur dan rekap stok pada tanggal tertentu | Positif | Rekap alasan akurat, stok awal, masuk, keluar, akhir konsisten | Belum diuji |
| TC-25 | Deploy | Smoke test /api/health di lingkungan produksi | Positif | HTTP 200 dari domain publik (bukan localhost) | Belum diuji |
