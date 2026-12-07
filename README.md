# RuangKu

Website peminjaman ruangan kampus berbasis **Laravel 12** dan **MySQL**. Peminjam (mahasiswa, organisasi kemahasiswaan, dosen, asisten lab) dapat mengecek ruangan yang tersedia, mengajukan peminjaman, dan memantau statusnya. Admin mengelola data ruangan, gedung, dan fasilitas, lalu menyetujui atau menolak pengajuan. Sistem otomatis menolak jadwal yang bentrok.

Project akhir mata kuliah Web Programming, **Kelompok 4**: Lionel, Adrian, Keinan, dan Enrico.

## Kebutuhan

- PHP 8.2 atau lebih baru (XAMPP 8.2 sudah cukup)
- Composer
- MySQL atau MariaDB (bawaan XAMPP)
- Tidak perlu Node.js, karena Bootstrap, ikon, dan font sudah ada di folder `public/vendor`

## Cara menjalankan

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`, buat database baru bernama `ruangku`.
3. Buka CMD di dalam folder proyek ini, lalu jalankan perintah berikut satu per satu:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

4. Buka `http://127.0.0.1:8000` di browser.

`composer install` hanya perlu dijalankan sekali setelah clone, untuk mengunduh folder `vendor`. Di Mac atau Linux, ganti `copy` dengan `cp`. Kalau MySQL kamu memakai password, isi `DB_PASSWORD` di file `.env`.

## Akun demo

Semua akun memakai kata sandi `password`.

| Email | Peran |
| --- | --- |
| admin@ruangku.test | Admin |
| nadia@ruangku.test | Peminjam (mahasiswa) |
| raka@ruangku.test | Peminjam (organisasi kemahasiswaan) |
| wulan@ruangku.test | Peminjam (dosen) |
| bima@ruangku.test | Peminjam (asisten lab) |
| dimas@ruangku.test | Peminjam dengan profil belum lengkap |

## Fitur

1. Cek ketersediaan di halaman depan: pilih tanggal, jam, gedung, tipe, dan jumlah peserta, lalu lihat ruangan mana yang tersedia atau terpakai
2. Autentikasi dengan Laravel UI (daftar, masuk, keluar) dan pembatasan akses berdasarkan peran
3. Daftar ruangan dengan pencarian dan filter fasilitas
4. Detail ruangan dengan jadwal terpakai tujuh hari ke depan
5. Formulir pengajuan dengan validasi dan pengecekan jadwal bentrok otomatis
6. Peminjaman saya: jadwal mendatang, riwayat, status, dan pembatalan
7. Persetujuan admin, termasuk penolakan otomatis untuk pengajuan lain yang bentrok
8. CRUD ruangan (dengan unggah foto dan arsip soft delete), gedung, dan fasilitas
9. Profil peminjam (relasi one-to-one)
10. Dashboard statistik memakai Collection
11. Dua bahasa (Indonesia dan Inggris)
12. Notifikasi flash session

## Peta materi perkuliahan

| Sesi | Materi | Dipakai di |
| --- | --- | --- |
| 1 | Laravel dan MVC | Struktur `app/Models`, `app/Http/Controllers`, `resources/views` |
| 2 | Route dan View | `routes/web.php`: route parameter `{ruangan:kode}`, route group prefix `admin`, named route |
| 3 | Laravel UI dan Bootstrap | Bootstrap 5 di `public/vendor/bootstrap`, grid, navbar, modal, collapse |
| 4 | Blade | `layouts/app.blade.php` dengan `@yield`, `@extends`, `@section`, `@include`, `@foreach`, `@forelse`, `@if`, `@switch`, komponen Blade |
| 5 | Controller | `HomeController`, `RuanganController`, `BookingController`, controller admin di folder `Admin` |
| 6 | Migration dan Eloquent 1 | `database/migrations`, alter table `add_role_to_users_table`, soft delete di `Ruangan` |
| 7 | Eloquent 2 | One-to-one `User` dan `Profile`, one-to-many `Gedung` dan `Ruangan`, many-to-many `Ruangan` dan `Fasilitas`, seeder dan Faker di `database/seeders` |
| 8 | Form, validasi, CRUD | Form dengan `@csrf`, `$request->validate()`, pesan `$errors`, CRUD admin |
| 9 | Collection | `HomeController`, `Admin/DashboardController`, dan `BookingController@index`: `groupBy`, `countBy`, `sum`, `avg`, `max`, `sortByDesc`, `partition` |
| 10 | Localization | `lang/id`, `lang/en`, `lang/en.json`, `LocaleController`, middleware `SetLocale` |
| 11 | Session dan Middleware | Flash session, `EnsureUserIsAdmin`, `EnsureProfileIsComplete`, `SetLocale` |
| 12 | Authentication | Laravel UI: `Auth::routes()`, `LoginController`, `RegisterController` |

## Catatan Laravel 12

Di Laravel 11 ke atas, file `app/Http/Kernel.php` sudah tidak ada. Middleware didaftarkan di `bootstrap/app.php` (bagian `withMiddleware`). Fungsinya sama dengan `$routeMiddleware` dan `$middlewareGroups` di slide Sesi 11.
