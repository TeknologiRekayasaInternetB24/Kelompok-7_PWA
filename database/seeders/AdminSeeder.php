<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI password ini segera setelah login pertama.
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin Asrama', 'email' => 'admin@asrama.test',
            'password' => 'ganti-password-admin', 'role' => 'admin',
        ]);
    }
}
