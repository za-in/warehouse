<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Supervisor Gudang',
            'email' => 'spv@metinca.com',
            'password' => Hash::make('12345678'),
            'role' => 'supervisor'
        ]);

        User::create([
            'name' => 'Foreman Gudang',
            'email' => 'foreman@metinca.com',
            'password' => Hash::make('12345678'),
            'role' => 'foreman'
        ]);

        User::create([
            'name' => 'Operator Gudang',
            'email' => 'operator@metinca.com',
            'password' => Hash::make('12345678'),
            'role' => 'operator'
        ]);

        User::create([
            'name' => 'Manager PPC',
            'email' => 'manager@metinca.com',
            'password' => Hash::make('12345678'),
            'role' => 'manager_ppc'
        ]);
    }
}