<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = trim((string) config('app.admin_email', 'admin@gmail.com'));
        $adminPassword = config('app.admin_password');

        if ($adminEmail === '') {
            throw new \RuntimeException(
                'Set ADMIN_EMAIL sebelum menjalankan seeder.'
            );
        }

        if (blank($adminPassword)) {
            if (app()->environment(['local', 'testing'])) {
                $adminPassword = 'admin123';
            } else {
                throw new \RuntimeException(
                    'Set ADMIN_EMAIL dan ADMIN_PASSWORD sebelum menjalankan seeder di production.'
                );
            }
        }

        // Admin: updateOrCreate agar seeder aman dijalankan ulang.
        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin',
                'password' => $adminPassword,
                'role' => 'admin',
            ]
        );

        // User demo hanya untuk lingkungan lokal/testing.
        if (app()->environment(['local', 'testing'])) {
            for ($i = 1; $i <= 4; $i++) {
                User::updateOrCreate(
                    ['email' => "user$i@gmail.com"],
                    [
                        'name' => "User $i",
                        'password' => 'user123',
                        'role' => 'user',
                    ]
                );
            }
        }
    }
}
