<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memasukkan 8 data aplikasi
        $this->call([
            ApplicationSeeder::class,
        ]);

        // Membuat akun administrator
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@appspace.com',
                'password' => 'admin12345',
                'is_admin' => true,
            ]
        );
    }
}
