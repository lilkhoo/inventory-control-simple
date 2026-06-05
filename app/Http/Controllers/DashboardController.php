<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStockCount = Inventory::join('products', 'products.id', '=', 'inventory.product_id')
            ->whereColumn('inventory.stock_current', '<=', 'products.min_stock')
            ->count();

        $totalStockValue = Inventory::sum(DB::raw('stock_current * purchase_price'));

        $recentTransactions = Transaction::with(['product', 'user'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $outOfStock = Inventory::where('stock_current', 0)
            ->with('product')
            ->count();

        $monthlyIn = Transaction::where('type', 'stock_in')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');

        $monthlyOut = Transaction::where('type', 'stock_out')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');

        $topProducts = Inventory::with('product.category')
            ->orderByDesc('stock_current')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts', 'lowStockCount', 'totalStockValue',
            'recentTransactions', 'outOfStock', 'monthlyIn', 'monthlyOut', 'topProducts'
        ));
    }
}
