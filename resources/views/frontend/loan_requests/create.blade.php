@extends('layouts.app')

@section('content')

<h1>Ajukan Peminjaman Buku</h1>

<form method="POST" action="{{ route('user.loan_requests.store') }}">
@csrf

<div class="form-group">
    <label>Tanggal Pinjam</label>
    <input type="date" name="tanggal_pinjam" required>
</div>

<div class="form-group">
    <label>Tanggal Jatuh Tempo</label>
    <input type="date" name="tanggal_jatuh_tempo" required>
</div>

<div class="form-group">
    <label>Catatan</label>
    <textarea name="catatan"></textarea>
</div>

<hr>

<h3>Pilih Buku</h3>

<div class="actions-left">
    <form method="GET">
        <input type="text" name="search" placeholder="Cari judul / penulis">
        <select name="category_id">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
    </form>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Pilih</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td align="center">
                <input type="checkbox" name="book_ids[]" value="{{ $book->id }}">
            </td>
            <td>{{ $book->judul }}</td>
            <td>{{ $book->penulis }}</td>
            <td>{{ $book->category->nama ?? '-' }}</td>
            <td>{{ $book->jumlah_total - $book->jumlah_dipinjam }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<button type="submit" class="btn-primary">
    Kirim Pengajuan
</button>

</form>

@endsection
