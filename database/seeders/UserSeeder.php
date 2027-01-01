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
        User::updateOrCreate(
            ['email' => 'admin@anaquel.test'],
            [
                'name' => 'admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ],
        );

        User::updateOrCreate(
            ['email' => 'cliente@anaquel.test'],
            [
                'name' => 'cliente',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
        );
    }
}
