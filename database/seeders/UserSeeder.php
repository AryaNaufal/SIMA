<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // ADMIN
        // ======================
        User::updateOrCreate(
            ['email' => 'admin@sima.test'],
            [
                'name' => 'Admin SIMA',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // ======================
        // USERS / PEMINJAM
        // ======================
        $users = [
            [
                'name' => 'Arya Naufal',
                'email' => 'arya@sima.test',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@sima.test',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@sima.test',
            ],
            [
                'name' => 'Rina Putri',
                'email' => 'rina@sima.test',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'is_admin' => false,
                ]
            );
        }
    }
}
