<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// [Anggota 3 | dev-anggota3] Task: Seeder akun teknisi default (teknisi@labpulse.test)
class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'teknisi@labpulse.test'],
            [
                'name' => 'Teknisi Lab',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
