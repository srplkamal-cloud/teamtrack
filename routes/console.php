<?php

use Illuminate\Support\Facades\Schedule;

// UC-16: pengingat tenggat setiap pagi pukul 08:00.
// Di server, scheduler ini dijalankan oleh cron: * * * * * php artisan schedule:run
Schedule::command('tenggat:ingatkan')->dailyAt('08:00');
