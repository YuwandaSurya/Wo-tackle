// Membuat form registrasi
function createRegisterForm(containerId) {
  const container = document.getElementById(containerId);
  container.innerHTML = '';

  const form = document.createElement('form');
  form.id = 'register-form';

  const nameDiv = createInput('text', 'register-name', 'Nama lengkap', 'Nama');
  const emailDiv = createInput('email', 'register-email', 'Masukkan email', 'Email');
  const passDiv = createInput('password', 'register-password', 'Minimal 6 karakter', 'Kata Sandi');
  const btn = createButton('Daftar', 'submit');

  form.appendChild(nameDiv);
  form.appendChild(emailDiv);
  form.appendChild(passDiv);
  form.appendChild(btn);

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('register-name').value;
    const email = document.getElementById('register-email').value;
    const password = document.getElementById('register-password').value;
    
    const error = validateForm(email, password);
    if (error) {
      alert(error);
      return;
    }

    registerUser(name, email, password);
  });

  container.appendChild(form);
}
