@extends('layouts.admin')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1>Edit Kategori</h1>
        <p>Perbarui nama kategori buku</p>
    </div>
</div>

<div class="card-form">
    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kategori</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama', $category->nama) }}"
                required>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.categories') }}" class="btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn-primary">
                Update
            </button>
        </div>
    </form>
</div>

@endsection
