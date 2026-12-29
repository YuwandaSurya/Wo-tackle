<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        init_db($pdo);
    }
    return $pdo;
}

function init_db(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS produk (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL, barcode TEXT NOT NULL UNIQUE,
        kategori TEXT, harga INTEGER DEFAULT 0, stok INTEGER DEFAULT 0,
        gambar_url TEXT)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS transaksi (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        waktu DATETIME DEFAULT CURRENT_TIMESTAMP,
        total INTEGER DEFAULT 0, metode TEXT, qris_ref TEXT)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS detail_transaksi (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        transaksi_id INTEGER NOT NULL, produk_id INTEGER NOT NULL,
        nama TEXT, harga INTEGER, qty INTEGER,
        FOREIGN KEY(transaksi_id) REFERENCES transaksi(id),
        FOREIGN KEY(produk_id) REFERENCES produk(id))");

    if ((int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn() === 0) {
        $pdo->prepare('INSERT INTO admin (username,password_hash) VALUES (?,?)')
            ->execute(['admin', password_hash('admin', PASSWORD_DEFAULT)]);
    }
    if ((int)$pdo->query('SELECT COUNT(*) FROM produk')->fetchColumn() === 0) {
        $ins = $pdo->prepare('INSERT INTO produk (nama,barcode,kategori,harga,stok) VALUES (?,?,?,?,?)');
        foreach ([
            ['Joran Carbon 2.1m','8990001','Joran',185000,12],
            ['Reel Spinning 3000','8990002','Reel',225000,8],
            ['Senar Nylon 0.30mm','8990003','Senar',35000,40],
            ['Kail Set 50 pcs','8990004','Kail',25000,3],
            ['Umpan Soft Lure','8990005','Umpan',45000,20],
            ['Pelampung Set','8990006','Pelampung',15000,30],
            ['Pancingan Set Komplit','8990007','Set',350000,5],
            ['Tas Pancing Waterproof','8990008','Aksesoris',120000,7],
        ] as $row) $ins->execute($row);
    }
}

function json_response($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: http://localhost');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') exit;
    echo json_encode($data);
    exit;
}

function require_login(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin'])) {
        json_response(['success' => false, 'message' => 'Belum login'], 401);
    }
}
