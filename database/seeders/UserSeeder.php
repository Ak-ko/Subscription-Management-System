<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'aung khant',
                'username' => 'aungkhant',
                'email' => 'aungkhant.kk111@gmail.com',
            ],
            [
                'name' => 'mohammed',
                'username' => 'mohammed',
                'email' => 'mohammedaiman103@gmail.com',
            ],
            [
                'name' => 'nasreen',
                'username' => 'nasreen',
                'email' => 'nasreen@pain.com.my',
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'username' => $user['username'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
