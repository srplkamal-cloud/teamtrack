<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

/**
 * Dosen pengampu membuka dan menutup periode peer review (lampiran 3.3).
 * Saat dibuka, setiap anggota kelompok diberi notifikasi.
 */
class PeriodeReviewController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private NotificationService $notif)
    {
    }

    public function show(Request $request, Kelompok $kelompok)
    {
        $this->pastikanDosenPengampuAtauAdmin($request->user(), $kelompok);

        return view('peer_review.periode', compact('kelompok'));
    }

    public function buka(Request $request, Kelompok $kelompok)
    {
        $this->pastikanDosenPengampuAtauAdmin($request->user(), $kelompok);

        $kelompok->peer_review_dibuka = true;
        $kelompok->save();

        $this->notif->kirim(
            $kelompok->anggota->where('id', '!=', $request->user()->id)->all(),
            'Peer review dibuka',
            'Dosen membuka periode peer review. Beri skor 1 sampai 5 untuk setiap rekan kelompok Anda.',
            route('peer_review.form', $kelompok)
        );

        return back()->with('status', 'Periode peer review dibuka. Anggota sudah diberi tahu.');
    }

    public function tutup(Request $request, Kelompok $kelompok)
    {
        $this->pastikanDosenPengampuAtauAdmin($request->user(), $kelompok);

        $kelompok->peer_review_dibuka = false;
        $kelompok->save();

        return back()->with('status', 'Periode peer review ditutup.');
    }

    private function pastikanDosenPengampuAtauAdmin(User $user, Kelompok $kelompok): void
    {
        if ($user->isAdmin()) {
            return;
        }

        abort_unless($user->isDosen(), 403);

        $kelompok->loadMissing('proyek.mataKuliah');

        abort_unless((int) $kelompok->proyek->mataKuliah->dosen_id === (int) $user->id, 403);
    }
}
