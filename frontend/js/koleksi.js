if (!isLoggedIn()) {
  goToLogin('Silakan login terlebih dahulu.');
} else {
  loadCollection();
}

async function loadCollection() {
  const status = $('#status');
  status.textContent = 'Memuat data...';
  try {
    const { user } = await apiFetch('/auth/me');
    const result = await apiFetch(`/users/${user.id}/collection`);
    $('#media-list').replaceChildren(...result.data.map((m) => mediaCard(m, [removeButton(user.id, m)])));
    status.textContent = result.data.length ? '' : 'Koleksi masih kosong.';
  } catch (error) {
    status.textContent = `Gagal memuat koleksi: ${error.message}`;
    status.className = 'error';
  }
}

function removeButton(userId, media) {
  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = 'Hapus';
  button.className = 'danger';
  button.addEventListener('click', async () => {
    button.disabled = true;
    try {
      await apiFetch(`/users/${userId}/collection/${media.id}`, { method: 'DELETE' });
      notify('Dihapus dari koleksi.');
      await loadCollection();
    } catch (error) {
      button.disabled = false;
      notify(error.message, true);
    }
  });
  return button;
}
