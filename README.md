# Courier API

REST API sederhana untuk master data kurir, dibangun dengan Laravel 13 dan PHP 8.3+.

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env` (SQLite dapat digunakan untuk pengembangan), lalu jalankan:

```bash
php artisan migrate
php artisan serve
php artisan test
```

## Endpoint

Semua endpoint memakai JSON di `/api/couriers`.

| Method | URL | Fungsi |
|---|---|---|
| GET | `/api/couriers` | Daftar kurir dengan pagination |
| POST | `/api/couriers` | Buat kurir |
| GET | `/api/couriers/{id}` | Detail kurir |
| PUT/PATCH | `/api/couriers/{id}` | Ubah kurir |
| DELETE | `/api/couriers/{id}` | Hapus kurir (204) |

Kolom: `name` (wajib, maksimal 150 karakter), `phone` (maksimal 32 karakter), `email` (maksimal 254 karakter dan unik), `level` (wajib, 1–5), dan `is_active`. ID memakai `BIGINT` agar kapasitasnya memadai; level memakai `TINYINT UNSIGNED` karena nilainya hanya 1–5; status memakai `BOOLEAN`; waktu memakai timestamp Laravel. Index disediakan untuk nama (sort default) dan pasangan level-nama (filter level sekaligus sort nama). Email memiliki unique index untuk integritas data. Laravel juga mengelola `created_at` / `updated_at`.

Query index:

- Default urut nama ascending; `?sort=registered_at` mengurutkan berdasarkan waktu pendaftaran terbaru.
- `?search=budi+agung` mencari nama yang memuat semua kata (contoh cocok untuk “Budiono Hadi Agung”).
- `?level=2,3` membatasi level.
- `?per_page=15` mengatur ukuran halaman (maksimal 100).

Contoh pembuatan:

```json
{"name":"Budi Agung","phone":"08123456789","email":"budi@example.com","level":3,"is_active":true}
```

Validasi gagal mengembalikan HTTP 422 dengan rincian error. Resource yang tidak ditemukan mengembalikan HTTP 404.
