{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.master')

@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-eye text-primary me-2"></i>
            Detail Kategori
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.index') }}">Kategori</a>
                </li>
                <li class="breadcrumb-item active">{{ $category->name }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Informasi Kategori</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-muted">Nama Kategori</label>
                <div class="form-control bg-light">{{ $category->name }}</div>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted">Slug</label>
                <div class="form-control bg-light">{{ $category->slug }}</div>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted">Status</label>
                <div>
                    <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted">Jumlah Produk</label>
                <div class="form-control bg-light">{{ $category->products_count }}</div>
            </div>
            <div class="col-12">
                <label class="form-label text-muted">Deskripsi</label>
                <div class="form-control bg-light" style="min-height:80px;">
                    {{ $category->description ?: '-' }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h6 class="mb-0">Produk dalam Kategori Ini</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.88rem;">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="px-4 py-3 border-0">Nama Produk</th>
                        <th class="py-3 border-0 text-end">Harga</th>
                        <th class="py-3 border-0 text-center">Stok</th>
                        <th class="py-3 border-0 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">{{ $product->name }}</td>
                            <td class="py-3 text-end">{{ $product->formatted_price }}</td>
                            <td class="py-3 text-center">{{ $product->stock }}</td>
                            <td class="py-3 text-center">
                                <span class="badge bg-{{ $product->status->color() }}">
                                    {{ $product->status->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Belum ada produk dalam kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($products->hasPages())
        <div class="card-footer bg-white d-flex justify-content-end">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
