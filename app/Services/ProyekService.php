<?php

namespace App\Services;

use App\Models\Kelompok;
use App\Models\MataKuliah;
use App\Models\Proyek;
use Illuminate\Support\Str;

/**
 * UC-03: dosen pengampu membuat proyek dan kelompok di mata kuliahnya.
 */
class ProyekService
{
    public function buatProyek(MataKuliah $mataKuliah, string $nama): Proyek
    {
        $proyek = new Proyek();
        $proyek->mata_kuliah_id = $mataKuliah->id;
        $proyek->nama = $nama;
        $proyek->save();

        return $proyek;
    }

    public function buatKelompok(Proyek $proyek, string $nama, int $kapasitas): Kelompok
    {
        $kelompok = new Kelompok();
        $kelompok->proyek_id = $proyek->id;
        $kelompok->nama = $nama;
        $kelompok->kapasitas = $kapasitas;
        $kelompok->kode_undangan = $this->kodeUnik();
        $kelompok->save();

        return $kelompok;
    }

    private function kodeUnik(): string
    {
        do {
            $kode = Str::upper(Str::random(8));
        } while (Kelompok::where('kode_undangan', $kode)->exists());

        return $kode;
    }
}
