<?php $page = 'produk'; include 'includes/header.php'; ?>
<div class="card">
  <h3>Manajemen Produk & Stok</h3>
  <form class="form" onsubmit="return simpan(event)">
    <input id="fn" placeholder="Nama barang" required>
    <input id="fb" placeholder="Kode barcode" required>
    <input id="fh" type="number" min="0" placeholder="Harga" required>
    <input id="fs" type="number" min="0" placeholder="Stok" required>
    <button class="btn" id="fbtn">Simpan</button>
  </form>
  <input id="cariP" placeholder="Cari produk…" oninput="renderProduk()" style="margin-bottom:10px">
  <div class="scroll"><table><thead><tr><th>Nama</th><th>Barcode</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody id="tbP"></tbody></table></div>
</div>
<?php include 'includes/footer.php'; ?>
<script src="assets/js/produk.js"></script>
</body></html>
