let produk = [], editId = null;

async function init(){ produk = await Api.getProduk(); renderProduk(); }

function renderProduk(){
  const q = $('cariP').value.toLowerCase();
  $('tbP').innerHTML = produk.filter(p => p.nama.toLowerCase().includes(q) || p.barcode.includes(q)).map(p =>
    `<tr><td>${p.nama}</td><td>${p.barcode}</td><td>${rp(p.harga)}</td><td class="${p.stok <= 5 ? 'low' : ''}">${p.stok}</td>
     <td><button class="btn line" onclick="editProduk(${p.id})">Edit</button></td></tr>`).join('');
}
async function simpan(e){
  e.preventDefault();
  const d = {id: editId, nama:$('fn').value, barcode:$('fb').value, harga:+$('fh').value, stok:+$('fs').value};
  await Api.simpanProduk(d);
  editId = null; $('fbtn').textContent = 'Simpan'; e.target.reset();
  produk = await Api.getProduk(); renderProduk();
  return false;
}
function editProduk(id){
  const p = produk.find(x => x.id === id); editId = id;
  $('fn').value = p.nama; $('fb').value = p.barcode; $('fh').value = p.harga; $('fs').value = p.stok;
  $('fbtn').textContent = 'Update'; $('fn').focus();
}
init();
