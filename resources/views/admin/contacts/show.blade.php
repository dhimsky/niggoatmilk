@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')

    <div class="nig-admin-card" style="max-width: 700px;">
        <dl class="row mb-0">
            <dt class="col-sm-3 text-muted">Nama</dt>
            <dd class="col-sm-9">{{ $contact->name }}</dd>

            <dt class="col-sm-3 text-muted">Email</dt>
            <dd class="col-sm-9"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></dd>

            <dt class="col-sm-3 text-muted">WhatsApp</dt>
            <dd class="col-sm-9">{{ $contact->phone ?: '-' }}</dd>

            <dt class="col-sm-3 text-muted">Produk Diminati</dt>
            <dd class="col-sm-9">{{ $contact->product_interest ?: '-' }}</dd>

            <dt class="col-sm-3 text-muted">Tanggal</dt>
            <dd class="col-sm-9">{{ $contact->created_at->format('d M Y H:i') }}</dd>

            <dt class="col-sm-3 text-muted">Pesan</dt>
            <dd class="col-sm-9">{{ $contact->message }}</dd>
        </dl>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary rounded-pill px-4">← Kembali</a>
    </div>

@endsection
