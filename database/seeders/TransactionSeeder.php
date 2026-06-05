<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@stoqqy.id')->first();
        $products = Product::with('inventory')->get();

        foreach ($products as $product) {
            $inv = $product->inventory;
            $stock = 0;

            // stock_in transactions
            if ($inv->stock_in > 0) {
                $chunks = $this->splitIntoChunks($inv->stock_in, rand(2, 4));
                foreach ($chunks as $qty) {
                    $stock += $qty;
                    Transaction::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type' => 'stock_in',
                        'quantity' => $qty,
                        'stock_before' => $stock - $qty,
                        'stock_after' => $stock,
                        'reference' => 'PO-' . date('ymd') . strtoupper(substr(md5(rand()), 0, 4)),
                        'note' => 'Barang masuk dari supplier',
                        'created_at' => Carbon::now()->subDays(rand(1, 25))->subHours(rand(0, 12)),
                    ]);
                }
            }

            // stock_out transactions
            if ($inv->stock_out > 0) {
                $chunks = $this->splitIntoChunks($inv->stock_out, rand(1, 3));
                foreach ($chunks as $qty) {
                    $stock -= $qty;
                    Transaction::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type' => 'stock_out',
                        'quantity' => $qty,
                        'stock_before' => $stock + $qty,
                        'stock_after' => $stock,
                        'reference' => 'SO-' . date('ymd') . strtoupper(substr(md5(rand(1,999)), 0, 4)),
                        'note' => 'Penjualan kepada customer',
                        'created_at' => Carbon::now()->subDays(rand(0, 15))->subHours(rand(0, 12)),
                    ]);
                }
            }

            // adjustment transactions
            $adjCount = rand(1, 2);
            for ($i = 0; $i < $adjCount; $i++) {
                $adjQty = rand(-2, 2);
                if ($adjQty == 0) continue;
                $stock += $adjQty;
                Transaction::create([
                    'product_id' => $product->id,
                    'user_id' => $admin->id,
                    'type' => 'adjustment',
                    'quantity' => abs($adjQty),
                    'stock_before' => $stock - $adjQty,
                    'stock_after' => $stock,
                    'reference' => null,
                    'note' => 'Penyesuaian stok opname periodik',
                    'created_at' => Carbon::now()->subDays(rand(1, 10)),
                ]);
            }
        }
    }

    private function splitIntoChunks(int $total, int $count): array
    {
        if ($count <= 0 || $total <= 0) return [$total];
        $chunks = [];
        $remaining = $total;
        for ($i = 0; $i < $count - 1; $i++) {
            $max = max(1, $remaining - ($count - $i - 1));
            $chunks[] = rand(1, $max);
            $remaining -= end($chunks);
        }
        $chunks[] = $remaining;
        return $chunks;
    }
}