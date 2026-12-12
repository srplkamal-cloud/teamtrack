<?php

namespace App\Http\Controllers;

use App\Http\Requests\TugasRequest;
use App\Models\Kelompok;
use App\Models\Tugas;
use App\Services\TugasService;
use DomainException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private TugasService $tugas)
    {
    }

    public function index(Request $request, Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $user = $request->user();
        $bisaKelola = $user->can('kelolaTugas', $kelompok);

        $daftar = $kelompok->tugas()
            ->with('penanggungJawab')
            ->orderBy('tenggat')
            ->get()
            ->map(fn (Tugas $t) => [
                'tugas' => $t,
                'aksi' => $this->tugas->aksiTersedia($t, $user),
            ]);

        return view('tugas.index', compact('kelompok', 'daftar', 'bisaKelola'));
    }

    public function create(Kelompok $kelompok)
    {
        $this->authorize('kelolaTugas', $kelompok);

        $kelompok->loadMissing('anggota');

        return view('tugas.form', [
            'kelompok' => $kelompok,
            'tugas' => new Tugas(),
            'anggota' => $kelompok->anggota,
        ]);
    }

    public function store(TugasRequest $request, Kelompok $kelompok)
    {
        $this->authorize('kelolaTugas', $kelompok);

        try {
            $this->tugas->buat($kelompok, $request->validated());
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()->route('kelompok.tugas', $kelompok)->with('status', 'Tugas berhasil dibuat.');
    }

    public function edit(Tugas $tugas)
    {
        $kelompok = $tugas->kelompok;
        $this->authorize('kelolaTugas', $kelompok);

        $kelompok->loadMissing('anggota');

        return view('tugas.form', [
            'kelompok' => $kelompok,
            'tugas' => $tugas,
            'anggota' => $kelompok->anggota,
        ]);
    }

    public function update(TugasRequest $request, Tugas $tugas)
    {
        $kelompok = $tugas->kelompok;
        $this->authorize('kelolaTugas', $kelompok);

        try {
            $this->tugas->ubah($tugas, $request->validated());
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()->route('kelompok.tugas', $kelompok)->with('status', 'Tugas berhasil diperbarui.');
    }

    public function transisi(Request $request, Tugas $tugas)
    {
        $data = $request->validate([
            'event' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->authorize('view', $tugas->kelompok);

        try {
            $this->tugas->transisi($tugas, $data['event'], $request->user(), $data['catatan'] ?? null);
        } catch (DomainException $e) {
            return back()->withErrors(['umum' => $e->getMessage()]);
        }

        return back()->with('status', 'Status tugas diperbarui.');
    }
}
