<?php $page = 'kasir'; include 'includes/header.php'; ?>
<div class="grid">
  <div class="card">
    <input id="cari" placeholder="Cari nama / scan barcode…" oninput="renderKasir()">
    <div id="plist" class="plist"></div>
  </div>
  <div class="card">
    <h3>Keranjang</h3>
    <div id="cart"></div>
    <div class="total">Total: <span id="total">Rp 0</span></div>
    <button class="btn ok" style="width:100%" onclick="bayar()">Bayar</button>
    <button class="btn line" style="width:100%;margin-top:6px" onclick="kosongkan()">Kosongkan</button>
  </div>
</div>

<!-- Modal pembayaran -->
<div id="mBayar" class="modal hide"><div class="card">
  <h3>Pembayaran</h3>
  <div class="total" id="bTotal"></div>
  <div class="opt"><button class="btn line" onclick="pilih('cash')">💵 Tunai</button><button class="btn line" onclick="pilih('qris')">📱 QRIS</button></div>
  <div id="cashBox" class="hide">
    <input id="uang" type="number" placeholder="Uang diterima" oninput="hitungKembali()">
    <p>Kembalian: <b id="kembali">Rp 0</b></p>
    <button class="btn ok" style="width:100%" onclick="selesaiBayar('Tunai')">Konfirmasi Bayar</button>
  </div>
  <div id="qrBox" class="hide" style="text-align:center">
    <div class="qr"></div>
    <p class="mut">Scan sesuai nominal. Status: <b id="qrStatus">Menunggu pembayaran…</b></p>
    <button class="btn" onclick="cekQris()">Cek Status Pembayaran</button>
  </div>
  <button class="btn line" onclick="tutup('mBayar')">Batal</button>
</div></div>

<!-- Modal struk (tetap tampil sampai tombol Selesai ditekan) -->
<div id="mStruk" class="modal hide"><div class="card struk">
  <h3 style="text-align:center">🎣 Toko Pancing</h3>
  <div class="mut" id="sWaktu" style="text-align:center"></div><hr style="width:100%">
  <div id="sItems"></div><hr style="width:100%">
  <div class="row"><b>TOTAL</b><b id="sTotal"></b></div>
  <div class="row"><span>Metode</span><span id="sMetode"></span></div>
  <button class="btn ok" onclick="konfirmasiSelesai()">Selesai / Konfirmasi</button>
</div></div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/kasir.js"></script>
</body></html>
