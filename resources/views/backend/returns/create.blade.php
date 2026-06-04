@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h1>Entri Pengembalian</h1>
    <p>Input data pengembalian buku</p>
</div>

<div class="card-form">
    <form>
        <div class="form-group">
            <label>Nama Peminjam</label>
            <input type="text">
        </div>

        <div class="form-group">
            <label>Tanggal Pengembalian</label>
            <input type="date">
        </div>

        <div class="form-actions">
            <a href="{{ route('sirkulasi.returns.index') }}" class="btn-secondary">Batal</a>
            <button class="btn-primary">Simpan</button>
        </div>
    </form>
</div>

@endsection
