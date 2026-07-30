@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Produk Baru')

@section('content')

    <div class="nig-admin-card">
        <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($product->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Produk</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $product->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Visual</label>
                    <input type="file" name="icon" class="form-control" accept="image/*">
                    @if ($product->icon)
                        <img src="{{ $product->iconUrl() }}" class="mt-2 rounded" style="max-height:80px;">
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $product->category) }}" placeholder="Consumer Product / Bahan Baku / Private Label">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order', $product->order) }}" min="0">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $product->exists ? $product->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktif / Tampilkan</label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>

@endsection
