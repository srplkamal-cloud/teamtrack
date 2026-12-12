<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Services\GabungKelompokService;
use DomainException;
use Illuminate\Http\Request;

class GabungKelompokController extends Controller
{
    public function __construct(private GabungKelompokService $gabung)
    {
    }

    public function create(Request $request)
    {
        // Daftar kelompok yang masih punya slot. Kode undangan tidak ditampilkan di sini.
        $terbuka = Kelompok::with('proyek')
            ->withCount('anggota')
            ->get()
            ->filter(fn (Kelompok $k) => $k->anggota_count < $k->kapasitas)
            ->values();

        return view('gabung.index', compact('terbuka'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'size:8'],
        ], [
            'kode.required' => 'Kode undangan wajib diisi.',
            'kode.size' => 'Kode undangan terdiri dari 8 karakter.',
        ]);

        try {
            $kelompok = $this->gabung->gabung($request->user(), $data['kode']);
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()
            ->route('kelompok.tugas', $kelompok)
            ->with('status', 'Anda berhasil bergabung dengan '.$kelompok->nama.'.');
    }
}
