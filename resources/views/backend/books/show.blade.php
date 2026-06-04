{{-- @extends('layouts.admin')

@section('content')

<h1>Detail Buku</h1>

<ul>
    <li>Judul: {{ $book->judul }}</li>
    <li>Penulis: {{ $book->penulis }}</li>
    <li>Kategori: {{ optional($book->category)->nama }}</li>
    <li>Total: {{ $book->jumlah_total }}</li>
    <li>Dipinjam: {{ $book->jumlah_dipinjam }}</li>
</ul>

<a href="{{ route('admin.books') }}">Kembali</a>

@endsection --}}

@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>Detail Buku</h1>
    <a href="{{ route('admin.books') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="card detail-card">
    <table class="table detail-table">
        <tr>
            <th>Judul Buku</th>
            <td>{{ $book->judul }}</td>
        </tr>
        <tr>
            <th>Penulis</th>
            <td>{{ $book->penulis }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ optional($book->category)->nama ?? '-' }}</td>
        </tr>
        <tr>
            <th>Total Buku</th>
            <td>{{ $book->jumlah_total }}</td>
        </tr>
        <tr>
            <th>Sedang Dipinjam</th>
            <td>{{ $book->jumlah_dipinjam }}</td>
        </tr>
    </table>
</div>
@endsection
