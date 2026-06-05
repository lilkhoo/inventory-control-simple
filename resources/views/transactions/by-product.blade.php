@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 mb-1">Riwayat: {{ $product->name }}</h1>
        <small class="text-muted">SKU: {{ $product->sku }}</small>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-box"></i></div>
            <div>
                <div class="stat-value">{{ $product->inventory->stock_current ?? 0 }} {{ $product->unit }}</div>
                <div class="stat-label">Stok Saat Ini</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-arrow-down-circle"></i></div>
            <div>
                <div class="stat-value">{{ $product->inventory->stock_in ?? 0 }}</div>
                <div class="stat-label">Total Masuk</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-arrow-up-circle"></i></div>
            <div>
                <div class="stat-value">{{ $product->inventory->stock_out ?? 0 }}</div>
                <div class="stat-label">Total Keluar</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Stok</th>
                    <th>Petugas</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>{{ $trx->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        @if($trx->type === 'stock_in')
                            <span class="badge badge-type badge-in"><i class="bi bi-arrow-down"></i> Masuk</span>
                        @elseif($trx->type === 'stock_out')
                            <span class="badge badge-type badge-out"><i class="bi bi-arrow-up"></i> Keluar</span>
                        @else
                            <span class="badge badge-type badge-adj"><i class="bi bi-arrow-repeat"></i> Penyesuaian</span>
                        @endif
                    </td>
                    <td>{{ $trx->quantity }} {{ $product->unit }}</td>
                    <td>{{ $trx->stock_before }} → {{ $trx->stock_after }}</td>
                    <td>{{ $trx->user->name ?? '—' }}</td>
                    <td>{{ $trx->note ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $transactions->links() }}</div>
</div>
@endsection
