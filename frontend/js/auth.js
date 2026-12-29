// Dipakai login.html dan register.html
showFlash();

$('#login-form')?.addEventListener('submit', (e) => submitForm(e, async (form) => {
  const result = await apiFetch('/auth/login', {
    method: 'POST',
    body: JSON.stringify(Object.fromEntries(new FormData(form))),
    noRedirect: true, // 401 di sini = email/password salah, bukan sesi berakhir
  });
  saveSession(result);
  location.href = 'index.html';
}));

$('#register-form')?.addEventListener('submit', (e) => submitForm(e, async (form) => {
  await apiFetch('/auth/register', {
    method: 'POST',
    body: JSON.stringify(Object.fromEntries(new FormData(form))),
    noRedirect: true,
  });
  goToLogin('Registrasi berhasil, silakan login.', false);
}));
