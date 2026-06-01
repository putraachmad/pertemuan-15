# Praktikum Laravel Web Berita

Proyek ini sudah dilengkapi dengan modul CRUD untuk:
- Pengguna (Users)
- Profil Pengguna (Profiles)
- Kategori Berita (Categories)
- Artikel Berita (Articles)

Dashboard admin memakai template SB Admin 2 yang telah tersedia di folder `public/sbadmin2`.

## Fitur yang sudah dibuat

- Halaman dashboard admin
- CRUD kategori
- CRUD artikel berita
- CRUD pengguna admin dengan profil pengguna
- Relasi users ↔ profiles (One-to-One) dan kategori ↔ artikel (One-to-Many)

## Struktur route utama

- `/admin/dashboard`
- `/admin/users`
- `/admin/categories`
- `/admin/articles`

## Langkah persiapan dengan Laragon

1. Copy file konfigurasi lingkungan:
   - `copy .env.example .env`
2. Buka file `.env` dan atur koneksi database Laragon:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=nama_database_anda`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`
3. Generate application key:
   - `c:\laragon\bin\php\php-8.4.20-Win32-vs17-x64\php.exe artisan key:generate`
4. Instal dependency Composer jika belum:
   - `c:\laragon\bin\php\php-8.4.20-Win32-vs17-x64\php.exe c:\laragon\bin\composer\composer.phar install`
5. Jalankan migrasi database:
   - `c:\laragon\bin\php\php-8.4.20-Win32-vs17-x64\php.exe artisan migrate`
6. Akses aplikasi di browser:
   - `http://localhost/web-berita-main/public`
   - atau `http://web-berita-main.test` jika Laragon sudah mengkonfigurasi virtual host.

## Catatan

Jika belum memiliki akun admin, gunakan halaman register pada aplikasi untuk membuat pengguna pertama, lalu masuk ke `/admin/dashboard`.
