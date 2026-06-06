@extends('layouts.app')

@section('content')

<div class="card-box mb-4">
    <div class="card-body" style="padding: 24px;">
        <p class="text-muted" style="font-size:13px;">Informasi supplier aktif dan jumlah produk yang dikelola oleh setiap supplier.</p>
    </div>
</div>

<!-- Supplier Report Table -->
<div class="card-box">
    <div class="card-head">
        <h2 class="card-head-title">Laporan Supplier</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Email</th>
                    <th>Total Produk</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td>
                        <div class="product-name">{{ $supplier->name }}</div>
                        <div class="product-sku">{{ $supplier->address ?? '-' }}</div>
                    </td>
                    <td>{{ $supplier->phone ?? '-' }}</td>
                    <td>{{ $supplier->email ?? '-' }}</td>
                    <td>
                        <span class="badge-pill green">{{ $supplier->products->count() }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-truck"></i>
                            <div>Tidak ada data supplier</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card-box mt-4">
    <div class="card-foot">
        <form method="GET" action="{{ route('reports.export') }}" style="display:inline;">
            <input type="hidden" name="type" value="supplier">
            <button type="submit" class="btn-ghost">
                <i class="bi bi-download"></i> Export CSV Supplier
            </button>
        </form>
    </div>
</div>
@endsection
