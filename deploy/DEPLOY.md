# Panduan Deployment TeamTrack di alwaysdata (paket Free)

Dokumen ini adalah ringkasan langkah deployment ke alwaysdata. Belum diuji di server produksi.
Ganti `<akun>` dengan nama akun alwaysdata Anda dan `<akun-github>` dengan nama pengguna GitHub.

## Gambaran

- Hosting: alwaysdata paket Free (tanpa kartu, SSD 1 GB, RAM 256 MB).
- Alamat: `https://<akun>.alwaysdata.net` (HTTPS otomatis).
- Kode diambil dari GitHub dengan `git clone` di server.
- Folder `vendor/` tidak ada di GitHub. Dibuat di laptop lalu diunggah sebagai `vendor.zip`.
- File `.env` dibuat langsung di server dan tidak pernah di-commit.
- Konfigurasi Nginx tidak dipakai. Web server dan PHP dikelola oleh alwaysdata.

## Langkah

1. **Daftar** paket Free di alwaysdata.com dan verifikasi email.
2. **Advanced > Environment**: pilih PHP 8.3.
3. **Remote access > SSH**: buat atau aktifkan user SSH, atur kata sandi, lalu masuk:
   `ssh <akun>@<host-ssh-dari-panel>`
   Cek `php -v` (8.3) dan `php -m` (butuh mbstring, gd, pdo_mysql, xml, zip, bcmath, intl, curl).
4. **Databases > MariaDB / MySQL**: buat database dan user. Catat nama database lengkap, user, kata sandi, dan host database.
5. **Clone kode** di server:
   `cd ~ && git clone https://github.com/<akun-github>/teamtrack.git`
6. **Siapkan vendor** di laptop (salinan bersih):
   ```
   git clone https://github.com/<akun-github>/teamtrack.git teamtrack-deploy
   cd teamtrack-deploy
   composer install --no-dev --optimize-autoloader
   ```
   Kompres folder `vendor` menjadi `vendor.zip`, unggah ke `/home/<akun>/teamtrack/` lewat SFTP (FileZilla), lalu di server:
   `cd ~/teamtrack && unzip vendor.zip && rm vendor.zip`
7. **Buat .env**: `cp deploy/.env.production.example .env`, lalu isi nilai yang kosong dengan `nano .env`.
8. **Inisialisasi**:
   ```
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --class=AdminSeeder --force
   chmod -R 775 storage bootstrap/cache
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
   Opsional untuk demo: `php artisan db:seed --class=DemoKelompokSeeder --force`.
9. **Web > Sites**: edit situs `<akun>.alwaysdata.net`, tipe PHP 8.3, Root directory `/teamtrack/public`.
   Naikkan `upload_max_filesize` ke 6M dan `post_max_size` ke 8M bila ada pengaturannya.
10. **Advanced > Scheduled tasks**: tambahkan task setiap 1 menit dengan perintah dari `cron.txt`.
11. **Uji**: login admin, buat tugas, catat kontribusi dengan bukti, verifikasi, unduh PDF.
    Bila error 500: `tail -50 ~/teamtrack/storage/logs/laravel.log`.

## Memperbarui

Di laptop: `git add . && git commit -m "pesan" && git push`.
Di server: jalankan `bash ~/teamtrack/deploy/update.sh`.
Bila `composer.json` berubah, ulangi langkah 6.

## Keamanan

- Jangan commit `.env`.
- Ganti atau hapus akun demo setelah demo bila situs terbuka untuk umum.
- Jangan jalankan `DemoKelompokSeeder` di lingkungan yang berisi data sungguhan.
- Pastikan `APP_DEBUG=false` di produksi.
