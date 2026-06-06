@extends('layouts.app')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-box"></i></div>
            <div>
                <div class="stat-value">{{ number_format($summary['total_products']) }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-wallet2"></i></div>
            <div>
                <div class="stat-value" style="font-size:20px">Rp {{ number_format($summary['total_stock_value'], 0, ',', '.') }}</div>
                <div class="stat-label">Nilai Stok Total</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="bi bi-exclamation-triangle"></i></div>
            <div>
                <div class="stat-value">{{ number_format($summary['low_stock_count']) }}</div>
                <div class="stat-label">Stok Rendah</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-box">
            <div class="card-head">
                <h2 class="card-head-title">Laporan Stok</h2>
            </div>
            <div style="padding: 24px;">
                <p class="text-muted mb-3" style="font-size:13px;">Lihat status stok semua produk: stok masuk, stok keluar, stok saat ini, harga beli dan jual.</p>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('reports.stock', request()->only('from_date', 'to_date')) }}" class="btn-accent">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                    <form method="GET" action="{{ route('reports.export') }}" style="display:inline;">
                        <input type="hidden" name="type" value="stock">
                        @foreach(request()->only('from_date', 'to_date') as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <button type="submit" class="btn-ghost">
                            <i class="bi bi-download"></i> Export CSV
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-box">
            <div class="card-head">
                <h2 class="card-head-title">Laporan Transaksi</h2>
            </div>
            <div style="padding: 24px;">
                <p class="text-muted mb-3" style="font-size:13px;">Riwayat semua transaksi barang masuk dan keluar dalam periode tertentu.</p>
                <form method="GET" action="{{ route('reports.stock') }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:flex-end;">
                    <div>
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="from_date" class="form-control" style="width:150px" value="{{ request('from_date') }}">
                    </div>
                    <div>
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="to_date" class="form-control" style="width:150px" value="{{ request('to_date') }}">
                    </div>
                    <button type="submit" class="btn-accent">
                        <i class="bi bi-search"></i> Filter
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card-box">
            <div class="card-head">
                <h2 class="card-head-title">Laporan Supplier</h2>
            </div>
            <div style="padding: 24px;">
                <p class="text-muted mb-3" style="font-size:13px;">Informasi supplier aktif dan jumlah produk yang dikelola.</p>
                <a href="{{ route('reports.supplier') }}" class="btn-accent">
                    <i class="bi bi-eye"></i> Lihat Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
