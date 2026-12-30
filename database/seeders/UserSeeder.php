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
        User::create([
            'name' => 'admin',
            'email' => 'admin@anaquel.test',
            'password' => Hash::make('password'),
        ])->forceFill(['is_admin' => true])->save();

        User::create([
            'name' => 'cliente',
            'email' => 'cliente@anaquel.test',
            'password' => Hash::make('password'),
        ]);
    }
}
