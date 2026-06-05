<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@stoqqy.id')->first();

        $catElektronik = Category::where('name', 'Elektronik')->first()->id;
        $catKomputer = Category::where('name', 'Komputer & Laptop')->first()->id;
        $catAksesorisHP = Category::where('name', 'Aksesoris HP')->first()->id;
        $catAudio = Category::where('name', 'Audio')->first()->id;
        $catStorage = Category::where('name', 'Storage')->first()->id;

        $brandSamsung = Brand::where('name', 'Samsung')->first()->id;
        $brandApple = Brand::where('name', 'Apple')->first()->id;
        $brandXiaomi = Brand::where('name', 'Xiaomi')->first()->id;
        $brandSony = Brand::where('name', 'Sony')->first()->id;
        $brandLogitech = Brand::where('name', 'Logitech')->first()->id;
        $brandSanDisk = Brand::where('name', 'SanDisk')->first()->id;
        $brandSeagate = Brand::where('name', 'Seagate')->first()->id;
        $brandAnker = Brand::where('name', 'Anker')->first()->id;

        $products = [
            [
                'sku' => 'ELK-001',
                'name' => 'Samsung Galaxy Tab S9',
                'description' => 'Tablet premium dengan layar AMOLED 11 inch',
                'category_id' => $catElektronik,
                'brand_id' => $brandSamsung,
                'min_stock' => 5,
                'unit' => 'unit',
                'purchase_price' => 8500000,
                'selling_price' => 10500000,
            ],
            [
                'sku' => 'ELK-002',
                'name' => 'Xiaomi Redmi Note 13 Pro',
                'description' => 'Smartphone dengan kamera 200MP',
                'category_id' => $catElektronik,
                'brand_id' => $brandXiaomi,
                'min_stock' => 10,
                'unit' => 'unit',
                'purchase_price' => 3200000,
                'selling_price' => 3890000,
            ],
            [
                'sku' => 'ELK-003',
                'name' => 'Apple iPhone 15',
                'description' => 'Smartphone terbaru dari Apple dengan chip A16 Bionic',
                'category_id' => $catElektronik,
                'brand_id' => $brandApple,
                'min_stock' => 3,
                'unit' => 'unit',
                'purchase_price' => 14500000,
                'selling_price' => 16900000,
            ],
            [
                'sku' => 'KOM-001',
                'name' => 'Logitech MX Keys Mini',
                'description' => 'Keyboard wireless compact untuk produktivitas',
                'category_id' => $catKomputer,
                'brand_id' => $brandLogitech,
                'min_stock' => 8,
                'unit' => 'unit',
                'purchase_price' => 890000,
                'selling_price' => 1190000,
            ],
            [
                'sku' => 'KOM-002',
                'name' => 'Logitech MX Master 3S',
                'description' => 'Mouse wireless premium dengan scroll wheel elektromagnetik',
                'category_id' => $catKomputer,
                'brand_id' => $brandLogitech,
                'min_stock' => 5,
                'unit' => 'unit',
                'purchase_price' => 1350000,
                'selling_price' => 1790000,
            ],
            [
                'sku' => 'AUD-001',
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone noise-cancelling terbaik di kelasnya',
                'category_id' => $catAudio,
                'brand_id' => $brandSony,
                'min_stock' => 4,
                'unit' => 'unit',
                'purchase_price' => 3800000,
                'selling_price' => 4500000,
            ],
            [
                'sku' => 'AUD-002',
                'name' => 'Sony WF-C700N',
                'description' => 'Earbuds TWS dengan Active Noise Cancellation',
                'category_id' => $catAudio,
                'brand_id' => $brandSony,
                'min_stock' => 6,
                'unit' => 'unit',
                'purchase_price' => 1600000,
                'selling_price' => 2100000,
            ],
            [
                'sku' => 'STO-001',
                'name' => 'SanDisk Extreme 128GB',
                'description' => 'Flashdisk USB 3.2 dengan kecepatan tinggi',
                'category_id' => $catStorage,
                'brand_id' => $brandSanDisk,
                'min_stock' => 15,
                'unit' => 'pcs',
                'purchase_price' => 145000,
                'selling_price' => 215000,
            ],
            [
                'sku' => 'STO-002',
                'name' => 'Seagate Backup Plus 1TB',
                'description' => 'Hard disk eksternal 2.5 inch USB 3.0',
                'category_id' => $catStorage,
                'brand_id' => $brandSeagate,
                'min_stock' => 5,
                'unit' => 'unit',
                'purchase_price' => 580000,
                'selling_price' => 780000,
            ],
            [
                'sku' => 'AKS-001',
                'name' => 'Anker 321 PowerCore 20000mAh',
                'description' => 'Powerbank kapasitas besar dengan 2 port USB',
                'category_id' => $catAksesorisHP,
                'brand_id' => $brandAnker,
                'min_stock' => 10,
                'unit' => 'unit',
                'purchase_price' => 290000,
                'selling_price' => 420000,
            ],
        ];

        foreach ($products as $p) {
            $purchasePrice = $p['purchase_price'];
            $sellingPrice = $p['selling_price'];
            unset($p['purchase_price'], $p['selling_price']);

            $product = Product::firstOrCreate(['sku' => $p['sku']], $p);

            if ($product->wasRecentlyCreated) {
                $stockIn = rand(10, 30);
                $stockOut = rand(2, max(1, $stockIn - 3));

                Inventory::create([
                    'product_id' => $product->id,
                    'stock_in' => $stockIn,
                    'stock_out' => $stockOut,
                    'stock_current' => $stockIn - $stockOut,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                ]);

                if ($stockIn > 0) {
                    Transaction::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type' => 'stock_in',
                        'quantity' => $stockIn,
                        'stock_before' => 0,
                        'stock_after' => $stockIn,
                        'reference' => 'PO-INIT-' . date('Ymd'),
                        'note' => 'Stok awal dari supplier',
                    ]);
                }

                if ($stockOut > 0) {
                    Transaction::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type' => 'stock_out',
                        'quantity' => $stockOut,
                        'stock_before' => $stockIn,
                        'stock_after' => $stockIn - $stockOut,
                        'reference' => 'SO-INIT-' . date('Ymd'),
                        'note' => 'Penjualan awal',
                    ]);
                }
            }
        }
    }
}