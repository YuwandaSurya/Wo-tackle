<?php
require_once __DIR__ . '/../koneksi.php';
require_login();
$q = trim($_GET['q'] ?? ''); $k = trim($_GET['kategori'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = max(1, min(50, (int)($_GET['limit'] ?? 6)));
$off = ($page - 1) * $limit;
$where = []; $p = [];
if ($q !== '') { $where[] = '(nama LIKE ? OR barcode LIKE ?)'; $p[] = "%$q%"; $p[] = "%$q%"; }
if ($k !== '') { $where[] = 'kategori = ?'; $p[] = $k; }
$ws = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$total = (int)db()->prepare("SELECT COUNT(*) t FROM produk $ws")->execute($p)
    ? db()->query("SELECT COUNT(*) t FROM produk $ws")->fetch()['t'] : 0;
$c = db()->prepare("SELECT COUNT(*) t FROM produk $ws"); $c->execute($p);
$total = (int)$c->fetch()['t'];
$s = db()->prepare("SELECT id,nama,barcode,kategori,harga,stok,gambar_url FROM produk $ws ORDER BY id DESC LIMIT $limit OFFSET $off");
$s->execute($p);
json_response(['data' => $s->fetchAll(), 'total' => $total, 'page' => $page,
    'limit' => $limit, 'totalPages' => $total ? (int)ceil($total / $limit) : 0]);
