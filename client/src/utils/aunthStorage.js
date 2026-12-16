const TOKEN_KEY = 'wo_tackle_token';

// Simpan token
function saveToken(token) {
  localStorage.setItem(TOKEN_KEY, token);
}

// Ambil token
function getToken() {
  return localStorage.getItem(TOKEN_KEY);
}

// Hapus token
function clearToken() {
  localStorage.removeItem(TOKEN_KEY);
}
