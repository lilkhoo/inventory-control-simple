<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function stockIn(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($product, $validated) {
            $inventory = $product->inventory;

            $stockBefore = $inventory->stock_current;
            $stockAfter = $stockBefore + $validated['quantity'];

            $inventory->stock_in += $validated['quantity'];
            $inventory->stock_current = $stockAfter;
            $inventory->save();

            Transaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'stock_in',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference' => $validated['reference'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->back()->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function stockOut(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $inventory = $product->inventory;

        if ($inventory->stock_current < $validated['quantity']) {
            return redirect()->back()->with('error', 'Stok tidak cukup. Stok tersedia: ' . $inventory->stock_current);
        }

        DB::transaction(function () use ($product, $inventory, $validated) {
            $stockBefore = $inventory->stock_current;
            $stockAfter = $stockBefore - $validated['quantity'];

            $inventory->stock_out += $validated['quantity'];
            $inventory->stock_current = $stockAfter;
            $inventory->save();

            Transaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'stock_out',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference' => $validated['reference'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->back()->with('success', 'Stok keluar berhasil dicatat.');
    }

    public function adjust(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer',
            'note' => 'required|string|max:500',
        ]);

        if ($validated['quantity'] == 0) {
            return redirect()->back()->with('error', 'Jumlah penyesuaian tidak boleh 0.');
        }

        DB::transaction(function () use ($product, $validated) {
            $inventory = $product->inventory;
            $stockBefore = $inventory->stock_current;
            $stockAfter = $stockBefore + $validated['quantity'];

            if ($stockAfter < 0) {
                throw new \Exception('Stok tidak bisa kurang dari 0.');
            }

            $inventory->stock_current = $stockAfter;
            $inventory->save();

            Transaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'adjustment',
                'quantity' => abs($validated['quantity']),
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => $validated['note'],
            ]);
        });

        return redirect()->back()->with('success', 'Penyesuaian stok berhasil.');
    }
}
