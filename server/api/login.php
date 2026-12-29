<?php
require_once __DIR__ . '/../koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') json_response(['success' => false], 405);
$b = json_decode(file_get_contents('php://input'), true);
if (!is_array($b)) $b = $_POST;
$stmt = db()->prepare('SELECT id, password_hash FROM admin WHERE username = ?');
$stmt->execute([trim($b['username'] ?? '')]);
$a = $stmt->fetch();
if ($a && password_verify($b['password'] ?? '', $a['password_hash'])) {
  $_SESSION['admin'] = $a['id'];
  json_response(['success' => true]);
}
json_response(['success' => false, 'message' => 'Login gagal'], 401);
