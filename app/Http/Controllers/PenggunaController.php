<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PenggunaService;
use DomainException;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function __construct(private PenggunaService $pengguna)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('npm', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('admin.pengguna.index', compact('users', 'q'));
    }

    public function ubahPeran(Request $request, User $user)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'peran' => ['required', 'in:'.implode(',', [User::ROLE_MAHASISWA, User::ROLE_DOSEN, User::ROLE_ADMIN])],
        ]);

        try {
            $this->pengguna->ubahPeran($request->user(), $user, $data['peran']);
        } catch (DomainException $e) {
            return back()->withErrors(['umum' => $e->getMessage()]);
        }

        return back()->with('status', 'Peran '.$user->name.' diperbarui.');
    }

    public function ubahStatus(Request $request, User $user)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'aktif' => ['required', 'in:0,1'],
        ]);

        try {
            $this->pengguna->ubahStatus($request->user(), $user, $data['aktif'] === '1');
        } catch (DomainException $e) {
            return back()->withErrors(['umum' => $e->getMessage()]);
        }

        return back()->with('status', 'Status akun '.$user->name.' diperbarui.');
    }
}
