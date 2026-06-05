<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Samsung'],
            ['name' => 'Apple'],
            ['name' => 'Xiaomi'],
            ['name' => 'Sony'],
            ['name' => 'Logitech'],
            ['name' => 'Anker'],
            ['name' => 'SanDisk'],
            ['name' => 'Seagate'],
            ['name' => 'TP-Link'],
            ['name' => 'JBL'],
            ['name' => 'Garmin'],
            ['name' => 'Kingston'],
        ];

        foreach ($data as $item) {
            Brand::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}