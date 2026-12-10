<?php
require_once __DIR__ . '/config.php';
session_start();
// BACKEND: proteksi halaman, hanya admin yang sudah login
if (!DEMO_MODE && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$page = $page ?? '';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kasir Toko Pancing</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
  <h3>🎣 Kasir Toko Pancing</h3>
  <nav>
    <a href="kasir.php"   class="<?= $page==='kasir'?'on':'' ?>">Kasir</a>
    <a href="produk.php"  class="<?= $page==='produk'?'on':'' ?>">Produk</a>
    <a href="riwayat.php" class="<?= $page==='riwayat'?'on':'' ?>">Riwayat</a>
    <a href="#" onclick="logout();return false">Keluar</a>
  </nav>
</header>
<main>
