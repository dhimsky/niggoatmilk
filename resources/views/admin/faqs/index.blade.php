@extends('layouts.admin')

@section('title', 'FAQ')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Kelola pertanyaan umum di halaman FAQ.</p>
        <a href="{{ route('admin.faqs.create') }}" class="btn btn-dark rounded-pill px-3">+ FAQ Baru</a>
    </div>

    <div class="nig-admin-card">
        <table class="table nig-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Pertanyaan</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($faqs as $faq)
                    <tr>
                        <td>{{ $faq->question }}</td>
                        <td>{{ $faq->order }}</td>
                        <td>
                            <span class="badge {{ $faq->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus FAQ ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada FAQ.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $faqs->links('pagination::bootstrap-5') }}
    </div>

@endsection
