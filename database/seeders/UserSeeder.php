<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@sanad.test'],
            [
                'name' => 'مسؤول النظام',
                'password' => Hash::make('SanadDemo2026!'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'sponsor@sanad.test'],
            [
                'name' => 'كفيل تجريبي',
                'password' => Hash::make('SanadDemo2026!'),
                'role' => 'sponsor',
            ]
        );
    }
}
