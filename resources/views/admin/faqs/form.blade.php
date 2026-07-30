@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit FAQ' : 'FAQ Baru')

@section('content')

    <div class="nig-admin-card">
        <form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
            @csrf
            @if ($faq->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Pertanyaan</label>
                    <input type="text" name="question" class="form-control" value="{{ old('question', $faq->question) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Jawaban</label>
                    <textarea name="answer" rows="4" class="form-control" required>{{ old('answer', $faq->answer) }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order', $faq->order) }}" min="0">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $faq->exists ? $faq->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktif / Tampilkan</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan</button>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>

@endsection
