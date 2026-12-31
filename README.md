# PEMROGRAMAN-WEB-FLIPPLAY
## FlipPlay API dan Frontend

REST API katalog anime dan film (Laravel, MySQL, JWT) beserta frontend JavaScript murni.
Fitur: register dan login, role `user` dan `creator`, Creator Studio (tambah, ubah, hapus konten, upload cover), katalog publik, pencarian dan filter, koleksi pribadi.

## Fitur dan cara penggunaan
| Fitur | Cara pakai |
|---|---|
| Daftar akun | Buka menu **Daftar**, isi form, lalu kirim. Akun baru ber-role `user`. |
| Login dan logout | Buka menu **Masuk** untuk login. Klik **Keluar** untuk logout. |
| Katalog publik | Buka `index.html` (tanpa login). Pindah halaman dengan tombol Sebelumnya/Berikutnya. |
| Tambah konten (creator) | Buka **Creator Studio**, pilih jenis anime/film, isi form dan cover, lalu simpan. |
| Ubah konten (creator) | Klik **Ubah** pada kartu, edit data, lalu simpan. Cover lama tetap dipakai jika tidak memilih file baru. |
| Hapus konten (creator) | Klik **Hapus**, lalu konfirmasi. |
| Koleksi pribadi | Login, klik **+ Koleksi** pada kartu, lalu buka **Koleksi Saya** untuk melihat atau menghapus. |
| Cari dan filter | Ketik judul di kotak pencarian atau pilih Anime/Film (berlaku untuk halaman yang sedang tampil). |

## Pengujian API
Impor `FlipPlay.postman_collection.json` ke Postman, jalankan backend, lalu jalankan request login sebelum request yang butuh token. Detail endpoint ada di `API.md`.

## Teknologi
Laravel, MySQL, JWT (`php-open-source-saver/jwt-auth`), HTML, CSS, JavaScript murni (fetch).

## Struktur folder
- `app/`, `routes/`, `database/` : backend Laravel
- `frontend/` : halaman `index`, `login`, `register`, `creator`, `koleksi` (+ `css/`, `js/`)
- `API.md` : dokumentasi endpoint
- `FlipPlay.postman_collection.json` : koleksi Postman
- `.env.example` : contoh konfigurasi

## Menjalankan backend
```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env, lalu isi DB_DATABASE (database sudah dibuat di MySQL)
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan db:seed --class=FilmSeeder   # tambahan katalog film
php artisan storage:link
php artisan serve
```
Backend berjalan di `http://127.0.0.1:8000`.

## Menjalankan frontend
Di terminal baru:
```bash
cd frontend
php -S 127.0.0.1:5500
```
Buka `http://127.0.0.1:5500`. Alamat backend diatur di satu tempat: `API_BASE_URL` pada `frontend/js/common.js`.

## Akun demo
| Role | Email | Password |
|---|---|---|
| creator | creator@flipplay.test | creator123 |
| user | andi@flipplay.test | password123 |
| user | budi@flipplay.test | password123 |

Akun baru lewat halaman Daftar yang selalu ber-role `user`.
