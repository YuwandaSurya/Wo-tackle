// Cek format email
export function isValidEmail(email) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(email);
}

// Cek panjang password
export function isValidPassword(password) {
  return password.length >= 6;
}

// Pesan validasi
export function validateForm(email, password) {
  if (!isValidEmail(email)) return 'Format email tidak benar!';
  if (!isValidPassword(password)) return 'Kata sandi minimal 6 karakter!';
  return null;
}

