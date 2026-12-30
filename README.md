# FlipPlay API — Backend

**FlipPlay API** adalah *backend* (REST API) dari aplikasi FlipPlay, sebuah aplikasi katalog media berisi *series* dan *movie* yang dibuat sebagai tugas kuliah. Backend ini bertanggung jawab penuh atas penyediaan data, autentikasi pengguna, pengelolaan katalog media, serta koleksi/progress menonton milik setiap pengguna.

> **Penting:** Repository ini **hanya berisi backend**. Antarmuka pengguna (frontend) berada di repository terpisah: **[flipplay-fe](https://github.com/RadyaI/flipplay-fe)**. Untuk menjalankan aplikasi FlipPlay secara utuh, jalankan kedua repository ini secara bersamaan.

## Repository Terkait

| Bagian | Repository | Keterangan |
| --- | --- | --- |
| Backend (repository ini) | [RadyaI/flipplay-api](https://github.com/RadyaI/flipplay-api) | REST API berbasis Laravel |
| Frontend | [RadyaI/flipplay-fe](https://github.com/RadyaI/flipplay-fe) | Tampilan aplikasi FlipPlay |

```text
Frontend (flipplay-fe)
        │  HTTP JSON + token JWT (Bearer)
        ▼
Backend / API ini (Laravel)
        │
        ▼
Database MySQL + penyimpanan thumbnail (storage)
```

## Fitur

- **Autentikasi JWT** — register, login, melihat profil sendiri (`me`), dan logout.
- **Katalog media** — daftar media dengan pencarian berdasarkan judul dan *pagination* (10 item per halaman), serta detail media. Endpoint ini bersifat publik.
- **Koleksi pengguna** — setiap pengguna dapat menambahkan media ke koleksinya, menghapusnya, dan memperbarui progress menonton (`watched_episodes`, hanya untuk *series*).
- **Pengelolaan media oleh creator** — pengguna dengan role `creator` dapat membuat, mengubah, dan menghapus media, termasuk mengunggah *thumbnail* (format JPG/JPEG/PNG/WebP, maksimal 10 MB).
- **Pengelolaan pengguna oleh creator** — pengguna dengan role `creator` dapat melihat, membuat, mengubah, dan menghapus data pengguna.
- **Pembatasan akses berdasarkan role** — register selalu menghasilkan role `user` (tidak mungkin mendaftar sebagai creator); role `creator` hanya dapat diberikan melalui *seeder*/basis data.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
| --- | --- |
| PHP ^8.2 | Bahasa pemrograman |
| Laravel 12 | Framework backend |
| `php-open-source-saver/jwt-auth` | Autentikasi berbasis JSON Web Token (JWT) |
| MySQL | Basis data (`flipplay_api`) |
| Laravel Storage (disk `public`) | Penyimpanan file thumbnail media |

## Prasyarat

Sebelum menjalankan project ini, pastikan perangkat lunak berikut sudah terpasang:

- PHP minimal versi 8.2 beserta ekstensi yang dibutuhkan Laravel
- Composer
- MySQL (atau MariaDB)
- Git

## Cara Menjalankan

### 1. Clone repository

```bash
git clone https://github.com/RadyaI/flipplay-api.git
cd flipplay-api
```

### 2. Install dependensi

```bash
composer install
```

### 3. Atur file `.env`

```bash
cp .env.example .env
```

Pada Windows (PowerShell) perintah di atas dapat diganti dengan:

```powershell
Copy-Item .env.example .env
```

Lalu sesuaikan konfigurasi basis data pada file `.env` (nilai bawaan `.env.example` masih SQLite, sedangkan project ini menggunakan MySQL):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay_api
DB_USERNAME=root
DB_PASSWORD=
```

Buat dulu database-nya di MySQL:

```sql
CREATE DATABASE flipplay_api;
```

### 4. Generate kunci aplikasi dan JWT

```bash
php artisan key:generate
php artisan jwt:secret
```

Perintah kedua menambahkan `JWT_SECRET` ke file `.env`, yang wajib ada agar login JWT berfungsi.

### 5. Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
php artisan db:seed --class=CreatorSeeder
```

Perintah pertama membuat tabel sekaligus mengisi data awal (2 pengguna biasa dan 5 media: 3 *series* dan 2 *movie*). Perintah kedua membuat akun `creator` — seeder ini terpisah dan **tidak** dijalankan otomatis oleh `DatabaseSeeder`.

### 6. Jalankan server

```bash
php artisan storage:link
php artisan serve
```

Backend berjalan di `http://127.0.0.1:8000`, dengan semua endpoint API berada di bawah awalan `/api` (contoh: `http://127.0.0.1:8000/api/media`). Perintah `storage:link` diperlukan agar thumbnail yang diunggah dapat diakses melalui URL.

### 7. Jalankan frontend

Clone dan jalankan repository [flipplay-fe](https://github.com/RadyaI/flipplay-fe), lalu arahkan konfigurasi URL API di frontend ke alamat backend di atas.

## Akun Demo (Hasil Seeder)

Akun berikut hanya untuk keperluan pengembangan/pengujian lokal:

| Email | Password | Role |
| --- | --- | --- |
| `radya@gmail.com` | `111111` | user |
| `Fulan@flipplay.test` | `password` | user |
| `admin@gmail.com` | `111111` | creator |

> Catatan: pengguna baru yang mendaftar lewat endpoint register selalu mendapat role `user`, dengan password minimal 8 karakter. Untuk membuat creator baru harus dilakukan langsung melalui basis data/*seeder*, bukan melalui register.

## Autentikasi

Endpoint yang terproteksi memerlukan token JWT pada header setiap request:

```http
Authorization: Bearer <token>
```

Token diperoleh dari response endpoint login. Akses ditolak dengan status `401` bila token tidak ada/tidak valid, dan `403` bila role pengguna tidak memiliki izin.

## Daftar Endpoint

### Publik (tanpa login)

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/api/auth/register` | Mendaftarkan pengguna baru (body: `name`, `email`, `password` minimal 8 karakter) |
| POST | `/api/auth/login` | Login dengan `email` dan `password`, menghasilkan token JWT |
| GET | `/api/media` | Daftar media; mendukung query `?search=<judul>` dan `?page=<halaman>` |
| GET | `/api/media/{id}` | Detail satu media |

### Terproteksi (login sebagai user atau creator)

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| GET | `/api/auth/me` | Melihat profil pengguna yang sedang login |
| POST | `/api/auth/logout` | Logout / membatalkan token |
| GET | `/api/users/{id}/collection` | Melihat koleksi media milik pengguna |
| POST | `/api/users/{id}/collection` | Menambahkan media ke koleksi (body: `media_id`) |
| DELETE | `/api/users/{id}/collection/{media_id}` | Menghapus media dari koleksi |
| PATCH | `/api/users/{id}/collection/{media_id}` | Memperbarui progress menonton (body: `watched_episodes`, khusus *series*) |

Koleksi hanya boleh diakses oleh pemiliknya sendiri, kecuali oleh pengguna creator.

### Khusus creator

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/api/media` | Menambah media baru (mendukung upload thumbnail `multipart/form-data`) |
| PATCH | `/api/media/{id}` | Mengubah data media |
| DELETE | `/api/media/{id}` | Menghapus media (sekalian file thumbnail-nya) |
| GET | `/api/users` | Daftar semua pengguna (10 item per halaman) |
| GET | `/api/users/{id}` | Detail satu pengguna beserta koleksinya |
| POST | `/api/users` | Membuat pengguna baru |
| PATCH | `/api/users/{id}` | Mengubah data pengguna |
| DELETE | `/api/users/{id}` | Menghapus pengguna |

Aturan pengisian data media: `title` wajib dan unik, `type` hanya boleh `series` atau `movie`, `total_episodes` wajib diisi bila `series`, dan `duration_minutes` wajib diisi bila `movie`.

### Contoh Penggunaan

Login:

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email": "radya@gmail.com", "password": "111111"}'
```

Response-nya berisi `message`, data `user`, dan `token` yang kemudian dipakai pada header `Authorization` untuk memanggil endpoint terproteksi.

Menambah media ke koleksi:

```bash
curl -X POST http://127.0.0.1:8000/api/users/1/collection \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{"media_id": 1}'
```

## Struktur Database

- **`users`** — `id`, `name`, `email`, `password`, `role` (default `user`; nilai lain: `creator`).
- **`media`** — `id`, `title` (unik), `type` (`series`/`movie`), `genre`, `release_year`, `total_episodes` (hanya *series*, boleh kosong), `duration_minutes` (hanya *movie*, boleh kosong), `thumbnail_path`.
- **`media_user`** — tabel penghubung many-to-many antara pengguna dan media, dengan kolom `watched_episodes` sebagai progress menonton. Satu media hanya boleh satu kali masuk ke koleksi pengguna yang sama.

## Struktur Folder Penting

```text
app/Http/Controllers/   AuthController, MediaController, UserController
app/Http/Requests/      Validasi request (register, login, media, user)
app/Http/Resources/     Format response JSON (MediaResource, UserResource)
app/Http/Middleware/    CheckRole — pembatas akses berdasarkan role
app/Models/             Model User dan Media
database/migrations/    Skema tabel users, media, dan media_user
database/seeders/       Data awal pengguna/media dan akun creator
routes/api.php          Seluruh definisi endpoint API
config/cors.php         Pengaturan CORS untuk frontend
```

## Pengujian

```bash
php artisan test
```

> Catatan: untuk saat ini test yang tersedia masih test bawaan Laravel (`tests/Feature/ExampleTest.php` dan `tests/Unit/ExampleTest.php`).

## Catatan Keamanan dan Batasan

- Akun demo pada bagian di atas hanya berlaku untuk pengembangan lokal dan harus diganti sebelum dipakai sungguhan.
- Konfigurasi CORS saat ini mengizinkan semua origin (`config/cors.php`) agar frontend dapat berjalan dari port mana pun; untuk produksi sebaiknya dibatasi ke origin frontend saja.
- Halaman ini adalah dokumentasi tugas kuliah, bukan dokumentasi produksi.

## Lisensi

Framework Laravel berlisensi MIT.
