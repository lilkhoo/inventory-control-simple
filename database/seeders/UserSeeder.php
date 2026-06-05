<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@stoqqy.id'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'eko@stoqqy.id'],
            [
                'name' => 'Eko Prasetyo',
                'password' => bcrypt('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@stoqqy.id'],
            [
                'name' => 'Dewi Lestari',
                'password' => bcrypt('password'),
            ]
        );
    }
}