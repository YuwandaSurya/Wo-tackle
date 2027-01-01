<?php
require_once __DIR__ . '/../koneksi.php';
require_login();
$b = json_decode(file_get_contents('php://input'), true) ?? [];
$id = !empty($b['id']) ? (int)$b['id'] : null;
$data = [trim($b['nama'] ?? ''), trim($b['barcode'] ?? ''), trim($b['kategori'] ?? ''),
         (int)($b['harga'] ?? 0), (int)($b['stok'] ?? 0), $b['gambar_url'] ?? null];
if (!$data[0] || !$data[1]) json_response(['success' => false, 'message' => 'Nama & barcode wajib'], 400);
if ($id) { $data[] = $id;
    db()->prepare('UPDATE produk SET nama=?,barcode=?,kategori=?,harga=?,stok=?,gambar_url=? WHERE id=?')->execute($data);
} else {
    db()->prepare('INSERT INTO produk (nama,barcode,kategori,harga,stok,gambar_url) VALUES (?,?,?,?,?,?)')->execute($data);
}
json_response(['success' => true]);
