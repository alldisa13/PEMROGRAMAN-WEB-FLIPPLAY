# Dokumentasi Endpoint FlipPlay API

Base URL: `http://127.0.0.1:8000/api`. Semua request memakai header `Accept: application/json`.
Auth "Bearer" = header `Authorization: Bearer <token>` dari `POST /auth/login`.

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | /auth/register | Tidak | - | Daftar akun baru (role otomatis `user`) |
| POST | /auth/login | Tidak | - | Login, mengembalikan token JWT |
| GET | /media | Tidak | - | Daftar konten (pagination, filter `title`, `available`) |
| GET | /media/{id} | Tidak | - | Detail satu konten |
| GET | /auth/me | Bearer | user, creator | Profil pengguna yang login |
| POST | /auth/logout | Bearer | user, creator | Logout, token masuk blacklist |
| GET | /users/{id}/collection | Bearer | user (miliknya), creator | Lihat koleksi |
| POST | /users/{id}/collection | Bearer | user (miliknya), creator | Tambah media ke koleksi (`media_id`) |
| DELETE | /users/{id}/collection/{media_id} | Bearer | user (miliknya), creator | Hapus media dari koleksi |
| GET | /users | Bearer | creator | Daftar pengguna |
| GET | /users/{id} | Bearer | creator | Detail pengguna |
| GET | /creator-studio/media | Bearer | creator | Daftar konten Creator Studio |
| POST | /creator-studio/media | Bearer | creator | Tambah konten (form-data, opsional `thumbnail`) |
| GET | /creator-studio/media/{id} | Bearer | creator | Detail konten beserta pengguna |
| POST | /creator-studio/media/{id} | Bearer | creator | Ubah konten: kirim form-data dengan `_method=PATCH` |
| DELETE | /creator-studio/media/{id} | Bearer | creator | Hapus konten |

Kode respons: 401 = belum login atau token tidak valid, 403 = role tidak berhak, 422 = validasi gagal.
