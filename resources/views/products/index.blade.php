@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 mb-0 fw-600">Produk</h1>
        <p class="page-meta mb-0">
            @if(auth()->user()->isAdminGudang())
                Kelola daftar produk dan inventori
            @elseif(auth()->user()->isPemilik())
                Daftar seluruh produk
            @else
                Daftar produk (hanya lihat)
            @endif
        </p>
    </div>
    @if(auth()->user()->isAdminGudang())
    <button class="btn-accent" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </button>
    @endif
</div>

<div class="card-box mb-4">
    <div class="card-head" style="padding:14px 20px;">
        <div class="filter-bar">
            <form method="GET" action="{{ route('products.index') }}" class="filter-bar">
                <div class="search-box">
                    <i class="bi bi-search text-muted" style="font-size:13px"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau SKU...">
                </div>
                <select name="category" class="form-select" style="width:180px" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="page-meta">{{ $products->total() }} produk</div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th>Brand</th>
                    <th>Stok</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th style="width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>
                        <div class="product-name">{{ $p->name }}</div>
                        <div class="page-meta">Min: {{ $p->min_stock }} {{ $p->unit }}</div>
                    </td>
                    <td class="product-sku">{{ $p->sku }}</td>
                    <td><span class="badge-pill gray">{{ $p->category->name ?? '-' }}</span></td>
                    <td>
                        @if($p->brand)
                            <span class="badge-pill purple">{{ $p->brand->name }}</span>
                        @else
                            <span class="page-meta">-</span>
                        @endif
                    </td>
                    <td>
                        @php $stock = $p->inventory->stock_current ?? 0; @endphp
                        @if($stock == 0)
                            <span class="stock-out">{{ $stock }} {{ $p->unit }}</span>
                        @elseif($stock <= $p->min_stock)
                            <span class="stock-low">{{ $stock }} {{ $p->unit }}</span>
                        @else
                            <span class="stock-ok">{{ $stock }} {{ $p->unit }}</span>
                        @endif
                    </td>
                    <td class="price">Rp {{ number_format($p->inventory->purchase_price ?? 0, 0, ',', '.') }}</td>
                    <td class="price">Rp {{ number_format($p->inventory->selling_price ?? 0, 0, ',', '.') }}</td>
                    <td>
                        <div class="action-cell">
                            @if(auth()->user()->isAdminGudang())
                            <button class="btn-icon-sm" onclick="openStockModal({{ $p->id }}, '{{ addslashes($p->name) }}')" title="Operasi Stok">
                                <i class="bi bi-arrow-repeat"></i>
                            </button>
                            <button class="btn-icon-sm" onclick="editProduct({{ $p->id }})" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon-sm danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @else
                            <span class="page-meta" style="color:#cbd5e1;">—</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-box"></i>
                            <div>Belum ada produk. Tambahkan produk pertama.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="pagination-wrap">
        <div class="page-info">Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }}</div>
        {{ $products->links() }}
    </div>
    @endif
</div>

<!-- Stock Modal -->
@if(auth()->user()->isAdminGudang())
<div class="modal fade" id="modalStock" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stockModalTitle">Operasi Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalStockBody"></div>
        </div>
    </div>
</div>
@endif

<!-- Add Product Modal -->
@if(auth()->user()->isAdminGudang())
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Produk <span style="color:var(--red)">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Laptop Asus VivoBook">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SKU <span style="color:var(--red)">*</span></label>
                            <input type="text" name="sku" class="form-control" required placeholder="Contoh: SKU-001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span style="color:var(--red)">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-select">
                                <option value="">Pilih Brand</option>
                                @foreach($brands as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">Pilih Supplier</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Beli <span style="color:var(--red)">*</span></label>
                            <input type="number" name="purchase_price" class="form-control" required min="0" step="0.01" placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Jual <span style="color:var(--red)">*</span></label>
                            <input type="number" name="selling_price" class="form-control" required min="0" step="0.01" placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min. Stok <span style="color:var(--red)">*</span></label>
                            <input type="number" name="min_stock" class="form-control" required min="0" value="5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit <span style="color:var(--red)">*</span></label>
                            <input type="text" name="unit" class="form-control" required value="pcs" placeholder="pcs, kg, liter...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" class="form-control" placeholder="Opsional">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi produk..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Simpan Produk</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Edit Product Modal -->
@if(auth()->user()->isAdminGudang())
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="formEdit" action="">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editModalBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Update Produk</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<script>
const productData = @json($products->items());
const categoriesData = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->values());
const brandsData = @json($brands->map(fn($b) => ['id' => $b->id, 'name' => $b->name])->values());

function openStockModal(productId, productName) {
    document.getElementById('stockModalTitle').textContent = 'Operasi Stok — ' + productName;
    document.getElementById('modalStockBody').innerHTML = `
        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; margin-bottom:16px;">
            <button class="btn-ghost" onclick="showStockForm('in', ${productId})" style="flex-direction:column; padding:16px;">
                <i class="bi bi-arrow-down-circle" style="font-size:24px; color:var(--green)"></i>
                <span style="font-weight:600; margin-top:6px;">Stok Masuk</span>
                <small class="page-meta">Tambah barang</small>
            </button>
            <button class="btn-ghost" onclick="showStockForm('out', ${productId})" style="flex-direction:column; padding:16px;">
                <i class="bi bi-arrow-up-circle" style="font-size:24px; color:var(--red)"></i>
                <span style="font-weight:600; margin-top:6px;">Stok Keluar</span>
                <small class="page-meta">Kurangi barang</small>
            </button>
            <button class="btn-ghost" onclick="showStockForm('adjust', ${productId})" style="flex-direction:column; padding:16px;">
                <i class="bi bi-shuffle" style="font-size:24px; color:var(--accent)"></i>
                <span style="font-weight:600; margin-top:6px;">Penyesuaian</span>
                <small class="page-meta">Koreksi stok</small>
            </button>
        </div>
        <div id="stockFormArea"></div>
    `;
    new bootstrap.Modal(document.getElementById('modalStock')).show();
}

function showStockForm(type, productId) {
    const action = type === 'in' ? '/stock-in' : type === 'out' ? '/stock-out' : '/adjust';
    const title = type === 'in' ? 'Stok Masuk' : type === 'out' ? 'Stok Keluar' : 'Penyesuaian Stok';
    const icon = type === 'in' ? 'arrow-down-circle' : type === 'out' ? 'arrow-up-circle' : 'shuffle';
    const color = type === 'in' ? 'var(--green)' : type === 'out' ? 'var(--red)' : 'var(--accent)';
    const qtyLabel = type === 'adjust' ? 'Jumlah Penyesuaian (negatif = kurang, positif = lebih)' : 'Jumlah';
    const qtyPlaceholder = type === 'adjust' ? 'Contoh: -5 atau 10' : 'Contoh: 50';

    document.getElementById('stockFormArea').innerHTML = `
        <hr class="divider">
        <form method="POST" action="/products/${productId}${action}">
            @csrf
            <h6 style="display:flex; align-items:center; gap:8px; margin-bottom:14px;">
                <i class="bi bi-${icon}" style="color:${color}"></i> ${title}
            </h6>
            <div class="mb-3">
                <label class="form-label">${qtyLabel}</label>
                <input type="number" name="quantity" class="form-control" required min="${type === 'out' ? 1 : ''}" placeholder="${qtyPlaceholder}">
            </div>
            ${type !== 'adjust' ? `
            <div class="mb-3">
                <label class="form-label">Referensi</label>
                <input type="text" name="reference" class="form-control" placeholder="Contoh: PO-2024-001">
            </div>` : ''}
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="note" class="form-control" rows="2" placeholder="Opsional..."></textarea>
            </div>
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" class="btn-ghost" onclick="document.getElementById('stockFormArea').innerHTML=''">Batal</button>
                <button type="submit" class="btn-accent">Simpan</button>
            </div>
        </form>
    `;
}

function editProduct(id) {
    const p = productData.find(x => x.id === id);
    if (!p) return;
    document.getElementById('formEdit').action = '/products/' + id;
    document.getElementById('editModalBody').innerHTML = `
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" class="form-control" value="${escHtml(p.name)}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" class="form-control" value="${escHtml(p.sku)}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    ${categoriesData.map(c => `<option value="${c.id}" ${p.category_id == c.id ? 'selected' : ''}>${escHtml(c.name)}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Brand</label>
                <select name="brand_id" class="form-select">
                    <option value="">Pilih Brand</option>
                    ${brandsData.map(b => `<option value="${b.id}" ${p.brand_id == b.id ? 'selected' : ''}>${escHtml(b.name)}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Min. Stok</label>
                <input type="number" name="min_stock" class="form-control" value="${p.min_stock}" required min="0">
            </div>
            <div class="col-md-4">
                <label class="form-label">Unit</label>
                <input type="text" name="unit" class="form-control" value="${escHtml(p.unit)}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Barcode</label>
                <input type="text" name="barcode" class="form-control" value="${escHtml(p.barcode || '')}">
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="2">${escHtml(p.description || '')}</textarea>
            </div>
        </div>
    `;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}
</script>
@endsection
