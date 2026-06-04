{{-- @extends('layouts.admin')

@section('content')

<h1>Edit Buku</h1>

<form method="POST" action="{{ route('admin.books.update', $book->id) }}">
    @csrf @method('PUT')

    <label>Judul</label>
    <input type="text" name="judul" value="{{ $book->judul }}">

    <label>Penulis</label>
    <input type="text" name="penulis" value="{{ $book->penulis }}">

    <label>Kategori</label>
    <select name="category_id">
        @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $book->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->nama }}
        </option>
        @endforeach
    </select>

    <label>Jumlah Eksemplar</label>
    <input type="number" name="jumlah_total" value="{{ $book->jumlah_total }}">

    <button class="btn-primary">Update</button>
</form>

@endsection --}}

@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h1>Edit Buku</h1>
</div>

<div class="card card-form">
    <form method="POST" action="{{ route('admin.books.update', $book->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" value="{{ $book->judul }}" required>
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" value="{{ $book->penulis }}" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $book->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Eksemplar</label>
            <input type="number" name="jumlah_total"
                   value="{{ $book->jumlah_total }}"
                   min="0" required>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.books') }}" class="btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn-primary">
                Update Buku
            </button>
        </div>
    </form>
</div>

@endsection
