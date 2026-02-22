<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed the admin user for Filament panel.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@geomap.web.id'],
            [
                'name' => 'Admin GeoMap',
                'password' => bcrypt('geomapf25'),
            ]
        );
    }
}
