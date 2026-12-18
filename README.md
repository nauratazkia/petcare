# PetCare - Manajemen Hewan Peliharaan (Laravel)

Aplikasi UAS Pemrograman Web: Register/Login/Logout, CRUD Hewan, CRUD Riwayat Kesehatan,
Pengingat jadwal, Profil, dan landing page.

## Cara pasang (VS Code)

1. Buat project Laravel baru (lewati jika sudah ada):
       composer create-project laravel/laravel petcare
       cd petcare
2. Ekstrak zip ini ke folder project, pilih "Replace" jika diminta menimpa
   (`routes/web.php` dan `database/seeders/DatabaseSeeder.php` akan tertimpa).
3. Buka file `.env`, atur / tambahkan baris berikut:
       APP_LOCALE=id
       APP_FAKER_LOCALE=id_ID
       APP_TIMEZONE=Asia/Jakarta
   Database bawaan Laravel adalah SQLite dan langsung bisa dipakai.
   Jika memakai MySQL, ubah DB_CONNECTION, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
4. Jalankan di terminal VS Code:
       php artisan migrate:fresh --seed
       php artisan storage:link
       php artisan serve
5. Buka http://127.0.0.1:8000
   Akun demo: demo@example.com / password

Tidak perlu `npm run dev` karena CSS ada di `resources/views/layouts/app.blade.php`.
File `app/Models/User.php` tidak perlu diubah.

## Daftar halaman
/ (landing), /login, /register, /dashboard, /hewan, /hewan/create, /hewan/{id},
/hewan/{id}/edit, /hewan/{id}/riwayat/create, /riwayat/{id}/edit, /pengingat, /profil

## Untuk pengumpulan UAS
- Repo GitHub Public, `.env` tidak ikut ter-push (sudah ada di .gitignore bawaan Laravel).
- Migration ada di `database/migrations`.
- Video demo maks. 5 menit: Register, Login, CRUD, Logout.
