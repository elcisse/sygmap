<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@sygmap.local'],
            ['name' => 'Administrateur SYGMAP', 'password' => Hash::make('password')]
        );

        $admin->assignRole('Administrateur');
    }
}
