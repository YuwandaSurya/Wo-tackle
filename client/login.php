<?php require_once 'includes/config.php'; ?><!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — Kasir Toko Pancing</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<section id="login">
  <form class="card" onsubmit="return doLogin(event)">
    <h2>🎣 Kasir Toko Pancing</h2>
    <span class="mut">Khusus admin toko</span>
    <input id="u" placeholder="Username" required>
    <input id="p" type="password" placeholder="Password" required>
    <span id="err" class="low hide">Username atau password salah</span>
    <button class="btn">Masuk</button>
  </form>
</section>
<script src="assets/js/api.js"></script>
<script>
async function doLogin(e){
  e.preventDefault();
  const ok = await Api.login(document.getElementById('u').value, document.getElementById('p').value);
  if (ok) location.href = 'kasir.php';
  else document.getElementById('err').classList.remove('hide');
  return false;
}
</script>
</body></html>
