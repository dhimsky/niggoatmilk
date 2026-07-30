@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Artikel' : 'Artikel Baru')

@section('content')

    <div class="nig-admin-card">
        <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($post->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $post->category) }}" placeholder="Mis. Manufacturing, Goat Milk...">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Slug (opsional, otomatis dari judul jika kosong)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Terbit</label>
                    <input type="date" name="published_at" class="form-control" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" rows="2" class="form-control" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Isi Artikel</label>
                    <textarea name="content" rows="10" class="form-control" required>{{ old('content', $post->content) }}</textarea>
                    <div class="form-text">Pisahkan paragraf dengan baris baru.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gambar Sampul</label>
                    <input type="file" name="cover_image" class="form-control" accept="image/*">
                    @if ($post->cover_image)
                        <img src="{{ $post->coverImageUrl() }}" class="mt-2 rounded" style="max-height:80px;">
                    @endif
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_published" id="is_published" class="form-check-input" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_published">Publikasikan artikel ini</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>

@endsection
