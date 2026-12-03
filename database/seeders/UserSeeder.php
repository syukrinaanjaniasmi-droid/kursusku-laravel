<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN: akses penuh (termasuk hapus kursus)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
            ]
        );

        // OPERATOR: akses terbatas (tidak boleh hapus kursus)
        User::updateOrCreate(
            ['email' => 'operator@gmail.com'],
            [
                'name'     => 'Operator',
                'password' => Hash::make('operator12345'),
                'role'     => 'operator',
            ]
        );
    }
}