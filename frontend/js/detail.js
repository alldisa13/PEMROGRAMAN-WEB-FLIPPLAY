async function loadDetail() {
  const id = new URLSearchParams(location.search).get('id');
  try {
    const { data } = await apiFetch(`/media/${id}`);
    $('#media-list').replaceChildren(mediaCard(data));
    if (isLoggedIn()) await apiFetch(`/history/${data.id}`, { method: 'POST' });
  } catch (error) {
    notify(error.message, true);
  }
}

loadDetail();
