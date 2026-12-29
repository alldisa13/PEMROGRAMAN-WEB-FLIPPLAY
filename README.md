# PEMROGRAMAN-WEB-FLIPPLAY
## FlipPlay API dan Frontend

REST API katalog anime dan film (Laravel, MySQL, JWT) beserta frontend JavaScript murni.
Fitur: register dan login, role `user` dan `creator`, Creator Studio (tambah, ubah, hapus konten, upload cover), katalog publik.

## Teknologi
Laravel, MySQL, JWT (`php-open-source-saver/jwt-auth`), HTML, CSS, JavaScript murni (fetch).

## Struktur folder
- `app/`, `routes/`, `database/` : backend Laravel
- `frontend/` : halaman `index`, `login`, `register`, `creator` (+ `css/`, `js/`)
- `API.md` : dokumentasi endpoint
- `FlipPlay.postman_collection.json` : koleksi Postman
- `.env.example` : contoh konfigurasi

## Menjalankan backend
```bash
composer install
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
cp .env.example .env          # Windows: copy .env.example .env, lalu isi DB_DATABASE (database sudah dibuat di MySQL)
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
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

Akun baru lewat halaman Daftar selalu ber-role `user`.
