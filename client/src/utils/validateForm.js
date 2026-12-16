// Cek format email
function isValidEmail(email) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(email);
}

// Cek panjang password
function isValidPassword(password) {
  return password.length >= 6;
}

// Pesan validasi
function validateForm(email, password) {
  if (!isValidEmail(email)) return '❌ Format email tidak benar!';
  if (!isValidPassword(password)) return '❌ Kata sandi minimal 6 karakter!';
  return null;
}
