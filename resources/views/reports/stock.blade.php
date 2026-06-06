@extends('layouts.app')

@section('content')

<!-- Filter -->
<div class="card-box mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.stock') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
            <div>
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="from_date" class="form-control" style="width:160px" value="{{ $fromDate ?? '' }}">
            </div>
            <div>
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="to_date" class="form-control" style="width:160px" value="{{ $toDate ?? '' }}">
            </div>
            <button type="submit" class="btn-accent">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('reports.index') }}" class="btn-ghost">
                <i class="bi bi-x-circle"></i> Reset
            </a>
            <div style="margin-left:auto">
                <form method="GET" action="{{ route('reports.export') }}" style="display:inline;">
                    <input type="hidden" name="type" value="stock">
                    <input type="hidden" name="from_date" value="{{ $fromDate }}">
                    <input type="hidden" name="to_date" value="{{ $toDate }}">
                    <button type="submit" class="btn-ghost">
                        <i class="bi bi-download"></i> Export CSV
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>

<!-- Stock Report Table -->
<div class="card-box">
    <div class="card-head">
        <h2 class="card-head-title">Laporan Stok per Produk</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th>Brand</th>
                    <th>Stok Masuk</th>
                    <th>Stok Keluar</th>
                    <th>Stok Saat Ini</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventories as $inv)
                <tr>
                    <td>
                        <div class="product-name">{{ $inv->product->name }}</div>
                        <div class="product-sku">{{ $inv->product->unit }}</div>
                    </td>
                    <td class="page-meta">{{ $inv->product->sku }}</td>
                    <td>{{ $inv->product->category->name ?? '-' }}</td>
                    <td>{{ $inv->product->brand->name ?? '-' }}</td>
                    <td>
                        <span class="badge-pill green">{{ $inv->stock_in ?? 0 }}</span>
                    </td>
                    <td>
                        <span class="badge-pill red">{{ $inv->stock_out ?? 0 }}</span>
                    </td>
                    <td class="fw-600">
                        @if($inv->stock_current <= 0)
                            <span class="stock-out">{{ $inv->stock_current }}</span>
                        @elseif($inv->stock_current <= ($inv->product->min_stock ?? PHP_INT_MAX))
                            <span class="stock-low">{{ $inv->stock_current }}</span>
                        @else
                            <span class="stock-ok">{{ $inv->stock_current }}</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($inv->purchase_price ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($inv->selling_price ?? 0, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <div>Tidak ada data stok</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-foot">
        <div class="pagination-wrap">
            <span class="page-meta">Menampilkan {{ $inventories->firstItem() ?? 0 }}–{{ $inventories->lastItem() ?? 0 }} dari {{ $inventories->total() }} produk</span>
            {{ $inventories->links() }}
        </div>
    </div>
</div>
@endsection
