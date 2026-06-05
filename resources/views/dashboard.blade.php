@extends('layouts.app')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-box"></i></div>
            <div>
                <div class="stat-value">{{ number_format($totalProducts) }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
            <div>
                <div class="stat-value">{{ number_format($lowStockCount) }}</div>
                <div class="stat-label">Stok Rendah</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-wallet2"></i></div>
            <div>
                <div class="stat-value" style="font-size:20px">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</div>
                <div class="stat-label">Nilai Stok Total</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="bi bi-slash-circle"></i></div>
            <div>
                <div class="stat-value">{{ number_format($outOfStock) }}</div>
                <div class="stat-label">Habis Terjual</div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-arrow-down-circle"></i></div>
            <div>
                <div class="stat-value">{{ number_format($monthlyIn) }}</div>
                <div class="stat-label">Barang Masuk (Bulan Ini)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-arrow-up-circle"></i></div>
            <div>
                <div class="stat-value">{{ number_format($monthlyOut) }}</div>
                <div class="stat-label">Barang Keluar (Bulan Ini)</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Transactions -->
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-head">
                <h2 class="card-head-title">Riwayat Transaksi</h2>
                <a href="{{ route('transactions.index') }}" class="btn-ghost" style="font-size:12px; padding: 5px 12px;">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $trx)
                        <tr>
                            <td class="page-meta">{{ $trx->created_at->format('d M Y') }}<br><span style="font-size:11px">{{ $trx->created_at->format('H:i') }}</span></td>
                            <td>
                                <div class="product-name">{{ $trx->product->name }}</div>
                                <div class="product-sku">{{ $trx->product->sku }}</div>
                            </td>
                            <td>
                                @if($trx->type === 'stock_in')
                                    <span class="type-pill in"><i class="bi bi-arrow-down"></i> Masuk</span>
                                @elseif($trx->type === 'stock_out')
                                    <span class="type-pill out"><i class="bi bi-arrow-up"></i> Keluar</span>
                                @else
                                    <span class="type-pill adj"><i class="bi bi-shuffle"></i> Penyesuaian</span>
                                @endif
                            </td>
                            <td class="fw-600">{{ $trx->quantity }} {{ $trx->product->unit }}</td>
                            <td class="page-meta">{{ $trx->stock_before }} → {{ $trx->stock_after }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <div>Belum ada transaksi</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-head">
                <h2 class="card-head-title">Produk Stok Terbanyak</h2>
            </div>
            <div>
                @forelse($topProducts as $inv)
                <div style="display:flex; align-items:center; padding: 13px 20px; border-bottom: 1px solid var(--border);">
                    <div style="width:32px; height:32px; border-radius:8px; background:var(--accent-light); display:flex; align-items:center; justify-content:center; margin-right:12px; flex-shrink:0;">
                        <i class="bi bi-box" style="color:var(--accent); font-size:14px"></i>
                    </div>
                    <div style="flex:1; min-width:0;">
                        <div class="product-name" style="font-size:13px">{{ $inv->product->name }}</div>
                        <div class="page-meta">{{ $inv->product->category->name ?? 'Tanpa Kategori' }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="fw-600" style="font-size:14px">{{ $inv->stock_current }} {{ $inv->product->unit }}</div>
                        @if($inv->stock_current == 0)
                            <div class="stock-out fs-sm">Habis</div>
                        @elseif($inv->stock_current <= $inv->product->min_stock)
                            <div class="stock-low fs-sm">Rendah</div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-box"></i>
                    <div>Belum ada data produk</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
