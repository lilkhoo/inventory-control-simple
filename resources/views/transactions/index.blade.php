@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 mb-0 fw-600">Transaksi</h1>
        <p class="page-meta mb-0">Riwayat stok masuk, keluar, dan penyesuaian</p>
    </div>
</div>

<div class="card-box mb-4">
    <div class="card-head" style="padding:14px 20px;">
        <form method="GET" action="{{ route('transactions.index') }}" class="filter-bar" style="flex-wrap:wrap;">
            <select name="type" class="form-select" style="width:160px" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="stock_in" {{ request('type') == 'stock_in' ? 'selected' : '' }}>Stok Masuk</option>
                <option value="stock_out" {{ request('type') == 'stock_out' ? 'selected' : '' }}>Stok Keluar</option>
                <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
            </select>
            <select name="product_id" class="form-select" style="width:200px" onchange="this.form.submit()">
                <option value="">Semua Produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
            <div class="search-box">
                <i class="bi bi-calendar3 text-muted" style="font-size:13px"></i>
                <input type="date" name="from" value="{{ request('from') }}" style="width:140px" onchange="this.form.submit()">
            </div>
            <span class="text-muted" style="font-size:13px">s/d</span>
            <div class="search-box">
                <i class="bi bi-calendar3 text-muted" style="font-size:13px"></i>
                <input type="date" name="to" value="{{ request('to') }}" style="width:140px" onchange="this.form.submit()">
            </div>
        </form>
        <a href="{{ route('transactions.index') }}" class="btn-ghost" style="font-size:12px; padding:5px 12px; {{ request()->hasAny(['type','product_id','from','to']) ? '' : 'display:none' }}" id="resetFilter">
            <i class="bi bi-x-lg"></i> Reset
        </a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Petugas</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>
                        <div class="fw-500">{{ $trx->created_at->format('d M Y') }}</div>
                        <div class="page-meta">{{ $trx->created_at->format('H:i') }} WIB</div>
                    </td>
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
                    <td class="page-meta">{{ $trx->stock_before }}</td>
                    <td class="page-meta">{{ $trx->stock_after }}</td>
                    <td class="page-meta">{{ $trx->user->name ?? '—' }}</td>
                    <td class="page-meta" style="max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $trx->note ?? '' }}">
                        {{ $trx->note ?? '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <div>Belum ada transaksi yang sesuai filter</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="pagination-wrap">
        <div class="page-info">Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }}</div>
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection