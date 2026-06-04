@extends('layouts.admin')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1>Data Buku</h1>
        <p>Daftar seluruh buku pinjam pakai perpustakaan</p>
    </div>

    <div class="page-actions">
        <div class="actions-left">
            <form method="GET" action="{{ route('admin.books') }}" class="filter-form">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul / penulis..."
                    class="search-input">

                <select name="category_id" class="search-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option
                            value="{{ $cat->id }}"
                            {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary">Cari</button>
                <a href="{{ route('admin.books') }}" class="btn-secondary">Reset</a>
            </form>
        </div>

        <div class="actions-right">
            <a href="{{ route('admin.books.create') }}" class="btn-primary">
                + Tambah Buku
            </a>
        </div>
    </div>
</div>


<div class="table-card">
    @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tersedia</th>
                <th>Dipinjam</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
            <tr>
                <td>{{ $book->judul }}</td>
                <td>{{ $book->penulis }}</td>
                <td>{{ optional($book->category)->nama ?? '-' }}</td>
                <td>{{ $book->jumlah_total - $book->jumlah_dipinjam }}</td>
                <td>{{ $book->jumlah_dipinjam }}</td>
                <td>{{ $book->jumlah_total }}</td>
                <td class="action-cell" style="display:flex; gap:6px; justify-content:center;">
                    <a href="{{ route('admin.books.show', $book->id) }}" class="btn-detail">
                        Detail
                    </a>

                    <a href="{{ route('admin.books.edit', $book->id) }}" class="btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('admin.books.destroy', $book->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" align="center">
                    Data buku tidak ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection