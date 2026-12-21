const API_BASE = 'http://localhost/Wo-tackle/server/api';

// Fungsi registrasi
async function registerUser(name, email, password) {
  try {
    const res = await fetch(`${API_BASE}/register.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, email, password })
    });
    const data = await res.json();
    
    if (data.success && data.token) {
      saveToken(data.token);
      alert('✅ Registrasi berhasil!');
      window.location.href = '../login.php';
    } else {
      alert(data.message || '❌ Registrasi gagal');
    }
  } catch (err) {
    alert('❌ Koneksi ke server gagal');
  }
}

// Fungsi login
async function loginUser(email, password) {
  try {
    const res = await fetch(`${API_BASE}/login.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password })
    });
    const data = await res.json();
    
    if (data.success && data.token) {
      saveToken(data.token);
      alert('✅ Login berhasil!');
      window.location.href = '../index.php';
    } else {
      alert(data.message || '❌ Login gagal');
    }
  } catch (err) {
    alert('❌ Koneksi ke server gagal');
  }
}
