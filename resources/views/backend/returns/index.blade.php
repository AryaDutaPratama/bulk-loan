@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h1>Data Pengembalian</h1>
    <p>Daftar pengembalian buku</p>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Instansi</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">1</td>
                <td>Dinas Pendidikan</td>
                <td>Ahmad Fauzi</td>
                <td>12-01-2026</td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
