<?php
require_once __DIR__ . '/../koneksi.php';
require_login();
json_response([
    'totalProduk'    => (int)db()->query('SELECT COUNT(*) FROM produk')->fetchColumn(),
    'totalStok'      => (int)db()->query('SELECT COALESCE(SUM(stok),0) FROM produk')->fetchColumn(),
    'nilaiStok'      => (int)db()->query('SELECT COALESCE(SUM(stok*harga),0) FROM produk')->fetchColumn(),
    'totalTransaksi' => (int)db()->query('SELECT COUNT(*) FROM transaksi')->fetchColumn(),
    'omset'          => (int)db()->query('SELECT COALESCE(SUM(total),0) FROM transaksi')->fetchColumn(),
    'perKategori'    => db()->query('SELECT kategori, COUNT(*) jml FROM produk GROUP BY kategori')->fetchAll(),
]);
