@extends('layouts.admin')

@section('title', 'Ringkasan')

@section('content')

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="nig-stat-card">
                <div class="value">{{ $stats['posts'] }}</div>
                <div class="label">Total Artikel</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="nig-stat-card">
                <div class="value">{{ $stats['published_posts'] }}</div>
                <div class="label">Artikel Terbit</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="nig-stat-card">
                <div class="value">{{ $stats['products'] }}</div>
                <div class="label">Produk</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="nig-stat-card">
                <div class="value">{{ $stats['faqs'] }}</div>
                <div class="label">FAQ</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="nig-stat-card">
                <div class="value">{{ $stats['contacts'] }}</div>
                <div class="label">Pesan Masuk</div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="nig-stat-card">
                <div class="value">{{ $stats['unread_contacts'] }}</div>
                <div class="label">Belum Dibaca</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="nig-admin-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Pesan Terbaru</h6>
                    <a href="{{ route('admin.contacts.index') }}" class="small">Lihat semua</a>
                </div>
                @forelse ($recentContacts as $contact)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $contact->name }}</div>
                            <div class="text-muted small">{{ $contact->email }}</div>
                        </div>
                        <span class="badge {{ $contact->is_read ? 'bg-secondary' : 'bg-dark' }} align-self-center">
                            {{ $contact->is_read ? 'Dibaca' : 'Baru' }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-6">
            <div class="nig-admin-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Artikel Terbaru</h6>
                    <a href="{{ route('admin.posts.index') }}" class="small">Lihat semua</a>
                </div>
                @forelse ($recentPosts as $post)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $post->title }}</div>
                            <div class="text-muted small">{{ $post->category }}</div>
                        </div>
                        <span class="badge {{ $post->is_published ? 'bg-success' : 'bg-secondary' }} align-self-center">
                            {{ $post->is_published ? 'Terbit' : 'Draft' }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada artikel.</p>
                @endforelse
            </div>
        </div>
    </div>

@endsection
