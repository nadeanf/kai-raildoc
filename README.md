# KAI RailDoc — Sistem Manajemen Dokumen

Satu proyek **Laravel + Vue (Inertia)** yang menggabungkan frontend dan backend.

## Stack

- Frontend: Vue 3 + Inertia + Tailwind
- Backend: Laravel 13 + Eloquent
- Database: MySQL `smd`

## Menjalankan

Pastikan MySQL Laragon aktif, database `smd` sudah ada.

```bash
composer install
npm install
php artisan migrate --seed
php artisan serve
npm run dev
```

Buka: http://127.0.0.1:8000

## Halaman

| URL | Fitur |
| --- | --- |
| `/` | Beranda + statistik |
| `/dokumen` | CRUD dokumen, filter, soft delete, ekspor PDF |
| `/distribusi` | CRUD distribusi, filter, ekspor PDF |

## Akun seed

- Email: `adminkai@gmail.com`
- Password: `password`

## phpMyAdmin

- Database: `smd`
- User: `root`
- Password: kosong
