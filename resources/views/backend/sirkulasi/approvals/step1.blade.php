@extends('layouts.admin')

@section('content')
    {{-- HEADER --}}
    <div class="page-header">
        @include('backend.components.stepper', ['currentStep' => 1])

        <div>
            <h1>STEP 1 Verifikasi Pengajuan</h1>
            <p>Detail pengajuan peminjaman dari pemohon</p>
        </div>
    </div>

    {{-- DATA PEMOHON --}}
    <div class="table-card">
        <h3>Data Pemohon</h3>

        <table>
            <tr>
                <th width="200">Nama Lengkap</th>
                <td>{{ $loan->nama_lengkap }}</td>
            </tr>
            <tr>
                <th>Email Peminjam</th>
                <td>{{ $loan->email_peminjam }}</td>
            </tr>
            <tr>
                <th>No Identitas</th>
                <td>{{ $loan->no_identitas }}</td>
            </tr>
            <tr>
                <th>No HP</th>
                <td>{{ $loan->no_hp }}</td>
            </tr>
            <tr>
                <th>Jabatan</th>
                <td>{{ $loan->jabatan_peminjam ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- DATA INSTANSI --}}
    <div class="table-card" style="margin-top:20px;">
        <h3>Data Instansi</h3>

        <table>
            <tr>
                <th width="200">Nama Instansi</th>
                <td>{{ $loan->nama_instansi }}</td>
            </tr>
            <tr>
                <th>Jenis Instansi</th>
                <td>{{ $loan->jenis_instansi }}</td>
            </tr>
            <tr>
                <th>Alamat Instansi</th>
                <td>{{ $loan->alamat_instansi }}</td>
            </tr>
            <tr>
                <th>Email Instansi</th>
                <td>{{ $loan->email_instansi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Telepon Instansi</th>
                <td>{{ $loan->telepon_instansi ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- DETAIL PEMINJAMAN --}}
    <div class="table-card" style="margin-top:20px;">
        <h3>Detail Peminjaman</h3>

        <table>
            <tr>
                <th width="200">Tanggal Pinjam</th>
                <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Durasi</th>
                <td>{{ $loan->durasi_peminjaman }} hari</td>
            </tr>
            <tr>
                <th>Jumlah Buku</th>
                <td>{{ $loan->jumlah_buku }} buku</td>
            </tr>
            <tr>
                <th>Tema Buku</th>
                <td>{{ $loan->categories->pluck('nama')->implode(', ') }}</td>
            </tr>
        </table>
    </div>

    {{-- SURAT --}}
    <div class="table-card" style="margin-top:20px;">
        <h3>Surat Pengajuan</h3>

        @if ($loan->surat_pengajuan)
            <a href="{{ asset('storage/' . $loan->surat_pengajuan) }}" target="_blank" class="btn-detail">
                Lihat Surat (PDF)
            </a>
        @else
            <span class="badge rejected">Tidak Ada Surat</span>
        @endif
    </div>

    {{-- AKSI --}}
    <div class="form-actions" style="margin-top:30px;">
        <form method="POST" action="{{ route('sirkulasi.approvals.reject', $loan->id) }}" style="display:inline;">
            @csrf
            @method('PUT')
            <button class="btn-secondary" onclick="return confirm('Tolak pengajuan ini?')">
                Tolak
            </button>
        </form>

        <a href="{{ route('sirkulasi.approvals.step2', $loan->id) }}" class="btn-primary">
            Lanjut Step 2 Pilih Buku →
        </a>
    </div>
@endsection
