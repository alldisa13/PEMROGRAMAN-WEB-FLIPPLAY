# FlipPlay API: Panduan Demo Modul 5

## 1. Cara menjalankan (urut)

```bash
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret            # mengisi JWT_SECRET di .env
php artisan migrate               # kolom email/password/role di users + thumbnail_path di media
php artisan db:seed --class=CreatorSeeder   # akun creator
php artisan storage:link          # agar file di storage/app/public bisa dibuka lewat URL
php artisan serve
```

Seeder lengkap (data contoh + creator): `php artisan migrate:fresh --seed`

Akun hasil seeder:

| Role    | Email                 | Password     |
|---------|-----------------------|--------------|
| creator | creator@flipplay.test | creator123   |
| user    | andi@flipplay.test    | password123  |
| user    | budi@flipplay.test    | password123  |

Menjalankan test otomatis: `php artisan test` (17 test).

## 2. Peta endpoint

| Endpoint | Akses | Middleware |
|---|---|---|
| POST /api/auth/register, /api/auth/login | Public | - |
| GET /api/media, GET /api/media/{media} | Public | - |
| GET /api/auth/me, POST /api/auth/logout | User + Creator | auth:api |
| GET/POST/DELETE /api/users/{user}/collection... | User (hanya miliknya) + Creator | auth:api |
| GET /api/users, GET /api/users/{user} | Creator | auth:api, role:creator |
| GET/POST/PUT/PATCH/DELETE /api/creator-studio/media | Creator | auth:api, role:creator |

Respons penolakan: **401** = belum login / token tidak valid / token sudah logout. **403** = sudah login tapi role tidak berhak.

## 3. Perubahan dari Modul 4 (jelaskan ini ke asisten)

1. `POST /api/users` dihapus: pembuatan akun sekarang lewat `/api/auth/register` (butuh email dan password).
2. `POST/PUT/PATCH/DELETE /api/media` dipindah ke `/api/creator-studio/media` (Creator Studio). Katalog publik `/api/media` tinggal index dan show.
3. `GET /api/media/{id}` publik tidak lagi menampilkan daftar `users`, agar data pengguna tidak terbuka. Versi Creator Studio tetap menampilkannya.
4. Koleksi: user biasa hanya boleh mengelola koleksinya sendiri (dicek di `UserController::authorizeCollection`).
5. Error `/api/*` selalu JSON (`shouldRenderJsonWhen` di `bootstrap/app.php`).

## 4. File yang ditambah / diubah

Baru: `AuthController`, `Creator/MediaController`, `Middleware/CheckRole`, `RegisterRequest`, `LoginRequest`, `CreatorSeeder`, 2 migration (`2026_12_09_...`), `tests/Feature/FlipPlayApiTest.php`.

Diubah: `routes/api.php`, `bootstrap/app.php`, `config/auth.php` (guard `api`), `User` (JWTSubject + role), `Media` (thumbnail_path + scopeFilter), `MediaController` (jadi read-only), `UserController`, `StoreMediaRequest` (aturan thumbnail), `MediaResource` (thumbnail_url), `UserResource`, `DatabaseSeeder`, `MediaSeeder`, `UserFactory`, `phpunit.xml`, `.env.example`.

## 5. Pemetaan ke ketentuan demo

| Ketentuan | Implementasi |
|---|---|
| JWT, 4 endpoint wajib | `AuthController` + guard `api` (driver jwt) |
| Token logout tidak bisa dipakai | `auth('api')->logout()` memasukkan token ke blacklist (disimpan di cache) |
| auth:api + public/protected terpisah | Route group di `routes/api.php` |
| Role user & creator, default user | Kolom `role` default `user` |
| Role tidak dari register | `role` tidak ada di `$fillable`, tidak ada di `RegisterRequest`, dan `register()` hanya membaca name/email/password |
| Creator lewat seeder | `CreatorSeeder` |
| Middleware role | `CheckRole`, alias `role` di `bootstrap/app.php` |
| Creator Studio CRUD | `/api/creator-studio/media`, grup `auth:api` lalu `role:creator` |
| File upload | field `thumbnail`: image, mimes jpg/jpeg/png/webp, maks 2 MB, disimpan di disk `public`, `thumbnail_url` ada di respons |
| Postman | `FlipPlay-Modul5.postman_collection.json` (sukses dan gagal, ada test otomatis) |

## 6. Catatan pengujian Postman

- Import collection, jalankan folder 1 dulu (token tersimpan otomatis di variabel collection).
- Setelah request **Logout**, jalankan lagi **Login user** sebelum folder 5.
- Request upload: pilih file di tab Body > form-data > `thumbnail` (tipe File).
- **Update dengan file** harus `POST` + field `_method=PUT`. Ini keterbatasan PHP/Laravel pada multipart, bukan bug.
- `thumbnail_url` memakai `APP_URL` di `.env`. Samakan dengan alamat server Anda (mis. `http://127.0.0.1:8000`) jika URL gambar tidak terbuka.

## 7. Latihan pertanyaan asisten (30% nilai)

- **Beda autentikasi dan otorisasi?** Autentikasi: siapa kamu (login, `auth:api`). Otorisasi: apa yang boleh kamu lakukan (`role:creator`).
- **Kenapa 401 vs 403?** 401: identitas tidak diketahui (tanpa token / token invalid / sudah logout). 403: identitas diketahui tapi role tidak berhak.
- **Isi JWT?** Header (algoritma), payload (klaim seperti `sub` = id user, `exp`), signature (menjamin token tidak diubah). Payload hanya di-encode, bukan dienkripsi, jadi jangan simpan data rahasia di sana.
- **Kenapa logout bisa membatalkan JWT padahal stateless?** Token dimasukkan ke blacklist (cache); `auth:api` memeriksa signature, kedaluwarsa, dan blacklist.
- **Kenapa urutan `auth:api` lalu `role`?** Middleware berjalan berurutan; user harus dikenali dulu sebelum role-nya bisa dicek.
- **Kenapa `role` tidak di `$fillable`?** Mencegah mass assignment `"role":"creator"` saat register.
- **Kenapa password tidak pakai `Hash::make()`?** Model `User` memakai cast `hashed`.
- **Kenapa perlu `storage:link`?** File ada di `storage/app/public`; symlink `public/storage` membuatnya bisa dibuka lewat URL. Database hanya menyimpan path.
- **Kenapa validasi `mimes` dan `max`?** Tanpa itu pengguna bisa mengunggah skrip berbahaya ke folder yang bisa diakses lewat URL.
- **Kenapa tidak perlu `supports_credentials` (CORS)?** JWT dikirim eksplisit lewat header Authorization, bukan cookie otomatis.
