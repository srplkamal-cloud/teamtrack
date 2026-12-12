<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Data master mata kuliah (UC-17). Hanya admin.
 */
class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $mataKuliah = MataKuliah::orderBy('kode')->get();
        $namaDosen = User::where('role', User::ROLE_DOSEN)->orderBy('name')->get();
        $daftarDosen = $namaDosen->pluck('name', 'id');

        return view('master.mata_kuliah.index', compact('mataKuliah', 'namaDosen', 'daftarDosen'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:mata_kuliah,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'dosen_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'kode.unique' => 'Kode mata kuliah sudah dipakai.',
        ]);

        $dosen = User::findOrFail($data['dosen_id']);
        abort_unless($dosen->isDosen(), 422, 'Pengampu harus berperan sebagai dosen.');

        $mk = new MataKuliah();
        $mk->kode = strtoupper($data['kode']);
        $mk->nama = $data['nama'];
        $mk->dosen_id = $dosen->id;
        $mk->save();

        return redirect()->route('master.mata_kuliah.index')->with('status', 'Mata kuliah berhasil ditambahkan.');
    }
}
