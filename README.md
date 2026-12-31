# PEMROGRAMAN-WEB-FLIPPLAY
## FlipPlay API dan Frontend

REST API katalog anime dan film (Laravel, MySQL, JWT) beserta frontend JavaScript murni.

## Fitur baru UAP: Riwayat Kunjungan
- Kunjungan dicatat otomatis saat pengguna yang login membuka detail media.
- Pengguna melihat daftar media yang pernah dikunjungi beserta waktu terakhirnya, dari yang terbaru.
- Satu media hanya muncul satu kali. Kunjungan ulang menaikkannya ke urutan teratas.
- Pengguna dapat menghapus riwayat miliknya sendiri.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/history` | Melihat riwayat |
| POST | `/api/history/{media}` | Mencatat kunjungan |
| DELETE | `/api/history/{media}` | Menghapus riwayat |

Semua endpoint memerlukan token (Bearer).

## Fitur dan cara penggunaan
| Fitur | Cara pakai |
|---|---|
| Daftar, login, logout | Menu **Daftar**, **Masuk**, dan tombol **Keluar**. |
| Katalog | Buka halaman utama, pindah halaman dengan Sebelumnya/Berikutnya. |
| Cari dan filter | Ketik judul atau pilih Anime/Film (untuk halaman yang sedang tampil). |
| Riwayat kunjungan | Login, klik judul media, lalu buka menu **Riwayat**. Klik **Hapus** untuk menghapus. |
| Koleksi pribadi | Klik **+ Koleksi**, lalu buka **Koleksi Saya**. |
| Creator Studio | Khusus creator: tambah, ubah, hapus konten, dan upload cover. |

## Menjalankan proyek
```bash
composer install
copy .env.example .env      # lalu isi pengaturan database
php artisan key:generate
php artisan
