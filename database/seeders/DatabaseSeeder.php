<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default admin user
        User::create([
            'name'     => 'Abdi Dzil Ikram',
            'email'    => 'admin@kawasaki.com',
            'password' => Hash::make('password123'),
        ]);

        $this->call(MotorSeeder::class);
    }
}
