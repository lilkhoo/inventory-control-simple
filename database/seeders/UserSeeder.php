<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Gudang
        $user = User::where('email', 'admin@stoqqy.id')->first();
        User::updateOrCreate(
            ['email' => 'admin@stoqqy.id'],
            $user ? [
                'name' => $user->name ?? 'Administrator',
                'password' => bcrypt('password'),
                'role' => 'admin_gudang',
            ] : [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
                'role' => 'admin_gudang',
            ]
        );

        // Pemilik
        $user = User::where('email', 'eko@stoqqy.id')->first();
        User::updateOrCreate(
            ['email' => 'eko@stoqqy.id'],
            $user ? [
                'name' => $user->name ?? 'Eko Prasetyo',
                'password' => bcrypt('password'),
                'role' => 'pemilik',
            ] : [
                'name' => 'Eko Prasetyo',
                'password' => bcrypt('password'),
                'role' => 'pemilik',
            ]
        );

        // Karyawan
        $user = User::where('email', 'karyawan@stoqqy.id')->first();
        User::updateOrCreate(
            ['email' => 'karyawan@stoqqy.id'],
            $user ? [
                'name' => $user->name ?? 'Karyawan',
                'password' => bcrypt('password'),
                'role' => 'karyawan',
            ] : [
                'name' => 'Karyawan',
                'password' => bcrypt('password'),
                'role' => 'karyawan',
            ]
        );
    }
}
