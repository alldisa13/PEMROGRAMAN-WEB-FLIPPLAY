async function loadMedia(page = 1) {
  const status = $('#status');
  status.textContent = 'Memuat data...';
  status.className = '';

  try {
    const result = await apiFetch(`/media?page=${page}`);
    $('#media-list').replaceChildren(...result.data.map((m) => mediaCard(m)));
    status.textContent = result.data.length ? '' : 'Belum ada konten.';
    updatePager(result.meta);
    currentPage = result.meta.current_page;
  } catch (error) {
    status.textContent = `Gagal memuat data: ${error.message}`;
    status.className = 'error';
  }
}

let currentPage = 1;
$('#prev').addEventListener('click', () => loadMedia(currentPage - 1));
$('#next').addEventListener('click', () => loadMedia(currentPage + 1));
showFlash();
loadMedia();
