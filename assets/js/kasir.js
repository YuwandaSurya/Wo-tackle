let produk = [], cart = [], trxAktif = null, qrisId = null;

async function init(){ produk = await Api.getProduk(); renderKasir(); renderCart(); }

function renderKasir(){
  const q = $('cari').value.toLowerCase();
  $('plist').innerHTML = produk.filter(p => p.nama.toLowerCase().includes(q) || p.barcode.includes(q)).map(p =>
    `<div class="prod" onclick="tambahCart(${p.id})"><b>${p.nama}</b><span class="mut">${rp(p.harga)}</span><br><span class="mut">Stok: ${p.stok}</span></div>`).join('');
}
function tambahCart(id){
  const p = produk.find(x => x.id === id), c = cart.find(x => x.id === id);
  if ((c ? c.qty : 0) >= p.stok) return alert('Stok tidak cukup');
  c ? c.qty++ : cart.push({id, nama:p.nama, harga:p.harga, qty:1});
  renderCart();
}
function ubahQty(id, d){
  const c = cart.find(x => x.id === id), p = produk.find(x => x.id === id);
  if (d > 0 && c.qty >= p.stok) return alert('Stok tidak cukup');
  c.qty += d; if (c.qty <= 0) cart = cart.filter(x => x.id !== id);
  renderCart();
}
const totalCart = () => cart.reduce((s, c) => s + c.harga * c.qty, 0);
function renderCart(){
  $('cart').innerHTML = cart.length ? cart.map(c =>
    `<div class="row"><div><b>${c.nama}</b><br><span class="mut">${rp(c.harga)}</span></div>
     <div class="qty"><button onclick="ubahQty(${c.id},-1)">−</button> ${c.qty} <button onclick="ubahQty(${c.id},1)">+</button></div></div>`).join('')
    : '<p class="mut">Belum ada barang.</p>';
  $('total').textContent = rp(totalCart());
}
function kosongkan(){ cart = []; renderCart(); }

/* ---- Pembayaran ---- */
function bayar(){
  if (!cart.length) return alert('Keranjang kosong');
  $('bTotal').textContent = rp(totalCart());
  $('cashBox').classList.add('hide'); $('qrBox').classList.add('hide');
  $('uang').value = ''; $('kembali').textContent = 'Rp 0';
  $('mBayar').classList.remove('hide');
}
async function pilih(m){
  $('cashBox').classList.toggle('hide', m !== 'cash');
  $('qrBox').classList.toggle('hide', m !== 'qris');
  if (m === 'qris'){
    $('qrStatus').textContent = 'Menunggu pembayaran…';
    const r = await Api.buatQris(totalCart()); qrisId = r.id;
    // BACKEND: kalau r.qr_url ada, tampilkan sebagai gambar QR (ganti kotak .qr)
    if (r.qr_url) $('qrBox').querySelector('.qr').style.cssText = `background:url(${r.qr_url}) center/cover`;
  }
}
function hitungKembali(){ const k = $('uang').value - totalCart(); $('kembali').textContent = k >= 0 ? rp(k) : 'Uang kurang'; }
async function cekQris(){
  $('qrStatus').textContent = 'Memeriksa…';
  const r = await Api.cekQris(qrisId);
  if (r.status === 'PAID'){ $('qrStatus').textContent = 'LUNAS ✔'; setTimeout(() => selesaiBayar('QRIS'), 600); }
  else $('qrStatus').textContent = r.status === 'FAILED' ? 'Gagal' : 'Belum dibayar';
}
async function selesaiBayar(metode){
  if (metode === 'Tunai' && $('uang').value - totalCart() < 0) return alert('Uang kurang');
  try {
    trxAktif = await Api.simpanTransaksi({items: cart, total: totalCart(), metode});
  } catch(e){ return alert(e.message || 'Transaksi gagal'); }
  produk = await Api.getProduk();           // stok terbaru
  tutup('mBayar'); tampilStruk();
}

/* ---- Struk ---- */
function tampilStruk(){
  const t = trxAktif;
  $('sWaktu').textContent = 'No. ' + t.no + ' • ' + t.waktu;
  $('sItems').innerHTML = t.items.map(i =>
    `<div class="row"><span>${i.nama}<br>${i.qty} x ${rp(i.harga)}</span><span>${rp(i.qty * i.harga)}</span></div>`).join('');
  $('sTotal').textContent = rp(t.total); $('sMetode').textContent = t.metode;
  $('mStruk').classList.remove('hide');
}
function konfirmasiSelesai(){ tutup('mStruk'); cart = []; renderCart(); renderKasir(); }

init();
