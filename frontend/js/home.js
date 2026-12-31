async function loadMedia(page = 1) {
  const status = $('#status');
  status.textContent = 'Memuat data...';
  status.className = '';

  try {
    const result = await apiFetch(`/media?page=${page}`);
    items = result.data;
    showMedia();
    updatePager(result.meta);
    currentPage = result.meta.current_page;
  } catch (error) {
    status.textContent = `Gagal memuat data: ${error.message}`;
    status.className = 'error';
  }
}

let currentPage = 1;
let items = [];

// Cari dan filter data yang sudah diambil (tanpa request baru)
function showMedia() {
  const keyword = $('#search').value.trim().toLowerCase();
  const type = $('#type-filter').value;
  const found = items.filter((m) => m.title.toLowerCase().includes(keyword) && (!type || m.type === type));
  $('#media-list').replaceChildren(...found.map((m) => mediaCard(m, collectionButtons(m))));
  $('#status').textContent = found.length ? '' : 'Konten tidak ditemukan.';
}

// Tombol hanya untuk pengguna login dan konten yang tersedia
function collectionButtons(media) {
  if (!isLoggedIn() || !media.is_available) return [];
  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = '+ Koleksi';
  button.addEventListener('click', () => addToCollection(media, button));
  return [button];
}

async function addToCollection(media, button) {
  button.disabled = true;
  try {
    const { user } = await apiFetch('/auth/me'); // ambil id user yang login
    await apiFetch(`/users/${user.id}/collection`, {
      method: 'POST',
      body: JSON.stringify({ media_id: media.id }),
    });
    notify(`"${media.title}" ditambahkan ke koleksi.`);
  } catch (error) {
    notify(error.message, true); // mis. 409: sudah ada di koleksi
  } finally {
    button.disabled = false;
  }
}

$('#search').addEventListener('input', showMedia);
$('#type-filter').addEventListener('change', showMedia);
$('#prev').addEventListener('click', () => loadMedia(currentPage - 1));
$('#next').addEventListener('click', () => loadMedia(currentPage + 1));
showFlash();
loadMedia();
