<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'PT Distributor Elektronik Jaya',
                'phone' => '0215678901',
                'email' => 'sales@distrielektronik.co.id',
                'address' => 'Jl. Rawa Belong No. 45, Palmerah, Jakarta Barat',
            ],
            [
                'name' => 'CV Sukses Bersama',
                'phone' => '0241234567',
                'email' => 'marketing@suksesbersama.com',
                'address' => 'Jl. Pemuda No. 88, Semarang Tengah, Semarang',
            ],
            [
                'name' => 'UD Karya Utama',
                'phone' => '031234567',
                'email' => 'order@karyautama.sby',
                'address' => 'Jl. Kembang Jepun No. 12, Surabaya',
            ],
            [
                'name' => 'PT Indo Tech Supply',
                'phone' => '0221234567',
                'email' => 'sales@indotechsupply.co.id',
                'address' => 'Jl. Asia Afrika No. 112, Bandung',
            ],
            [
                'name' => 'CV Berkah Maju Bersama',
                'phone' => '0274556789',
                'email' => 'order@berkahmaju.com',
                'address' => 'Jl. Solo-Yogya Km. 7, Sleman, Yogyakarta',
            ],
        ];

        foreach ($data as $item) {
            Supplier::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}