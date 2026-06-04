@extends('layouts.app')

@section('content')

<h1>Pengajuan Peminjaman</h1>

<a href="{{ route('user.loan_requests.create') }}" class="btn-primary">
    + Ajukan Peminjaman
</a>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($requests as $req)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $req->tanggal_pinjam }}</td>
            <td>{{ $req->tanggal_jatuh_tempo }}</td>
            <td>{{ strtoupper($req->status) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" align="center">Belum ada pengajuan</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection