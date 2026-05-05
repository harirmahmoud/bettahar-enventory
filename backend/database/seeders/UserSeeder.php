<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Chef de Maintenance
        User::updateOrCreate(
            ['username' => 'chef'],
            [
                'nom' => 'Admin',
                'prenom' => 'Chef',
                'password' => Hash::make('password'),
                'role' => 'chef de maintenance',
            ]
        );

        // 2. Maintenance Planner
        User::updateOrCreate(
            ['username' => 'planner'],
            [
                'nom' => 'Planner',
                'prenom' => 'John',
                'password' => Hash::make('password'),
                'role' => 'maintenance planner',
            ]
        );

        // 3. Maintenancier
        User::updateOrCreate(
            ['username' => 'maintenancier'],
            [
                'nom' => 'Technicien',
                'prenom' => 'Marc',
                'password' => Hash::make('password'),
                'role' => 'maintenancier',
            ]
        );
    }
}
