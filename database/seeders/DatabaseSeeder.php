<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'tecnico@helpdesk.local'],
            [
                'name' => 'Técnico Admin',
                'password' => Hash::make('password'),
                'role' => 'agent',
            ]
        );

        User::updateOrCreate(
            ['email' => 'cliente@helpdesk.local'],
            [
                'name' => 'Cliente Teste',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );
    }
}
