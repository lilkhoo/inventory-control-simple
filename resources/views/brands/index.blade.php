@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 mb-0 fw-600">Brand</h1>
        <p class="page-meta mb-0">
            @if(auth()->user()->is_admin_gudang)
                Kelola brand / merek produk
            @else
                Daftar brand
            @endif
        </p>
    </div>
    @if(auth()->user()->is_admin_gudang)
    <button class="btn-accent" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-lg"></i> Tambah Brand
    </button>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Brand</th>
                            <th>Jumlah Produk</th>
                            <th>Status</th>
                            <th style="width:90px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($brands as $brand)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:32px; height:32px; border-radius:8px; background:var(--purple-bg); display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-award" style="color:var(--purple); font-size:14px"></i>
                                    </div>
                                    <span class="fw-600">{{ $brand->name }}</span>
                                </div>
                            </td>
                            <td><span class="badge-pill gray">{{ $brand->products->count() }}</span></td>
                            <td>
                                @if($brand->is_active)
                                    <span class="badge-pill green">Aktif</span>
                                @else
                                    <span class="badge-pill gray">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-cell">
                                    @if(auth()->user()->is_admin_gudang)
                                    <button class="btn-icon-sm" onclick="editBrand({{ $brand->id }}, '{{ addslashes($brand->name) }}')" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('brands.destroy', $brand) }}" class="d-inline" onsubmit="return confirm('Hapus brand &quot;{{ $brand->name }}&quot;?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon-sm danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @else
                                    <span class="page-meta" style="color:#cbd5e1;">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-award"></i>
                                    <div>Belum ada brand. Tambahkan brand pertama.</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($brands->hasPages())
            <div class="pagination-wrap">
                <div class="page-info">Menampilkan {{ $brands->total() }} brand</div>
                {{ $brands->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Modal -->
@if(auth()->user()->is_admin_gudang)
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('brands.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Brand</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <label class="form-label">Nama Brand <span style="color:var(--red)">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Samsung, Apple, Sony...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Edit Modal -->
@if(auth()->user()->is_admin_gudang)
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="formEditBrand" action="">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Brand</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <label class="form-label">Nama Brand <span style="color:var(--red)">*</span></label>
                        <input type="text" name="name" id="editNameBrand" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<script>
function editBrand(id, name) {
    document.getElementById('formEditBrand').action = '/brands/' + id;
    document.getElementById('editNameBrand').value = name;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endsection
