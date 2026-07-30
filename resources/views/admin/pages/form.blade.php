@extends('layouts.admin')

@section('title', 'Edit Halaman: ' . $label)

@section('content')

    <div class="nig-admin-card">
        <form method="POST" action="{{ route('admin.pages.update', $pageKey) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Eyebrow / Label Kecil</label>
                    <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $page->eyebrow) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sub Judul (opsional)</label>
                    <input type="text" name="subheading" class="form-control" value="{{ old('subheading', $page->subheading) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Judul Utama</label>
                    <input type="text" name="heading" class="form-control" value="{{ old('heading', $page->heading) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Isi / Deskripsi</label>
                    <textarea name="body" rows="6" class="form-control">{{ old('body', $page->body) }}</textarea>
                    <div class="form-text">Gunakan baris kosong untuk memisahkan paragraf (khusus halaman Perusahaan &amp; NIG Milkworks).</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Label Tombol (CTA)</label>
                    <input type="text" name="cta_label" class="form-control" value="{{ old('cta_label', $page->cta_label) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tautan Tombol (CTA)</label>
                    <input type="text" name="cta_url" class="form-control" value="{{ old('cta_url', $page->cta_url) }}">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan Perubahan</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>

@endsection
