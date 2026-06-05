<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Elektronik', 'description' => 'Produk elektronik seperti smartphone, tablet, dan gadget'],
            ['name' => 'Komputer & Laptop', 'description' => 'Desktop, laptop, dan aksesoris komputer'],
            ['name' => 'Audio', 'description' => 'Headphone, earphone, speaker, dan audio equipment'],
            ['name' => 'Storage', 'description' => 'Flashdisk, harddisk eksternal, SSD, dan media penyimpanan'],
            ['name' => 'Aksesoris HP', 'description' => 'Case, charger, kabel, dan aksesoris mobile'],
            ['name' => 'Networking', 'description' => 'Router, switch, wifi extender, dan alat jaringan'],
            ['name' => 'Wearables', 'description' => 'Smartwatch, fitness tracker, dan wearable device'],
        ];

        foreach ($data as $item) {
            Category::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}