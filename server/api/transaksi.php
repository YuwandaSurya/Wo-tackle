<?php
require_once __DIR__ . '/../koneksi.php';
require_login();
$b = json_decode(file_get_contents('php://input'), true) ?? [];
$items = $b['items'] ?? [];
$metode = in_array($b['metode'] ?? '', ['Tunai', 'QRIS']) ? $b['metode'] : 'Tunai';
if (!$items) json_response(['success' => false, 'message' => 'Keranjang kosong'], 400);
$pdo = db(); $pdo->beginTransaction();
try {
    $total = 0; $detail = [];
    $st = $pdo->prepare('SELECT id,nama,harga,stok FROM produk WHERE id=?');
    $up = $pdo->prepare('UPDATE produk SET stok = stok - ? WHERE id=?');
    foreach ($items as $i) {
        $st->execute([(int)$i['id']]); $p = $st->fetch();
        if (!$p) throw new Exception('Produk tidak ditemukan');
        if ($p['stok'] < (int)$i['qty']) throw new Exception('Stok ' . $p['nama'] . ' tidak cukup');
        $total += $p['harga'] * (int)$i['qty'];
        $detail[] = ['produk_id' => $p['id'], 'nama' => $p['nama'], 'harga' => $p['harga'], 'qty' => (int)$i['qty']];
        $up->execute([(int)$i['qty'], $p['id']]);
    }
    $pdo->prepare('INSERT INTO transaksi (total,metode) VALUES (?,?)')->execute([$total, $metode]);
    $trx = (int)$pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO detail_transaksi (transaksi_id,produk_id,nama,harga,qty) VALUES (?,?,?,?,?)');
    foreach ($detail as $d) $ins->execute([$trx, $d['produk_id'], $d['nama'], $d['harga'], $d['qty']]);
    $pdo->commit();
    json_response(['no' => $trx, 'waktu' => date('Y-m-d H:i:s'), 'items' => $detail, 'total' => $total, 'metode' => $metode]);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['success' => false, 'message' => $e->getMessage()], 400);
}
