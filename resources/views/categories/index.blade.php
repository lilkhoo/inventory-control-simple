@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 mb-0 fw-600">Kategori</h1>
        <p class="page-meta mb-0">
            @if(auth()->user()->is_admin_gudang)
                Kelola kategori produk
            @else
                Daftar kategori
            @endif
        </p>
    </div>
    @if(auth()->user()->is_admin_gudang)
    <button class="btn-accent" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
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
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Produk</th>
                            <th>Status</th>
                            <th style="width:90px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr>
                            <td class="fw-600">{{ $cat->name }}</td>
                            <td class="text-muted" style="font-size:13px">{{ $cat->description ?? '—' }}</td>
                            <td><span class="badge-pill gray">{{ $cat->products->count() }}</span></td>
                            <td>
                                @if($cat->is_active)
                                    <span class="badge-pill green">Aktif</span>
                                @else
                                    <span class="badge-pill gray">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-cell">
                                    @if(auth()->user()->is_admin_gudang)
                                    <button class="btn-icon-sm" onclick="editCat({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description ?? '') }}')" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm('Hapus kategori &quot;{{ $cat->name }}&quot;?')">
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
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-tag"></i>
                                    <div>Belum ada kategori. Tambahkan kategori pertama.</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($categories->hasPages())
            <div class="pagination-wrap">
                <div class="page-info">Menampilkan {{ $categories->total() }} kategori</div>
                {{ $categories->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Modal -->
@if(auth()->user()->is_admin_gudang)
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span style="color:var(--red)">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Elektronik">
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi kategori..."></textarea>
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
        <form method="POST" id="formEditCat" action="">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span style="color:var(--red)">*</span></label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="editDesc" class="form-control" rows="3"></textarea>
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
function editCat(id, name, desc) {
    document.getElementById('formEditCat').action = '/categories/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editDesc').value = desc;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endsection
