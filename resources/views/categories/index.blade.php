{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.master')

@section('title', 'Daftar Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-tags text-primary me-2"></i>
            Daftar Kategori
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Kategori
    </a>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <form method="GET" action="{{ route('categories.index') }}" class="row g-2">
            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama kategori..."
                    value="{{ request('search') }}"
                >
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Kategori --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.88rem;">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="px-4 py-3 border-0">#</th>
                        <th class="py-3 border-0">Nama Kategori</th>
                        <th class="py-3 border-0">Slug</th>
                        <th class="py-3 border-0">Deskripsi</th>
                        <th class="py-3 border-0 text-center">Jumlah Produk</th>
                        <th class="py-3 border-0 text-center">Status</th>
                        <th class="py-3 border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-4 py-3 text-muted">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>
                            <td class="py-3 fw-semibold">
                                {{ $category->name }}
                            </td>
                            <td class="py-3 text-muted">
                                {{ $category->slug }}
                            </td>
                            <td class="py-3 text-muted">
                                {{ Str::limit($category->description, 50) ?: '-' }}
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge bg-light text-dark border">
                                    {{ $category->products_count }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a
                                        href="{{ route('categories.show', $category) }}"
                                        class="btn btn-sm btn-outline-info"
                                        title="Detail"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a
                                        href="{{ route('categories.edit', $category) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ addslashes($category->name) }}"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                <div class="fw-semibold">Tidak ada kategori ditemukan</div>
                                @if (request('search'))
                                    <div class="small mt-1">
                                        Tidak ada hasil untuk "<strong>{{ request('search') }}</strong>"
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($categories->hasPages())
        <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3 px-4">
            <div class="text-muted small">
                Menampilkan
                <strong>{{ $categories->firstItem() }}</strong>
                –
                <strong>{{ $categories->lastItem() }}</strong>
                dari
                <strong>{{ $categories->total() }}</strong>
                kategori
            </div>
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus (dipakai bersama untuk semua baris) --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus kategori
                <strong id="deleteCategoryName"></strong>?
                Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <form id="deleteCategoryForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Isi modal hapus secara dinamis berdasarkan tombol yang diklik
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const categoryId = button.getAttribute('data-id');
        const categoryName = button.getAttribute('data-name');

        document.getElementById('deleteCategoryName').textContent = categoryName;
        document.getElementById('deleteCategoryForm').action = `{{ url('categories') }}/${categoryId}`;
    });
</script>
@endpush
