@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')

    <p class="text-muted">Daftar permintaan konsultasi dari form kontak situs.</p>

    <div class="nig-admin-card">
        <table class="table nig-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Produk Diminati</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->product_interest ?: '-' }}</td>
                        <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $contact->is_read ? 'bg-secondary' : 'bg-dark' }}">
                                {{ $contact->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-outline-dark">Lihat</a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $contacts->links('pagination::bootstrap-5') }}
    </div>

@endsection
