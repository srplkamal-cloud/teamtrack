<?php

namespace App\Providers;

use App\Models\Kontribusi;
use App\Models\Penilaian;
use App\Models\Tugas;
use App\Observers\KontribusiObserver;
use App\Observers\PenilaianObserver;
use App\Observers\TugasObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Notifikasi dipicu oleh perubahan model, sehingga service yang ada tidak perlu diubah.
        Tugas::observe(TugasObserver::class);
        Kontribusi::observe(KontribusiObserver::class);
        Penilaian::observe(PenilaianObserver::class);
    }
}
