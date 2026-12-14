# Data Kegiatan Ekstrakurikuler

Aplikasi web untuk mengelola data kegiatan ekstrakurikuler sekolah berbasis Laravel.

## Identitas Project

- **Nama:** Muhammadridwan
- **NIM:** 251011701072
- **Kelas:** 03SIFE001
- **Judul:** Data Kegiatan Ekstrakurikuler

## Fitur Aplikasi

- Login dan logout admin.
- Dashboard admin.
- CRUD data kegiatan ekstrakurikuler.
- Upload dan pengelolaan foto kegiatan.
- Pencarian kegiatan.
- Halaman utama untuk menampilkan kegiatan.
- Download laporan kegiatan dalam format PDF.

## Teknologi

- Laravel
- PHP
- MySQL
- HTML
- CSS
- Bootstrap (jika digunakan)

## Cara Menjalankan Project

1. Clone repository:
   ```bash
   git clone URL_REPOSITORY
   ```

2. Masuk ke folder project:
   ```bash
   cd data-ekstrakurikuler-baru
   ```

3. Install dependency:
   ```bash
   composer install
   ```

4. Salin file konfigurasi:
   ```bash
   copy .env.example .env
   ```

5. Buat application key:
   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database di file `.env`.

7. Jalankan migration:
   ```bash
   php artisan migrate --seed
   ```

8. Buat storage link:
   ```bash
   php artisan storage:link
   ```

9. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```

## Login Admin

- **Username:** admin
- **Password:** admin123

## Lisensi

Project ini dibuat untuk memenuhi tugas Project Rekayasa Web.