import { describe, it, expect } from 'vitest';
import { isValidEmail, isValidPassword, validateForm } from './validateForm.js';

describe('isValidEmail', () => {
  it('mengembalikan true untuk email yang valid', () => {
    expect(isValidEmail('user@example.com')).toBe(true);
  });

  it('mengembalikan false untuk email tanpa @', () => {
    expect(isValidEmail('userexample.com')).toBe(false);
  });
});

describe('isValidPassword', () => {
  it('mengembalikan true jika password minimal 6 karakter', () => {
    expect(isValidPassword('123456')).toBe(true);
  });

  it('mengembalikan false jika password kurang dari 6 karakter', () => {
    expect(isValidPassword('12345')).toBe(false);
  });
});

describe('validateForm', () => {
  it('mengembalikan null jika email dan password benar', () => {
    expect(validateForm('test@mail.com', '123456')).toBe(null);
  });

  it('mengembalikan pesan error jika email tidak valid', () => {
    expect(validateForm('salah-format', '123456')).toBe('Format email tidak benar!');
  });

  it('mengembalikan pesan error jika password kurang dari 6 karakter', () => {
    expect(validateForm('test@mail.com', '12345')).toBe('Kata sandi minimal 6 karakter!');
  });
});
