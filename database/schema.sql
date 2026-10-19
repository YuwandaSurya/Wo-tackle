-- Usulan skema (boleh disesuaikan teman backend, asal bentuk JSON API tetap sama)
CREATE DATABASE IF NOT EXISTS kasir_pancing CHARACTER SET utf8mb4;
USE kasir_pancing;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL          -- pakai password_hash() / password_verify()
);

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  barcode VARCHAR(50) NOT NULL UNIQUE,
  harga INT NOT NULL,
  stok INT NOT NULL DEFAULT 0
);

CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total INT NOT NULL,
  metode ENUM('Tunai','QRIS') NOT NULL,
  qris_ref VARCHAR(100) NULL                   -- id transaksi dari penyedia QRIS
);

CREATE TABLE detail_transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaksi_id INT NOT NULL,
  produk_id INT NOT NULL,
  nama VARCHAR(100) NOT NULL,                  -- salinan nama & harga saat transaksi
  harga INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id),
  FOREIGN KEY (produk_id) REFERENCES produk(id)
);
