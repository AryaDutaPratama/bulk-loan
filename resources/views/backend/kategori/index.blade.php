@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div>
            <h1>Kategori Buku</h1>
            <p>Kelola kategori buku perpustakaan</p>
        </div>
    </div>

    <div class="card-form" style="margin-bottom:20px;">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama" placeholder="Contoh: Teknologi" required>
            </div>
            <button class="btn-primary">Tambah Kategori</button>
        </form>
    </div>

    <div class="card-form">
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

        <table class="table">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Nama Kategori</th>
                    <th style="width:180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $kategori)
                    <tr>
                        <td style="text-align:center;">{{ $loop->iteration }}</td>
                        <td>{{ $kategori->nama }}</td>
                        <td class="action-cell">
                            <a href="{{ route('admin.categories.edit', $kategori->id) }}" class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $kategori->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus kategori ini?')">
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
                        <td colspan="3" align="center">
                            Data kategori belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection
