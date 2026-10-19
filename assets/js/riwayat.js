(async function(){
  const list = await Api.getRiwayat();
  $('kosongR').classList.toggle('hide', list.length > 0);
  $('tbR').innerHTML = list.map(t =>
    `<tr><td>${t.no}</td><td>${t.waktu}</td><td>${t.items.map(i => i.nama + ' x' + i.qty).join(', ')}</td><td>${rp(t.total)}</td><td>${t.metode}</td></tr>`).join('');
})();
