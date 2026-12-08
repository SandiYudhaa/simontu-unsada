# SIMONTU UNSADA — Sistem Monitoring Kinerja & Manajemen Tugas Karyawan
UPT Infrastruktur dan Jaringan Komputer (UPT IJK) Universitas Darma Persada

## Cara Instalasi ke Proyek Laravel (XAMPP + MySQL + VS Code)
1. Buat proyek Laravel baru:
   composer create-project laravel/laravel simontu-unsada
   cd simontu-unsada

2. Salin seluruh folder (`app/`, `database/`, `public/`, `resources/`, `routes/`) dari hasil ekstrak ZIP ini ke dalam folder `simontu-unsada` (pilih Replace/Timpa file yang sama).

3. Atur koneksi database MySQL pada file `.env`:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_simontu_unsada
   DB_USERNAME=root
   DB_PASSWORD=

4. Buat database `db_simontu_unsada` di phpMyAdmin, lalu jalankan migrasi & seeder:
   php artisan migrate:fresh --seed

5. Jalankan server Laravel:
   php artisan serve

6. Buka http://127.0.0.1:8000/login
   Akun hasil seeder (password semua akun: 123456):
   - Admin  : admin
   - Kepala : bagus (Bagus Tri Mahardika)
   - Staff  : elmina, edhy, nurrahman, fiqri

Catatan: Anda juga dapat membuka file `preview_simontu_unsada.html` langsung di browser untuk melihat pratinjau interaktif tanpa server.
