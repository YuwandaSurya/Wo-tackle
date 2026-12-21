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
  if (ok) location.href = 'Wo-Tackle.html';
  else document.getElementById('err').classList.remove('hide');
  return false;
}
</script>
    <script src="src/components/common/Input.js"></script>
    <script src="src/components/common/Button.js"></script>
    <script src="src/utils/validateForm.js"></script>
    <script src="src/utils/authStorage.js"></script>
    <script src="src/api/auth.js"></script>
    <script src="src/components/auth/LoginForm.js"></script>
    <script src="src/pages/login.js"></script>
</body></html>
