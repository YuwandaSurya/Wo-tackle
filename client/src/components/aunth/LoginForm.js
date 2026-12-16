// Membuat form login
function createLoginForm(containerId) {
  const container = document.getElementById(containerId);
  container.innerHTML = '';

  const form = document.createElement('form');
  form.id = 'login-form';

  const emailDiv = createInput('email', 'login-email', 'Masukkan email', 'Email');
  const passDiv = createInput('password', 'login-password', 'Masukkan kata sandi', 'Kata Sandi');
  const btn = createButton('Masuk', 'submit');

  form.appendChild(emailDiv);
  form.appendChild(passDiv);
  form.appendChild(btn);

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    const error = validateForm(email, password);
    if (error) {
      alert(error);
      return;
    }

    loginUser(email, password);
  });

  container.appendChild(form);
}
