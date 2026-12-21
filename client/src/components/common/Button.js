// Membuat tombol
function createButton(text, type) {
  const btn = document.createElement('button');
  btn.type = type;
  btn.textContent = text;
  btn.className = 'btn';
  return btn;
}
