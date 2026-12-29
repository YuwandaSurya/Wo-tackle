<?php
require_once __DIR__ . '/../koneksi.php';
require_login();
$rows = db()->query('SELECT id,waktu,total,metode FROM transaksi ORDER BY id DESC')->fetchAll();
$ins = db()->prepare('SELECT nama,qty,harga FROM detail_transaksi WHERE transaksi_id=?');
foreach ($rows as &$r) { $ins->execute([$r['id']]); $r['items'] = $ins->fetchAll(); $r['no'] = $r['id']; }
json_response($rows);
