@extends('frontend.user.layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <h1>Detail Pengajuan Peminjaman</h1>
    <p class="subtitle">Informasi lengkap pengajuan Anda</p>

    {{-- DATA PEMOHON --}}
    <div class="card">
        <h3>Data Pemohon</h3>
        <table class="table">
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $loanRequest->nama_lengkap }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $loanRequest->email_peminjam }}</td>
            </tr>
            <tr>
                <th>No Identitas</th>
                <td>{{ $loanRequest->no_identitas }}</td>
            </tr>
            <tr>
                <th>No HP</th>
                <td>{{ $loanRequest->no_hp }}</td>
            </tr>
        </table>
    </div>

    {{-- DATA INSTANSI --}}
    <div class="card" style="margin-top:20px;">
        <h3>Data Instansi</h3>
        <table class="table">
            <tr>
                <th>Nama Instansi</th>
                <td>{{ $loanRequest->nama_instansi }}</td>
            </tr>
            <tr>
                <th>Jenis Instansi</th>
                <td>{{ $loanRequest->jenis_instansi }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $loanRequest->alamat_instansi }}</td>
            </tr>
        </table>
    </div>

    {{-- DETAIL PEMINJAMAN --}}
    <div class="card" style="margin-top:20px;">
        <h3>Detail Peminjaman</h3>
        <table class="table">
            <tr>
                <th>Tanggal Pengajuan</th>
                <td>{{ $loanRequest->created_at->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Tanggal Kembali</th>
                <td>
                    {{ optional($loanRequest->loan)->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($loanRequest->loan->tanggal_jatuh_tempo)->format('d M Y')
                        : '-' }}
                </td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <span class="badge {{ $loanRequest->status }}">
                        {{ strtoupper($loanRequest->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- AKSI --}}
    <div class="form-actions" style="margin-top:25px;">
        <a href="{{ route('user.loan_requests.index') }}" class="btn-secondary">
            ← Kembali
        </a>
    </div>
@endsection
