<?php

use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KontribusiController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\GabungKelompokController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PeriodeReviewController;

Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'dashboard' : 'login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/registrasi', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registrasi', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kelompok/{kelompok}/dashboard', [DashboardController::class, 'show'])->name('kelompok.dashboard');

    Route::get('/kelompok/{kelompok}/tugas', [TugasController::class, 'index'])->name('kelompok.tugas');
    Route::get('/kelompok/{kelompok}/tugas/buat', [TugasController::class, 'create'])->name('tugas.create');
    Route::post('/kelompok/{kelompok}/tugas', [TugasController::class, 'store'])->name('tugas.store');

    Route::get('/tugas/{tugas}/ubah', [TugasController::class, 'edit'])->name('tugas.edit');
    Route::put('/tugas/{tugas}', [TugasController::class, 'update'])->name('tugas.update');
    Route::post('/tugas/{tugas}/transisi', [TugasController::class, 'transisi'])->name('tugas.transisi');

    Route::get('/tugas/{tugas}/kontribusi/create', [KontribusiController::class, 'create'])->name('kontribusi.create');
    Route::post('/tugas/{tugas}/kontribusi', [KontribusiController::class, 'store'])->name('kontribusi.store');
    Route::get('/kontribusi/{kontribusi}/bukti', [KontribusiController::class, 'bukti'])->name('kontribusi.bukti');

    Route::get('/kelompok/{kelompok}/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::post('/kontribusi/{kontribusi}/verifikasi', [VerifikasiController::class, 'verify'])->name('kontribusi.verifikasi');
    Route::post('/kontribusi/{kontribusi}/tolak', [VerifikasiController::class, 'tolak'])->name('kontribusi.tolak');
    Route::post('/kontribusi/{kontribusi}/sanggah', [VerifikasiController::class, 'sanggah'])->name('kontribusi.sanggah');
    Route::post('/sanggahan/{sanggahan}/putuskan', [VerifikasiController::class, 'putusSanggahan'])->name('sanggahan.putuskan');

    Route::get('/kelompok/{kelompok}/peer-review', [PenilaianController::class, 'peerReviewForm'])->name('peer_review.form');
    Route::post('/kelompok/{kelompok}/peer-review', [PenilaianController::class, 'storePeerReview'])->name('peer_review.store');
    Route::get('/kelompok/{kelompok}/nilai', [PenilaianController::class, 'nilaiForm'])->name('nilai.form');
    Route::post('/kelompok/{kelompok}/nilai', [PenilaianController::class, 'storeNilai'])->name('nilai.store');
    Route::get('/kelompok/{kelompok}/laporan', [PenilaianController::class, 'laporan'])->name('laporan.index');
    Route::get('/kelompok/{kelompok}/laporan.csv', [PenilaianController::class, 'exportCsv'])->name('laporan.csv');

    Route::get('/gabung', [GabungKelompokController::class, 'create'])->name('gabung.index');
    Route::post('/gabung', [GabungKelompokController::class, 'store'])->name('gabung.store');

    Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');
    Route::post('/proyek', [ProyekController::class, 'storeProyek'])->name('proyek.store');
    Route::post('/proyek/{proyek}/kelompok', [ProyekController::class, 'storeKelompok'])->name('proyek.kelompok.store');

    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::post('/pengguna/{user}/peran', [PenggunaController::class, 'ubahPeran'])->name('pengguna.peran');
    Route::post('/pengguna/{user}/status', [PenggunaController::class, 'ubahStatus'])->name('pengguna.status');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca_semua');

    Route::get('/kelompok/{kelompok}/peer-review/periode', [PeriodeReviewController::class, 'show'])->name('peer_review.periode');
    Route::post('/kelompok/{kelompok}/peer-review/buka', [PeriodeReviewController::class, 'buka'])->name('peer_review.buka');
    Route::post('/kelompok/{kelompok}/peer-review/tutup', [PeriodeReviewController::class, 'tutup'])->name('peer_review.tutup');
    Route::get('/kelompok/{kelompok}/laporan.pdf', [PenilaianController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/master/mata-kuliah', [MataKuliahController::class, 'index'])->name('master.mata_kuliah.index');
    Route::post('/master/mata-kuliah', [MataKuliahController::class, 'store'])->name('master.mata_kuliah.store');
});
