<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Dashboard laporan - halaman utama untuk pemilik
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Summary stats
        $totalProducts = Product::count();
        $totalInventoryValue = Inventory::with('product')
            ->get()
            ->sum(function ($inv) {
                return $inv->stock_current * ($inv->purchase_price ?? 0);
            });
        $lowStockCount = Inventory::with('product')
            ->get()
            ->filter(fn ($inv) => $inv->stock_current <= ($inv->product->min_stock ?? PHP_INT_MAX))
            ->count();
        $totalStockIn = Transaction::inStock()
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('quantity');
        $totalStockOut = Transaction::outStock()
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('quantity');

        // Top 5 produk paling sering keluar
        $topOutProducts = Transaction::outStock()
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'product_name' => $item->product->name ?? 'Unknown',
                    'total_qty' => $item->total_qty,
                    'category' => $item->product->category->name ?? '-',
                ];
            });

        // Top 5 produk paling sering masuk
        $topInProducts = Transaction::inStock()
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'product_name' => $item->product->name ?? 'Unknown',
                    'total_qty' => $item->total_qty,
                    'supplier' => $item->product->supplier->name ?? '-',
                ];
            });

        // Perbandingan stock in vs out chart data
        $inMonthly = Transaction::inStock()
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(quantity) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->get();

        $outMonthly = Transaction::outStock()
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(quantity) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->get();

        $summary = [
            'total_products'    => $totalProducts,
            'total_stock_value' => $totalInventoryValue,
            'low_stock_count'   => $lowStockCount,
        ];

        return view('reports.index', compact(
            'summary',
            'totalStockIn',
            'totalStockOut',
            'topOutProducts',
            'topInProducts',
            'inMonthly',
            'outMonthly',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Laporan barang masuk (stock-in history)
     */
    public function stockInReport(Request $request)
    {
        $query = Transaction::inStock()->with(['product.category', 'product.supplier'])->orderByDesc('created_at');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->filled('supplier_id')) {
            $query->whereHas('product.supplier', function ($q) use ($request) {
                $q->where('suppliers.id', $request->supplier_id);
            });
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $transactions = $query->paginate(20)->withQueryString();

        // Stats
        $totalQty = Transaction::inStock();
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $totalQty->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }
        $totalQty = $totalQty->sum('quantity');

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        return view('reports.stock-in', compact('transactions', 'totalQty', 'startDate', 'endDate'));
    }

    /**
     * Laporan barang keluar (stock-out history)
     */
    public function stockOutReport(Request $request)
    {
        $query = Transaction::outStock()->with(['product.category', 'product.brand'])->orderByDesc('created_at');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $transactions = $query->paginate(20)->withQueryString();

        $totalQty = Transaction::outStock();
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $totalQty->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }
        $totalQty = $totalQty->sum('quantity');

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        return view('reports.stock-out', compact('transactions', 'totalQty', 'startDate', 'endDate'));
    }

    /**
     * Laporan stok produk (current inventory)
     */
    public function inventoryReport(Request $request)
    {
        $query = Inventory::with('product.category', 'product.supplier', 'product.brand');

        if ($request->filled('category_id')) {
            $query->whereHas('product.category', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        if ($request->filled('brand_id')) {
            $query->whereHas('product.brand', function ($q) use ($request) {
                $q->where('brands.id', $request->brand_id);
            });
        }

        $inventories = $query->orderByDesc('stock_current')->paginate(20);

        return view('reports.inventory', compact('inventories'));
    }

    /**
     * Laporan stok per produk (current stock status)
     */
    public function stockReport(Request $request)
    {
        $query = Inventory::with(['product.category', 'product.brand', 'product.supplier']);

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $fromDate = $request->from_date;
            $toDate = $request->to_date;
        } else {
            $fromDate = now()->startOfMonth()->format('Y-m-d');
            $toDate = now()->format('Y-m-d');
        }

        $inventories = $query->orderByDesc('stock_current')->paginate(20);

        return view('reports.stock', compact('inventories', 'fromDate', 'toDate'));
    }

    /**
     * Laporan per supplier
     */
    public function supplierReport(Request $request)
    {
        $suppliers = Supplier::with('products')->withCount('products')->get();

        // Filter per supplier
        if ($request->filled('supplier_id')) {
            $supplier = Supplier::with([
                'products' => function ($q) {
                    $q->with(['category', 'brand', 'inventory']);
                }
            ])->where('id', $request->supplier_id)->first();

            $suppliers = collect([$supplier]);
        }

        return view('reports.supplier', compact('suppliers'));
    }

    /**
     * Export laporan stock-in ke CSV
     */
    public function exportStockIn(Request $request)
    {
        $query = Transaction::inStock()
            ->select('created_at', 'product_id', 'quantity', 'note')
            ->with(['product:id,name', 'product.supplier:id,name'])
            ->orderByDesc('created_at');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $transactions = $query->get();

        $filename = 'laporan-barang-masuk-' . now()->format('Y-m-d') . '.csv';
        return $this->csvResponse($filename, $transactions, [
            'created_at' => 'Tanggal',
            'product.name' => 'Nama Produk',
            'product.supplier.name' => 'Supplier',
            'quantity' => 'Jumlah',
            'note' => 'Keterangan',
        ]);
    }

    /**
     * Export laporan stock-out ke CSV
     */
    public function exportStockOut(Request $request)
    {
        $query = Transaction::outStock()
            ->select('created_at', 'product_id', 'quantity', 'note')
            ->with(['product:id,name', 'product.category:id,name'])
            ->orderByDesc('created_at');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $transactions = $query->get();

        $filename = 'laporan-barang-keluar-' . now()->format('Y-m-d') . '.csv';
        return $this->csvResponse($filename, $transactions, [
            'created_at' => 'Tanggal',
            'product.name' => 'Nama Produk',
            'product.category.name' => 'Kategori',
            'quantity' => 'Jumlah',
            'note' => 'Keterangan',
        ]);
    }

    /**
     * Export laporan stok produk ke CSV
     */
    public function exportInventory()
    {
        $inventories = Inventory::with(['product:id,name,sku,unit,category,brand', 'product.supplier:id,name'])
            ->select('product_id', 'stock_current', 'purchase_price', 'selling_price')
            ->orderByDesc('stock_current')
            ->get();

        $filename = 'laporan-stok-produk-' . now()->format('Y-m-d') . '.csv';
        return $this->csvResponse($filename, $inventories, [
            'product.name' => 'Nama Produk',
            'product.sku' => 'SKU',
            'product.category.name' => 'Kategori',
            'product.brand.name' => 'Merek',
            'product.supplier.name' => 'Supplier',
            'stock_current' => 'Stok Saat Ini',
        ]);
    }

    /**
     * Helper: generate CSV response
     */
    private function csvResponse(string $filename, $data, array $columns): \Symfony\Component\HttpFoundation\Response
    {
        $callback = function () use ($data, $columns) {
            $file = fopen('php://output', 'w');

            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, array_values($columns));

            foreach ($data as $item) {
                $row = [];
                foreach ($columns as $key => $label) {
                    $value = $item;
                    foreach (explode('.', $key) as $nested) {
                        $value = $value->{$nested} ?? '';
                    }
                    $row[] = $value;
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export laporan stock per produk ke CSV
     */
    public function exportStock(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', now()->format('Y-m-d'));

        $products = Product::with(['category', 'brand', 'supplier', 'inventory'])
            ->orderBy('name')
            ->get();

        $filename = 'laporan-stok-produk-' . now()->format('Y-m-d') . '.csv';
        return $this->csvResponse($filename, $products, [
            'name' => 'Nama Produk',
            'sku' => 'SKU',
            'unit' => 'Satuan',
            'category.name' => 'Kategori',
            'brand.name' => 'Brand',
            'supplier.name' => 'Supplier',
            'inventory.stock_in' => 'Stok Masuk',
            'inventory.stock_out' => 'Stok Keluar',
            'inventory.stock_current' => 'Stok Saat Ini',
            'inventory.purchase_price' => 'Harga Beli',
            'inventory.selling_price' => 'Harga Jual',
        ]);
    }
}
