<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok - Wo-Tackle</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<section class="page-container">
    <div class="page-header">
        <h2>Rekap Stok Harian</h2>
        <div class="date-box">
            <input type="date" value="2026-12-16">
            <button class="btn btn-primary">Hari ini</button>
        </div>
    </div>

    <div class="search-box">
        <input type="text" placeholder="Cari barang...">
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Stok Awal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Joran Carbon 2.1m</td>
                <td>12</td>
                <td class="text-hijau">0</td>
                <td class="text-merah">0</td>
                <td>12</td>
            </tr>
            <tr>
                <td>Reel Spinning 3000</td>
                <td>8</td>
                <td class="text-hijau">0</td>
                <td class="text-merah">0</td>
                <td>8</td>
            </tr>
            <tr>
                <td>Senar Nylon 0.30mm</td>
                <td>40</td>
                <td class="text-hijau">0</td>
                <td class="text-merah">0</td>
                <td>40</td>
            </tr>
            <tr>
                <td>Kail Set (50 pcs)</td>
                <td>3</td>
                <td class="text-hijau">0</td>
                <td class="text-merah">0</td>
                <td>3</td>
            </tr>
            <tr>
                <td>Umpan Soft Lure</td>
                <td>20</td>
                <td class="text-hijau">0</td>
                <td class="text-merah">0</td>
                <td>20</td>
            </tr>
            <tr>
                <td>Pelampung Set</td>
                <td>30</td>
                <td class="text-hijau">0</td>
                <td class="text-merah">0</td>
                <td>30</td>
            </tr>
        </tbody>
    </table>

    <p class="catatan">Klik baris barang untuk melihat rincian masuk/keluar beserta kode transaksinya.</p>
</section>

</body>
</html>
