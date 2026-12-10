/* =====================================================================
   api.js  —  SATU-SATUNYA file yang bersentuhan dengan data.
   Sekarang berisi VERSI MOCK (localStorage) supaya frontend bisa jalan sendiri.
   BACKEND: ganti isi tiap fungsi dengan fetch() ke endpoint di server/api/ (lihat server/api/README.md).
   Nama fungsi, parameter, dan bentuk return JANGAN diubah agar frontend tetap jalan.
   ===================================================================== */
const Api = {
  _get(k, d){ try { return JSON.parse(localStorage.getItem(k)) || d } catch(e){ return d } },
  _set(k, v){ localStorage.setItem(k, JSON.stringify(v)) },

  /* POST api/login.php  body:{username,password}  -> {success:true|false} */
  async login(username, password){
    const ok = username === 'admin' && password === 'admin';
    if (ok) this._set('login', true);
    return ok;
  },

  /* POST api/logout.php */
  async logout(){ localStorage.removeItem('login'); },

  /* GET api/produk.php  -> [{id,nama,barcode,harga,stok}] */
  async getProduk(){
    return this._get('produk', [
      {id:1,nama:'Joran Carbon 2.1m',barcode:'8990001',harga:185000,stok:12},
      {id:2,nama:'Reel Spinning 3000',barcode:'8990002',harga:225000,stok:8},
      {id:3,nama:'Senar Nylon 0.30mm',barcode:'8990003',harga:35000,stok:40},
      {id:4,nama:'Kail Set (50 pcs)',barcode:'8990004',harga:25000,stok:3},
      {id:5,nama:'Umpan Soft Lure',barcode:'8990005',harga:45000,stok:20},
      {id:6,nama:'Pelampung Set',barcode:'8990006',harga:15000,stok:30}
    ]);
  },

  /* POST api/produk_simpan.php  body:{id?,nama,barcode,harga,stok}
     id kosong = tambah baru, id ada = update  -> {success:true} */
  async simpanProduk(d){
    const list = await this.getProduk();
    if (d.id) Object.assign(list.find(p => p.id === d.id), d);
    else list.push({...d, id: Date.now()});
    this._set('produk', list);
    return {success:true};
  },

  /* POST api/transaksi.php
     body:{items:[{id,nama,harga,qty}], total, metode:'Tunai'|'QRIS'}
     Backend: simpan transaksi + detail + KURANGI STOK dalam 1 transaksi database.
     -> {no, waktu, items:[{nama,harga,qty}], total, metode}   (error: HTTP 4xx + {message}) */
  async simpanTransaksi(d){
    const list = await this.getProduk();
    d.items.forEach(i => list.find(p => p.id === i.id).stok -= i.qty);
    this._set('produk', list);
    const rw = this._get('riwayat', []);
    const trx = {no: rw.length + 1, waktu: new Date().toLocaleString('id-ID'), items: d.items, total: d.total, metode: d.metode};
    rw.unshift(trx); this._set('riwayat', rw);
    return trx;
  },

  /* GET api/riwayat.php -> [{no,waktu,items:[{nama,qty}],total,metode}] terbaru di atas */
  async getRiwayat(){ return this._get('riwayat', []); },

  /* POST api/qris_buat.php  body:{total} -> {id, qr_url}   (qr_url = gambar QR dari penyedia QRIS) */
  async buatQris(total){ return {id:'QR-' + Date.now(), qr_url:null}; },

  /* GET api/qris_status.php?id=... -> {status:'PENDING'|'PAID'|'FAILED'} */
  async cekQris(id){ await new Promise(r => setTimeout(r, 800)); return {status:'PAID'}; }
};
