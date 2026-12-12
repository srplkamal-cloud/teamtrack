<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@teamtrack.test'],
            [
                'name' => 'Admin Sistem',
                'password' => env('ADMIN_PASSWORD', 'ganti-kata-sandi-ini'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
    }
}
