@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Buku</h1>
        <p>Masukkan data buku baru</p>
    </div>
</div>

<div class="card-form">
    <form action="{{ route('admin.books.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" required>
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->nama }}
                </option>
                @endforeach
            </select>
        </div>


        <div class="form-group">
            <label>Jumlah Eksemplar</label>
            <input type="number" name="jumlah_total" min="1" required>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.books') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>


@endsection