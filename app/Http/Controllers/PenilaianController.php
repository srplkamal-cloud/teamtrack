<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenilaianRequest;
use App\Http\Requests\PeerReviewRequest;
use App\Models\Kelompok;
use App\Models\PeerReview;
use App\Models\User;
use App\Services\PenilaianService;
use Barryvdh\DomPDF\Facade\Pdf;
use DomainException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private PenilaianService $penilaian)
    {
    }

    /* ---------- Peer review (UC-12) ---------- */

    public function peerReviewForm(Request $request, Kelompok $kelompok)
    {
        $user = $request->user();
        abort_unless($kelompok->adalahAnggota($user) && ! $user->isDosen(), 403);

        if (! $kelompok->peer_review_dibuka) {
            return redirect()
                ->route('kelompok.tugas', $kelompok)
                ->withErrors(['umum' => 'Periode peer review belum dibuka oleh dosen.']);
        }

        $rekan = $kelompok->anggota->where('id', '!=', $user->id)->values();

        $sudahDinilai = PeerReview::where('kelompok_id', $kelompok->id)
            ->where('reviewer_id', $user->id)
            ->get()
            ->keyBy('reviewee_id');

        return view('peer_review.form', compact('kelompok', 'rekan', 'sudahDinilai'));
    }

    public function storePeerReview(PeerReviewRequest $request, Kelompok $kelompok)
    {
        abort_unless($kelompok->adalahAnggota($request->user()) && ! $request->user()->isDosen(), 403);

        if (! $kelompok->peer_review_dibuka) {
            return back()->withErrors(['umum' => 'Periode peer review sudah ditutup.']);
        }

        try {
            $this->penilaian->simpanPeerReview($kelompok, $request->user(), $request->validated('nilai'));
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()
            ->route('peer_review.form', $kelompok)
            ->with('status', 'Peer review tersimpan.');
    }

    /* ---------- Penilaian dosen (UC-13) ---------- */

    public function nilaiForm(Request $request, Kelompok $kelompok)
    {
        abort_unless($this->bisaNilai($request->user(), $kelompok), 403);

        $rekap = $this->penilaian->rekap($kelompok);

        return view('nilai.form', compact('kelompok', 'rekap'));
    }

    public function storeNilai(PenilaianRequest $request, Kelompok $kelompok)
    {
        abort_unless($this->bisaNilai($request->user(), $kelompok), 403);

        try {
            $this->penilaian->simpanPenilaian($kelompok, $request->user(), $request->validated('items'));
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['umum' => $e->getMessage()]);
        }

        return redirect()
            ->route('nilai.form', $kelompok)
            ->with('status', 'Nilai dan umpan balik tersimpan.');
    }

    /* ---------- Laporan (UC-14) ---------- */

    public function laporan(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $rekap = $this->penilaian->rekap($kelompok);

        return view('laporan.index', compact('kelompok', 'rekap'));
    }

    public function exportCsv(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $rekap = $this->penilaian->rekap($kelompok);

        return response()->streamDownload(function () use ($rekap) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Nama', 'NPM', 'Peran', 'Jam terverifikasi', 'Persen kontribusi',
                'Rata-rata peer review', 'Nilai akhir', 'Nilai dosen', 'Umpan balik',
            ]);

            foreach ($rekap as $r) {
                fputcsv($out, [
                    $r['nama'],
                    $r['npm'],
                    $r['peran'],
                    $r['jam'],
                    $r['persen'],
                    $r['rata_peer'] ?? '',
                    $r['nilai_akhir'] ?? '',
                    $r['nilai_dosen'] ?? '',
                    $r['umpan_balik'] ?? '',
                ]);
            }

            fclose($out);
        }, 'laporan-kelompok-'.$kelompok->id.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Ekspor PDF (FR-RPT-01, 02). Membutuhkan paket barryvdh/laravel-dompdf.
     */
    public function exportPdf(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        $kelompok->loadMissing('proyek');
        $rekap = $this->penilaian->rekap($kelompok);

        return Pdf::loadView('laporan.pdf', compact('kelompok', 'rekap'))
            ->setPaper('a4', 'portrait')
            ->download('laporan-kelompok-'.$kelompok->id.'.pdf');
    }

    /**
     * Nilai dosen hanya bisa diisi oleh admin atau dosen pengampu kelompok.
     */
    private function bisaNilai(User $user, Kelompok $kelompok): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isDosen()) {
            return false;
        }

        $kelompok->loadMissing('proyek.mataKuliah');

        return (int) $kelompok->proyek->mataKuliah->dosen_id === (int) $user->id;
    }
}
