<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
