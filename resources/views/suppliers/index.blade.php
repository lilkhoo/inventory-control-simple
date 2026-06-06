@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 mb-0 fw-600">Supplier</h1>
        <p class="page-meta mb-0">
            @if(auth()->user()->is_admin_gudang)
                Kelola data supplier /vendor
            @else
                Daftar supplier
            @endif
        </p>
    </div>
    @if(auth()->user()->is_admin_gudang)
    <button class="btn-accent" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-lg"></i> Tambah Supplier
    </button>
    @endif
</div>

<div class="card-box mb-4">
    <div class="card-head" style="padding:14px 20px;">
        <div class="page-meta">{{ $suppliers->total() }} supplier</div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Supplier</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Produk</th>
                    <th style="width:80px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $sup)
                <tr>
                    <td>
                        <div class="product-name">{{ $sup->name }}</div>
                        @if($sup->description)
                            <div class="page-meta">{{ Str::limit($sup->description, 50) }}</div>
                        @endif
                    </td>
                    <td class="page-meta">{{ $sup->phone ?? '—' }}</td>
                    <td class="page-meta">{{ $sup->email ?? '—' }}</td>
                    <td class="page-meta" style="max-width:180px;">{{ Str::limit($sup->address, 40) }}</td>
                    <td><span class="badge-pill purple">{{ $sup->products->count() }}</span></td>
                    <td>
                        <div class="action-cell">
                            @if(auth()->user()->is_admin_gudang)
                            <button class="btn-icon-sm" onclick="editSupplier({{ $sup->id }})" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('suppliers.destroy', $sup) }}" class="d-inline" onsubmit="return confirm('Hapus supplier {{ addslashes($sup->name) }}?')">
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
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-truck"></i>
                            <div>Belum ada supplier. Tambahkan supplier pertama.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
    <div class="pagination-wrap">
        <div class="page-info">Menampilkan {{ $suppliers->firstItem() }}–{{ $suppliers->lastItem() }} dari {{ $suppliers->total() }}</div>
        {{ $suppliers->links() }}
    </div>
    @endif
</div>

<!-- Add Supplier Modal -->
@if(auth()->user()->is_admin_gudang)
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Supplier Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier <span style="color:var(--red)">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: PT Maju Bersama">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" placeholder="Contoh: 021-123456">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Contoh: supplier@email.com">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap supplier"></textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Deskripsi / Catatan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Catatan tambahan tentang supplier"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Simpan Supplier</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Edit Supplier Modal -->
@if(auth()->user()->is_admin_gudang)
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="formEdit" action="">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier <span style="color:var(--red)">*</span></label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" id="editPhone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="editEmail" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" id="editAddress" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Deskripsi / Catatan</label>
                        <textarea name="description" id="editDescription" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Update Supplier</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<script>
const suppliersData = @json($suppliersData);

function editSupplier(id) {
    const s = suppliersData.find(x => x.id === id);
    if (!s) return;
    document.getElementById('formEdit').action = '/suppliers/' + id;
    document.getElementById('editName').value = s.name || '';
    document.getElementById('editPhone').value = s.phone || '';
    document.getElementById('editEmail').value = s.email || '';
    document.getElementById('editAddress').value = s.address || '';
    document.getElementById('editDescription').value = s.description || '';
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endsection
