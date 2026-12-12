<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\MataKuliah;
use App\Models\Proyek;
use App\Services\ProyekService;
use DomainException;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function __construct(private ProyekService $proyek)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isDosen() || $user->isAdmin(), 403);

        $mataKuliah = MataKuliah::query()
            ->when($user->isDosen(), fn ($q) => $q->where('dosen_id', $user->id))
            ->orderBy('nama')
            ->get();

        $proyek = Proyek::whereIn('mata_kuliah_id', $mataKuliah->pluck('id'))
            ->orderBy('nama')
            ->get();

        $kelompokPerProyek = Kelompok::whereIn('proyek_id', $proyek->pluck('id'))
            ->withCount('anggota')
            ->orderBy('nama')
            ->get()
            ->groupBy('proyek_id');

        return view('dosen.proyek.index', compact('mataKuliah', 'proyek', 'kelompokPerProyek'));
    }

    public function storeProyek(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'integer', 'exists:mata_kuliah,id'],
            'nama' => ['required', 'string', 'max:150'],
        ]);

        $mataKuliah = MataKuliah::findOrFail($data['mata_kuliah_id']);
        abort_unless((int) $mataKuliah->dosen_id === (int) $user->id, 403);

        $this->proyek->buatProyek($mataKuliah, $data['nama']);

        return redirect()->route('proyek.index')->with('status', 'Proyek berhasil dibuat.');
    }

    public function storeKelompok(Request $request, Proyek $proyek)
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $mataKuliah = MataKuliah::findOrFail($proyek->mata_kuliah_id);
        abort_unless((int) $mataKuliah->dosen_id === (int) $user->id, 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'kapasitas' => ['required', 'integer', 'between:2,6'],
        ]);

        try {
            $this->proyek->buatKelompok($proyek, $data['nama'], (int) $data['kapasitas']);
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()->route('proyek.index')->with('status', 'Kelompok berhasil dibuat. Bagikan kode undangannya ke mahasiswa.');
    }
}
