<?php

namespace App\Http\Controllers;

use App\Http\Requests\KontribusiRequest;
use App\Models\Kontribusi;
use App\Models\Tugas;
use App\Services\KontribusiService;
use DomainException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

class KontribusiController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private KontribusiService $kontribusi)
    {
    }

    public function create(Tugas $tugas)
    {
        $this->authorize('create', [Kontribusi::class, $tugas]);

        $tugas->loadMissing('kelompok');

        return view('kontribusi.form', compact('tugas'));
    }

    public function store(KontribusiRequest $request, Tugas $tugas)
    {
        $this->authorize('create', [Kontribusi::class, $tugas]);

        try {
            $this->kontribusi->catat(
                $tugas,
                $request->user(),
                $request->validated(),
                $request->file('bukti')
            );
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()
            ->route('kelompok.tugas', $tugas->kelompok)
            ->with('status', 'Kontribusi berhasil diajukan dan menunggu verifikasi.');
    }

    /**
     * Membuka bukti secara inline setelah memeriksa hak akses.
     */
    public function bukti(Kontribusi $kontribusi)
    {
        $this->authorize('viewBukti', $kontribusi);

        abort_unless($kontribusi->punyaBukti(), 404);

        return Storage::disk(KontribusiService::DISK)->response(
            $kontribusi->bukti_path,
            $kontribusi->bukti_nama_asli
        );
    }
}
