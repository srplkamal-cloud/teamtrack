<?php

namespace Database\Seeders;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\MataKuliah;
use App\Models\Proyek;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data demo sesuai contoh di Lampiran Object Diagram:
 * Kelompok 3, total 60 jam terverifikasi, Rina 30%, Dimas 33,3%, Anggota C 20%, Anggota D 16,7%.
 * Kata sandi semua akun demo: rahasia123
 */
class DemoKelompokSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::updateOrCreate(['email' => 'dosen@teamtrack.test'], [
            'name' => 'Dosen Pengampu A',
            'password' => 'rahasia123',
            'role' => User::ROLE_DOSEN,
            'is_active' => true,
        ]);

        $mk = MataKuliah::updateOrCreate(['kode' => 'IF301'], [
            'nama' => 'Pemrograman Web',
            'dosen_id' => $dosen->id,
        ]);

        $proyek = Proyek::firstOrCreate([
            'mata_kuliah_id' => $mk->id,
            'nama' => 'Sistem Kasir UMKM',
        ]);

        $kelompok = Kelompok::firstOrCreate([
            'proyek_id' => $proyek->id,
            'nama' => 'Kelompok 3',
        ]);

        $rina = $this->mahasiswa('Rina Aulia', 'rina@teamtrack.test', '202343500001');
        $dimas = $this->mahasiswa('Dimas Pratama', 'dimas@teamtrack.test', '202343500002');
        $anggotaC = $this->mahasiswa('Anggota C', 'anggotac@teamtrack.test', '202343500003');
        $anggotaD = $this->mahasiswa('Anggota D', 'anggotad@teamtrack.test', '202343500004');

        $kelompok->anggota()->syncWithoutDetaching([
            $dimas->id => ['peran' => 'ketua'],
            $rina->id => ['peran' => 'anggota'],
            $anggotaC->id => ['peran' => 'anggota'],
            $anggotaD->id => ['peran' => 'anggota'],
        ]);

        $erd = $this->tugas($kelompok, 'Rancang ERD', 3, '2026-12-11', $rina, 'menunggu_review');
        $kasir = $this->tugas($kelompok, 'Modul kasir', 5, '2026-12-15', $anggotaC, 'selesai');
        $uat = $this->tugas($kelompok, 'Laporan UAT', 2, '2026-12-08', $anggotaD, 'revisi');
        $desain = $this->tugas($kelompok, 'Desain antarmuka', 4, '2026-12-20', $dimas, 'sedang_dikerjakan');
        $this->tugas($kelompok, 'Dokumentasi API', 2, '2026-12-25', $rina, 'belum_dimulai');

        $this->kontribusi($erd, $rina, '2026-12-08', 6, 'Membuat ERD awal modul transaksi.', 'terverifikasi');
        $this->kontribusi($erd, $rina, '2026-12-09', 12, 'Merevisi relasi produk dan kategori.', 'terverifikasi');
        $this->kontribusi($desain, $dimas, '2026-12-07', 20, 'Membuat wireframe layar kasir.', 'terverifikasi');
        $this->kontribusi($desain, $dimas, '2026-12-09', 4, 'Menyusun komponen tombol dan form.', 'diajukan');
        $this->kontribusi($kasir, $anggotaC, '2026-12-05', 12, 'Mengerjakan modul kasir dan uji fungsi.', 'terverifikasi');
        $this->kontribusi($uat, $anggotaD, '2026-12-06', 10, 'Menulis skenario UAT.', 'terverifikasi');
        $this->kontribusi($uat, $anggotaD, '2026-12-08', 3, 'Menjalankan UAT.', 'ditolak', 'Bukti tidak sesuai tanggal kerja.');
    }

    private function mahasiswa(string $nama, string $email, string $npm): User
    {
        return User::updateOrCreate(['email' => $email], [
            'name' => $nama,
            'npm' => $npm,
            'password' => 'rahasia123',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
        ]);
    }

    private function tugas(Kelompok $kelompok, string $judul, int $bobot, string $tenggat, User $pj, string $status): Tugas
    {
        return Tugas::updateOrCreate(
            ['kelompok_id' => $kelompok->id, 'judul' => $judul],
            [
                'bobot' => $bobot,
                'tenggat' => $tenggat,
                'penanggung_jawab_id' => $pj->id,
                'status' => $status,
            ]
        );
    }

    private function kontribusi(Tugas $tugas, User $user, string $tanggal, float $jam, string $deskripsi, string $status, ?string $alasan = null): void
    {
        Kontribusi::updateOrCreate(
            ['tugas_id' => $tugas->id, 'user_id' => $user->id, 'tanggal' => $tanggal, 'deskripsi' => $deskripsi],
            ['jam' => $jam, 'status' => $status, 'alasan_penolakan' => $alasan]
        );
    }
}
