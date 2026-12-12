<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Services\DashboardService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private DashboardService $dashboard) {}

    /**
     * /dashboard: ngarahin user ke dashboard kelompok pertama yang diikutin.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $kelompok = match (true) {
            $user->isMahasiswa() => Kelompok::whereHas('anggota', fn($q) => $q->where('users.id', $user->id))->first(),
            $user->isDosen() => Kelompok::whereHas('proyek.mataKuliah', fn($q) => $q->where('dosen_id', $user->id))->first(),
            default => null,
        };

        if (! $kelompok) {
            return view('dashboard.kosong');
        }

        return redirect()->route('kelompok.dashboard', $kelompok);
    }

    public function show(Kelompok $kelompok)
    {
        $this->authorize('view', $kelompok);

        return view('dashboard.kelompok', $this->dashboard->build($kelompok));
    }
}
