# TeamTrack

Sistem pemantauan kontribusi tugas dan proyek mahasiswa. Dosen membuat proyek dan kelompok, ketua kelompok mengelola tugas, anggota mencatat kontribusi beserta bukti, lalu kontribusi diverifikasi dan dihitung menjadi persentase kontribusi, peer review, dan nilai akhir.

## Anggota Kelompok

| No  | Nama                         |
| --- | ---------------------------- |
| 1   | Petrus Efraim Dapa Wea       |
| 2   | Ahmad Aufa Kamal             |
| 3   | Martin Christanto Pranadjaya |

## Fitur Utama

- Registrasi, login, dan logout dengan pembatasan percobaan login.
- Peran: Mahasiswa, Ketua Kelompok, Dosen, dan Admin.
- Kelola proyek dan kelompok (dosen), gabung kelompok dengan kode undangan (mahasiswa).
- Kelola tugas oleh ketua (judul, bobot, tenggat, penanggung jawab) dan perbarui status tugas.
- Catat kontribusi dan unggah bukti (ukuran, MIME, dan ekstensi file divalidasi).
- Verifikasi kontribusi oleh ketua (kontribusi milik ketua diverifikasi dosen) dan sanggahan atas kontribusi yang ditolak.
- Dashboard progres dan persentase kontribusi yang dihitung di server.
- Peer review antar anggota, penilaian dan umpan balik dosen.
- Laporan kelompok dengan ekspor CSV dan PDF.
- Notifikasi dan pengingat tenggat tugas (penjadwal).
- Kelola pengguna dan data master oleh admin.

## Teknologi

- PHP 8.3 dan Laravel
- MySQL atau MariaDB
- Composer

## Instalasi Lokal

1. Salin repositori:

    ```bash
    git clone https://github.com/srplkamal-cloud/teamtrack.git
    cd teamtrack
    ```

2. Pasang dependensi:

    ```bash
    composer install
    ```

3. Siapkan konfigurasi:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    (Di Windows: `copy .env.example .env`.)

4. Buat database kosong bernama `teamtrack` di MySQL, lalu isi `DB_*` dan `ADMIN_PASSWORD` di file `.env`.

5. Jalankan migrasi dan seeder:

    ```bash
    php artisan migrate
    php artisan db:seed --class=AdminSeeder
    php artisan db:seed --class=DemoKelompokSeeder
    ```

6. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

    Buka `http://127.0.0.1:8000`.

## Akun Demo

Akun demo dibuat oleh `DemoKelompokSeeder` dengan kata sandi `rahasia123`. Akun admin dibuat oleh `AdminSeeder` dengan kata sandi dari `ADMIN_PASSWORD` di `.env`.

| Peran          | Email                | Kata sandi             |
| -------------- | -------------------- | ---------------------- |
| Admin          | admin@teamtrack.test | nilai `ADMIN_PASSWORD` |
| Dosen          | dosen@teamtrack.test | rahasia123             |
| Ketua Kelompok | dimas@teamtrack.test | rahasia123             |
| Mahasiswa      | rina@teamtrack.test  | rahasia123             |

Akun demo hanya untuk percobaan. Jangan dipakai di lingkungan produksi.

## Menjalankan Test

```bash
php artisan test
```

## Pengingat Tenggat

Perintah `php artisan tenggat:ingatkan` dijadwalkan lewat penjadwal Laravel (pukul 08:00). Di server, jalankan penjadwal setiap menit:

```
* * * * * cd /path/ke/teamtrack && php artisan schedule:run >> /dev/null 2>&1
```

## Deployment

Folder `deploy/` berisi panduan dan contoh konfigurasi (Nginx, cron, `.env` produksi). Konfigurasi Nginx di sana belum diuji di server dan tidak dipakai pada hosting terkelola seperti alwaysdata.

## Catatan

- File `.env` dan folder `vendor/` tidak disertakan di repositori. Buat `.env` dari `.env.example`, lalu jalankan `composer install`.
- Dokumen perancangan (SRS, SDD, lampiran UML) mengikuti dokumen kelompok.
