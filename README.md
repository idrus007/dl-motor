# DL Motor

DL Motor adalah aplikasi web untuk manajemen dan penyewaan motor. Sistem ini memisahkan akses antara **admin** (pengelola internal) dan **pengunjung publik (customer)**, tanpa sistem registrasi untuk user biasa.

## Fitur Aplikasi

### Admin (Login)

> Hanya untuk pengelola rental, via login

-   Autentikasi admin
-   CRUD data motor (tambah/edit/hapus)
-   Monitoring penyewaan motor dari customer
-   Kelola status ketersediaan motor

### Public / Customer (Tanpa Login)

> Siapa pun bisa akses tanpa akun

-   Landing page (informasi umum)
-   Lihat daftar motor tersedia
-   Formulir penyewaan motor (tanpa login)

## Tech Stack

**Frontend:** Blade + Tailwind CSS

**Backend:** Laravel 12

**Database:** Mysql

**Payment Gateway:** Midtrans

**Deployment:** Railway
