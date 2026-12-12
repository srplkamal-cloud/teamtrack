<?php

namespace App\Console\Commands;

use App\Models\Tugas;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * UC-16: kirim pengingat ke penanggung jawab untuk tugas yang tenggatnya dalam 2 hari ke depan (FR-NTF-01, 02).
 * Dijadwalkan setiap hari lewat routes/console.php.
 */
class IngatkanTenggat extends Command
{
    protected $signature = 'tenggat:ingatkan';

    protected $description = 'Kirim pengingat tenggat tugas yang belum selesai';

    public function handle(NotificationService $notif): int
    {
        $hariIni = Carbon::today();

        $tugas = Tugas::with('kelompok')
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->whereNotNull('penanggung_jawab_id')
            ->whereBetween('tenggat', [$hariIni->toDateString(), $hariIni->copy()->addDays(2)->toDateString()])
            ->get();

        foreach ($tugas as $t) {
            $tenggat = Carbon::parse($t->tenggat)->startOfDay();
            $sisa = (int) $hariIni->diffInDays($tenggat, false);
            $keterangan = $sisa === 0 ? 'hari ini' : "dalam {$sisa} hari";

            $notif->kirim(
                [User::find($t->penanggung_jawab_id)],
                'Pengingat tenggat',
                "Tugas \"{$t->judul}\" jatuh tempo {$keterangan} ({$tenggat->format('d/m/Y')}).",
                route('kelompok.tugas', $t->kelompok),
                'tenggat-'.$t->id.'-'.$hariIni->toDateString()
            );
        }

        $this->info('Pengingat tenggat diperiksa: '.$tugas->count().' tugas.');

        return self::SUCCESS;
    }
}
