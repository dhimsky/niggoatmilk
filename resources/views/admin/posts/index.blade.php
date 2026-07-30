@extends('layouts.admin')

@section('title', 'Blog / Insight')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Kelola artikel yang tampil di halaman Insight.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-dark rounded-pill px-3">+ Artikel Baru</a>
    </div>

    <div class="nig-admin-card">
        <table class="table nig-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category }}</td>
                        <td>
                            <span class="badge {{ $post->is_published ? 'bg-success' : 'bg-secondary' }}">
                                {{ $post->is_published ? 'Terbit' : 'Draft' }}
                            </span>
                        </td>
                        <td>{{ optional($post->published_at)->format('d M Y') ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('blog.show', $post) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>

@endsection
