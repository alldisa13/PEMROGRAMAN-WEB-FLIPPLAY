// Konfigurasi terpusat: satu-satunya tempat alamat backend ditulis
const API_BASE_URL = 'http://127.0.0.1:8000/api';

const $ = (selector) => document.querySelector(selector);
const getRole = () => localStorage.getItem('role');
const isLoggedIn = () => Boolean(localStorage.getItem('token'));

function saveSession(result) {
  localStorage.setItem('token', result.token);
  localStorage.setItem('role', result.user.role);
  localStorage.setItem('userName', result.user.name);
}

function clearSession() {
  ['token', 'role', 'userName'].forEach((key) => localStorage.removeItem(key));
}

function notify(text, isError = false) {
  const el = $('#notice');
  el.textContent = text;
  el.className = isError ? 'error' : 'ok';
}

// Pesan yang harus tetap tampil setelah pindah halaman (mis. "sesi berakhir")
function goToLogin(text, isError = true) {
  sessionStorage.setItem('flash', JSON.stringify({ text, isError }));
  location.href = 'login.html';
}

function showFlash() {
  const flash = sessionStorage.getItem('flash');
  if (!flash) return;
  sessionStorage.removeItem('flash');
  const { text, isError } = JSON.parse(flash);
  notify(text, isError);
}

// Semua request ke backend lewat fungsi ini
async function apiFetch(endpoint, options = {}) {
  const { noRedirect, ...fetchOptions } = options;
  const token = localStorage.getItem('token');
  const headers = { Accept: 'application/json', ...fetchOptions.headers };

  if (fetchOptions.body && !(fetchOptions.body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
  }
  if (token) headers.Authorization = `Bearer ${token}`;

  let response;
  try {
    response = await fetch(`${API_BASE_URL}${endpoint}`, { ...fetchOptions, headers });
  } catch {
    throw new Error('Tidak bisa terhubung ke server. Pastikan backend berjalan.');
  }
  const body = await response.json().catch(() => null);

  if (!response.ok) {
    // 401 di luar proses login = token hilang, kedaluwarsa, atau sudah logout
    if (response.status === 401 && !noRedirect) {
      clearSession();
      goToLogin('Sesi kamu telah berakhir, silakan login kembali.');
      throw new Error('Sesi berakhir');
    }
    const error = new Error(body?.message || 'Terjadi kesalahan pada server');
    error.status = response.status;
    error.body = body;
    throw error;
  }
  return body;
}

// Dipakai semua form: loading, tombol nonaktif, error 422 per field, 403
async function submitForm(event, action) {
  event.preventDefault();
  const form = event.target;
  const button = form.querySelector('button[type="submit"]');
  const label = button.textContent;

  form.querySelectorAll('[id^="error-"]').forEach((el) => (el.textContent = ''));
  notify('');
  button.disabled = true;
  button.textContent = 'Memproses...';

  try {
    await action(form);
  } catch (error) {
    if (error.status === 422) {
      Object.entries(error.body.errors).forEach(([field, messages]) => {
        const el = form.querySelector(`#error-${field}`);
        if (el) el.textContent = messages[0];
      });
    } else if (error.status === 403) {
      notify('Kamu tidak punya akses untuk aksi ini.', true);
    } else {
      notify(error.message, true);
    }
  } finally {
    button.disabled = false;
    button.textContent = label;
  }
}

// Menu mengikuti role: Creator Studio hanya tampil untuk creator
function renderNav() {
  const links = [['index.html', 'Katalog']];
  if (getRole() === 'creator') links.push(['creator.html', 'Creator Studio']);
  if (isLoggedIn()) links.push(['koleksi.html', 'Koleksi Saya']);
  if (!isLoggedIn()) links.push(['login.html', 'Masuk'], ['register.html', 'Daftar']);

  const items = links.map(([href, text]) => {
    const a = document.createElement('a');
    a.href = href;
    a.textContent = text;
    return a;
  });

  if (isLoggedIn()) {
    const who = document.createElement('span');
    who.textContent = `${localStorage.getItem('userName')} (${getRole()})`;
    const out = document.createElement('button');
    out.type = 'button';
    out.className = 'plain';
    out.textContent = 'Keluar';
    out.addEventListener('click', logout);
    items.push(who, out);
  }
  $('#nav').replaceChildren(...items);
}

async function logout() {
  try {
    await apiFetch('/auth/logout', { method: 'POST', noRedirect: true });
  } catch {
    // token tetap dihapus di sisi client walau request logout gagal
  } finally {
    clearSession();
    goToLogin('Kamu sudah keluar.', false);
  }
}

// Kartu konten; textContent dipakai agar aman dari XSS
function mediaCard(m, buttons = []) {
  const card = document.createElement('article');
  card.className = 'card';

  const cover = document.createElement(m.thumbnail_url ? 'img' : 'div');
  cover.className = 'cover';
  if (m.thumbnail_url) {
    cover.src = m.thumbnail_url;
    cover.alt = `Cover ${m.title}`;
  } else {
    cover.textContent = 'Tanpa cover';
  }

  const info = document.createElement('div');
  const title = document.createElement('h3');
  const meta = document.createElement('p');
  const detail = document.createElement('p');
  title.textContent = m.title;
  meta.textContent = `${m.type === 'anime' ? 'Anime' : 'Film'}, ${m.year}, rating ${m.rating}${m.is_available ? '' : ' (tidak tersedia)'}`;
  detail.textContent = m.type === 'anime'
    ? `${m.episodes ?? '-'} episode, studio ${m.studio ?? '-'}`
    : `${m.duration ?? '-'} menit, sutradara ${m.director ?? '-'}`;

  info.append(title, meta, detail, ...buttons);
  card.append(cover, info);
  return card;
}

// Tombol Sebelumnya/Berikutnya
function updatePager(meta) {
  $('#prev').hidden = meta.current_page <= 1;
  $('#next').hidden = meta.current_page >= meta.last_page;
}

renderNav();
