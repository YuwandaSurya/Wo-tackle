// Membuat elemen input
function createInput(type, id, placeholder, labelText) {
  const wrapper = document.createElement('div');
  wrapper.className = 'form-group';

  const label = document.createElement('label');
  label.setAttribute('for', id);
  label.textContent = labelText;

  const input = document.createElement('input');
  input.type = type;
  input.id = id;
  input.placeholder = placeholder;
  input.className = 'form-input';

  wrapper.appendChild(label);
  wrapper.appendChild(input);
  return wrapper;
}
