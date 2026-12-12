<?php

namespace App\Http\Controllers;

use App\Http\Requests\PutusSanggahanRequest;
use App\Http\Requests\SanggahRequest;
use App\Http\Requests\TolakKontribusiRequest;
use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\SanggahanKontribusi;
use App\Services\VerifikasiService;
use DomainException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private VerifikasiService $verifikasi)
    {
    }

    public function index(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $menunggu = Kontribusi::with('user', 'tugas')
            ->where('status', Kontribusi::STATUS_DIAJUKAN)
            ->whereHas('tugas', fn ($q) => $q->where('kelompok_id', $kelompok->id))
            ->orderBy('tanggal')
            ->get();

        $ditolak = Kontribusi::with('user', 'tugas')
            ->whereIn('status', [
                Kontribusi::STATUS_DITOLAK,
                Kontribusi::STATUS_DISANGGAH,
                Kontribusi::STATUS_DITOLAK_FINAL,
            ])
            ->whereHas('tugas', fn ($q) => $q->where('kelompok_id', $kelompok->id))
            ->orderBy('tanggal')
            ->get();

        $sanggahan = SanggahanKontribusi::with('kontribusi.user', 'kontribusi.tugas', 'user')
            ->where('status', SanggahanKontribusi::STATUS_DIAJUKAN)
            ->whereHas('kontribusi.tugas', fn ($q) => $q->where('kelompok_id', $kelompok->id))
            ->orderBy('created_at')
            ->get();

        return view('verifikasi.index', compact('kelompok', 'menunggu', 'ditolak', 'sanggahan'));
    }

    public function verify(Request $request, Kontribusi $kontribusi)
    {
        $this->authorize('verify', $kontribusi);

        return $this->jalankan(
            $kontribusi,
            fn () => $this->verifikasi->verifikasi($kontribusi, $request->user()),
            'Kontribusi berhasil diverifikasi.'
        );
    }

    public function tolak(TolakKontribusiRequest $request, Kontribusi $kontribusi)
    {
        $this->authorize('verify', $kontribusi);

        return $this->jalankan(
            $kontribusi,
            fn () => $this->verifikasi->tolak($kontribusi, $request->user(), $request->validated('alasan')),
            'Kontribusi ditolak. Mahasiswa dapat mengajukan sanggahan dalam batas waktu.'
        );
    }

    public function sanggah(SanggahRequest $request, Kontribusi $kontribusi)
    {
        $this->authorize('sanggah', $kontribusi);

        return $this->jalankan(
            $kontribusi,
            fn () => $this->verifikasi->ajukanSanggahan($kontribusi, $request->user(), $request->validated('alasan')),
            'Sanggahan berhasil diajukan dan menunggu keputusan dosen.'
        );
    }

    public function putusSanggahan(PutusSanggahanRequest $request, SanggahanKontribusi $sanggahan)
    {
        $kontribusi = $sanggahan->kontribusi;

        $this->authorize('putusSanggahan', [$kontribusi, $sanggahan]);

        return $this->jalankan(
            $kontribusi,
            fn () => $this->verifikasi->putusSanggahan(
                $sanggahan,
                $request->user(),
                $request->validated('keputusan'),
                $request->validated('catatan')
            ),
            'Keputusan sanggahan tersimpan.'
        );
    }

    /**
     * Menjalankan aksi service, lalu kembali ke halaman verifikasi kelompok dengan pesan.
     */
    private function jalankan(Kontribusi $kontribusi, callable $aksi, string $pesan)
    {
        try {
            $aksi();
        } catch (DomainException $e) {
            return back()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()
            ->route('verifikasi.index', $kontribusi->tugas->kelompok)
            ->with('status', $pesan);
    }
}
