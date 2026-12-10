<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// [Anggota 3 | dev-anggota3] Task: Pemanggilan AdminUserSeeder & LaporanKerusakanSeeder
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            LaporanKerusakanSeeder::class,
        ]);
    }
}
