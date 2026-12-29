// Route guard: tanpa login atau role user dialihkan ke login
if (!isLoggedIn()) {
  goToLogin('Silakan login terlebih dahulu.');
} else if (getRole() !== 'creator') {
  goToLogin('Halaman Creator Studio hanya untuk creator.');
} else {
  $('main').hidden = false;
  initCreatorStudio();
}

function initCreatorStudio() {
  const form = $('#media-form');
  let currentPage = 1;
  let editingId = null;

  // Field anime dan film bergantian sesuai jenis
  function toggleTypeFields() {
    const isAnime = form.elements.type.value === 'anime';
    $('#anime-fields').hidden = !isAnime;
    $('#film-fields').hidden = isAnime;
  }

  function resetForm() {
    form.reset();
    editingId = null;
    $('#form-title').textContent = 'Tambah konten';
    $('#cancel-edit').hidden = true;
    toggleTypeFields();
  }

  async function loadMedia(page = currentPage) {
    const status = $('#status');
    status.textContent = 'Memuat data...';
    status.className = '';
    try {
      const result = await apiFetch(`/creator-studio/media?page=${page}`);
      currentPage = result.meta.current_page;
      $('#media-list').replaceChildren(...result.data.map(createItem));
      status.textContent = result.data.length ? '' : 'Belum ada konten.';
      updatePager(result.meta);
    } catch (error) {
      status.textContent = error.status === 403
        ? 'Kamu tidak punya akses ke Creator Studio.'
        : `Gagal memuat data: ${error.message}`;
      status.className = 'error';
    }
  }

  function createItem(media) {
    const edit = document.createElement('button');
    const del = document.createElement('button');
    edit.type = del.type = 'button';
    edit.textContent = 'Ubah';
    del.textContent = 'Hapus';
    del.className = 'danger';
    edit.addEventListener('click', () => startEdit(media));
    del.addEventListener('click', () => deleteMedia(media, del));
    return mediaCard(media, [edit, del]);
  }

  function startEdit(media) {
    editingId = media.id;
    ['type', 'title', 'year', 'rating', 'episodes', 'studio', 'duration', 'director'].forEach((name) => {
      form.elements[name].value = media[name] ?? '';
    });
    form.elements.is_available.value = media.is_available ? '1' : '0';
    $('#form-title').textContent = `Ubah: ${media.title}`;
    $('#cancel-edit').hidden = false;
    toggleTypeFields();
    form.scrollIntoView({ behavior: 'smooth' });
  }

  async function deleteMedia(media, button) {
    if (!confirm(`Hapus "${media.title}"? Tindakan ini tidak bisa dibatalkan.`)) return;
    button.disabled = true;
    try {
      await apiFetch(`/creator-studio/media/${media.id}`, { method: 'DELETE' });
      notify('Konten dihapus.');
      await loadMedia();
    } catch (error) {
      button.disabled = false;
      notify(error.status === 403 ? 'Kamu tidak punya akses untuk menghapus.' : `Gagal menghapus: ${error.message}`, true);
      if (error.status === 404) await loadMedia();
    }
  }

  async function saveMedia(formEl) {
    const data = new FormData(formEl);
    if (!data.get('thumbnail').size) data.delete('thumbnail'); // tanpa file baru, cover lama dipertahankan

    // Ubah data + file: kirim POST dengan _method=PATCH (method spoofing)
    if (editingId) data.append('_method', 'PATCH');
    const endpoint = editingId ? `/creator-studio/media/${editingId}` : '/creator-studio/media';
    await apiFetch(endpoint, { method: 'POST', body: data });

    notify(editingId ? 'Konten diperbarui.' : 'Konten disimpan.');
    resetForm();
    await loadMedia(editingId ? currentPage : 1);
  }

  form.elements.type.addEventListener('change', toggleTypeFields);
  form.addEventListener('submit', (e) => submitForm(e, saveMedia));
  $('#cancel-edit').addEventListener('click', resetForm);
  $('#prev').addEventListener('click', () => loadMedia(currentPage - 1));
  $('#next').addEventListener('click', () => loadMedia(currentPage + 1));

  toggleTypeFields();
  loadMedia(1);
}
