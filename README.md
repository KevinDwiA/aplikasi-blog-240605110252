# Aplikasi Blog - UAS Pemrograman Web

## Identitas

Nama: Muhamad Kevin Dwi Arisandi

NIM: 240605110252

## Deskripsi Aplikasi

Aplikasi Blog adalah sistem manajemen konten berbasis Laravel untuk mengelola penulis, kategori artikel, dan artikel. Aplikasi ini memiliki halaman CMS yang hanya dapat diakses setelah login, serta halaman pengunjung yang dapat diakses oleh siapa saja tanpa login.

Fitur utama:

- Login dan logout penulis menggunakan tabel `penulis` dan field `user_name`.
- Dashboard CMS.
- CRUD penulis dengan upload foto profil ke `public/uploads_penulis`.
- CRUD kategori artikel.
- CRUD artikel dengan upload gambar ke `public/uploads_artikel`.
- Halaman utama pengunjung yang menampilkan 5 artikel terbaru.
- Filter artikel berdasarkan kategori.
- Halaman detail artikel.
- Widget artikel terkait berdasarkan kategori yang sama.

## Teknologi

- Laravel
- PHP
- MySQL
- Bootstrap 5
- Blade Template

## Database

Nama database yang digunakan:

```text
db_blog
```

Tabel yang digunakan:

- `penulis`
- `kategori_artikel`
- `artikel`

## Cara Menjalankan Aplikasi

1. Buat database MySQL bernama `db_blog`.

2. Install dependency Laravel:

```bash
composer install
```

3. Salin file `.env.example` menjadi `.env` jika file `.env` belum ada:

```bash
copy .env.example .env
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

6. Jalankan server:

```bash
php artisan serve
```

7. Buka halaman pengunjung:

```text
http://localhost:8000
```

8. Buka halaman login CMS:

```text
http://localhost:8000/login
```

Akun demo:

```text
Username: admin
Password: password
```

## Tautan Video Demonstrasi

https://youtu.be/Gm592EaOBqk?si=U4yhsGiHy75OYdMu
