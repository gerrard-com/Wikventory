<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nis' => 'Gerrard'],
            [
                'name' => 'Muhammad Gerrard Habibie',
                'email' => 'Gerrard@gmail.com',
                'password' => '12511180',
                'role' => 'admin',
            ]
        );
    }
}
