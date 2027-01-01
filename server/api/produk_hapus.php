<?php
require_once __DIR__ . '/../koneksi.php';
require_login();
$b = json_decode(file_get_contents('php://input'), true) ?? [];
$id = (int)($b['id'] ?? 0);
if (!$id) json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
db()->prepare('DELETE FROM produk WHERE id=?')->execute([$id]);
json_response(['success' => true]);
