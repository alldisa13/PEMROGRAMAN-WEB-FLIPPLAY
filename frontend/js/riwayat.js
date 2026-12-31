async function loadHistory() {
  try {
    const { data } = await apiFetch('/history');
    $('#media-list').replaceChildren(...data.map(historyCard));
    $('#status').textContent = data.length ? '' : 'Riwayat masih kosong.';
  } catch (error) {
    notify(error.message, true);
  }
}

function historyCard({ media, visited_at }) {
  const time = document.createElement('p');
  time.textContent = `Terakhir dikunjungi: ${new Date(visited_at).toLocaleString('id-ID')}`;

  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'danger';
  button.textContent = 'Hapus';
  button.addEventListener('click', async () => {
    try {
      await apiFetch(`/history/${media.id}`, { method: 'DELETE' });
      await loadHistory();
    } catch (error) {
      notify(error.message, true);
    }
  });

  return mediaCard(media, [time, button]);
}

if (isLoggedIn()) loadHistory();
else goToLogin('Silakan login terlebih dahulu.');
