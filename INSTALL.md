# TeamTrack - Tahap 1 (Autentikasi)

Kode ini mengikuti dokumen SRS/SDD: FR-AUTH-01, 02, 03, 05 (registrasi, login, logout, rate limit, pesan error generik).

## Langkah instalasi

1. Buat project Laravel baru (butuh PHP 8.2+ dan Composer):

   composer create-project laravel/laravel teamtrack
   cd teamtrack

2. Salin seluruh isi folder ini ke dalam folder `teamtrack` (timpa file yang sudah ada jika diminta):
   - `app/`, `database/`, `resources/`, `routes/`, `tests/`

3. Atur koneksi database di `.env`:

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=teamtrack
   DB_USERNAME=root
   DB_PASSWORD=

   Buat database `teamtrack` di MySQL terlebih dahulu.

4. Tambahkan variabel admin di `.env` (opsional):

   ADMIN_PASSWORD=ganti-dengan-kata-sandi-kuat

5. Jalankan migrasi dan seeder admin:

   php artisan migrate
   php artisan db:seed --class=AdminSeeder

6. Jalankan test:

   php artisan test

7. Jalankan aplikasi:

   php artisan serve

   Buka http://127.0.0.1:8000

## Catatan

- Tampilan memakai CSS inline dan Google Fonts, jadi tidak perlu Node.js atau build step.
- Login gagal selalu menampilkan pesan yang sama, agar tidak membocorkan email mana yang terdaftar.
- Setelah 5 percobaan gagal untuk kombinasi email dan IP yang sama, login diblokir sementara selama 15 menit.
- Session diregenerasi setelah login, sesuai FR-AUTH-03.
- Kolom `npm` dipakai untuk NPM mahasiswa dan NIP dosen. Untuk admin dan dosen boleh dikosongkan.
