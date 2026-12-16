<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengadaan - Wo-Tackle</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<section class="page-container">
    <div class="card">
        <h3>📦 Pengadaan Barang</h3>
        <p class="deskripsi">Catat stok baru dari supplier. Stok barang otomatis bertambah setelah disimpan.</p>
        
        <form class="form-pengadaan">
            <div class="form-grid">
                <div class="form-group">
                    <label>Supplier</label>
                    <input type="text" placeholder="Nama supplier">
                </div>
                <div class="form-group">
                    <label>Barang</label>
                    <select>
                        <option>Pilih barang...</option>
                        <option>Joran Carbon 2.1m</option>
                        <option>Reel Spinning 3000</option>
                        <option>Senar Nylon 0.30mm</option>
                        <option>Kail Set (50 pcs)</option>
                        <option>Umpan Soft Lure</option>
                        <option>Pelampung Set</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Masuk</label>
                    <input type="number" value="0">
                </div>
                <div class="form-group">
                    <label>Tanggal Barang Masuk</label>
                    <input type="date" value="2026-12-16">
                </div>
                <div class="form-group">
                    <label>Catatan (opsional)</label>
                    <input type="text" placeholder="No. surat jalan / keterangan">
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan Pengadaan</button>
        </form>
    </div>

    <div class="card">
        <h3>Riwayat Pengadaan</h3>
        <div class="search-box">
            <input type="text" placeholder="Cari supplier / barang...">
        </div>

        <div class="stat-box">
            <div class="stat-item">
                <span>Pengadaan Bulan Ini</span>
                <strong>0</strong>
            </div>
            <div class="stat-item">
                <span>Unit Masuk Bulan Ini</span>
                <strong>0</strong>
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal Masuk</th>
                    <th>
