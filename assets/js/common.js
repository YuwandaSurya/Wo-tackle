const $  = id => document.getElementById(id);
const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const tutup = id => $(id).classList.add('hide');

// Mode demo: kalau belum login, kembali ke halaman login
if (window.DEMO_MODE && !localStorage.getItem('login')) location.href = 'login.php';

async function logout(){ await Api.logout(); location.href = 'login.php'; }
