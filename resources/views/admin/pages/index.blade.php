@extends('layouts.admin')

@section('title', 'Halaman Web')

@section('content')

    <p class="text-muted">Kelola judul, teks pembuka, dan isi utama tiap halaman statis situs (di luar Blog/Insight).</p>

    <div class="nig-admin-card">
        <table class="table nig-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Halaman</th>
                    <th>Judul Saat Ini</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $key => $page)
                    <tr>
                        <td>{{ $labels[$key] }}</td>
                        <td>{{ $page->heading ?: '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.pages.edit', $key) }}" class="btn btn-sm btn-outline-dark">Edit Konten</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection
