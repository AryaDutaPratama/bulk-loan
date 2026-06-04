@extends('layouts.admin')

@section('content')
    <div class="page-header">
        @include('backend.components.stepper', ['currentStep' => 3])

        <div>
            <h1>STEP 3</h1>
            <p>Rangkuman & Finalisasi Peminjaman</p>
        </div>
    </div>

    {{-- DATA PEMOHON --}}
    <div class="card" style="margin-bottom:20px;">
        <h3>Data Pemohon</h3>

        <table class="table-detail">
            <tr>
                <td width="200">Nama Pemohon</td>
                <td>: {{ $loan->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: {{ $loan->email_peminjam }}</td>
            </tr>
            <tr>
                <td>Instansi</td>
                <td>: {{ $loan->nama_instansi }}</td>
            </tr>
            <tr>
                <td>Jenis Instansi</td>
                <td>: {{ $loan->jenis_instansi }}</td>
            </tr>
            <tr>
                <td>Jumlah Buku Diminta</td>
                <td>: {{ $loan->jumlah_buku }} Buku</td>
            </tr>
            <tr>
                <td>Tanggal Pinjam</td>
                <td>: {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    {{-- DAFTAR BUKU --}}
    <div class="card" style="margin-bottom:20px;">

        {{-- KOTAK INFO HIJAU TOTAL BUKU --}}
        <div
            style="background-color: #d1e7dd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #198754; display: flex; justify-content: space-between; align-items: center;">
            <h5 style="margin: 0; color: #0f5132; font-size: 16px;">
                <i class="fa fa-check-circle"></i> Rangkuman Buku yang Disetujui
            </h5>
            <span
                style="font-size: 16px; font-weight: bold; color: #0f5132; background: #fff; padding: 4px 12px; border-radius: 4px;">
                {{ count($booksWithQty) }} Judul ({{ array_sum($booksWithQty) }} Eksemplar)
            </span>
        </div>

        <h3>Buku yang Disetujui</h3>

        <div class="table-card">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th style="text-align: center;">Jumlah Dipinjam</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- SORTING MAGIC: Urutkan Kategori A-Z, lalu Judul A-Z --}}
                    @php
                        $sortedBooks = $books
                            ->sortBy(function ($book) {
                                $kategori = $book->category ? $book->category->nama : 'ZZZ'; // ZZZ agar yg ga ada kategori taruh bawah
                                return $kategori . ' - ' . $book->judul;
                            })
                            ->values();
                    @endphp

                    @foreach ($sortedBooks as $index => $book)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $book->judul }}</td>
                            <td>{{ $book->penulis }}</td>
                            <td>{{ optional($book->category)->nama }}</td>
                            <td align="center">
                                <span
                                    style="background-color: #e9ecef; padding: 4px 12px; border-radius: 4px; font-weight: bold;">
                                    {{ $booksWithQty[$book->id] }} buku
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                {{-- TAMBAHAN BARIS TOTAL DI BAWAH TABEL --}}
                <tfoot>
                    <tr style="background-color: #f8f9fa;">
                        <td colspan="4" style="text-align: right; padding-right: 15px; font-weight: bold;">Total
                            Keseluruhan :</td>
                        <td align="center" style="font-weight: bold; color: #198754; font-size: 15px;">
                            {{ array_sum($booksWithQty) }} buku
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- FINAL ACTION --}}
    <form method="POST" action="{{ route('sirkulasi.approvals.final', $loan->id) }}" enctype="multipart/form-data"
        class="card" style="padding:20px; margin-top:20px;">
        @csrf

        {{-- UPLOAD BAST --}}
        <div class="form-group" style="margin-bottom:20px;">
            <label for="bast_file" style="font-weight:600; display:block; margin-bottom:10px; font-size: 15px;">
                <i class="fa fa-file-upload"></i> Upload BAST Peminjaman (Perpustakaan)
            </label>

            <div style="border: 1px dashed #ccc; padding: 15px; border-radius: 8px; background-color: #f8f9fa;">
                <input type="file" id="bast_file" name="bast_file" required accept=".pdf,.jpg,.jpeg,.png"
                    style="width: 100%;">

                <small class="text-muted" style="display:block; margin-top:10px;">
                    Upload Berita Acara Serah Terima (BAST) yang telah ditandatangani pihak perpustakaan.
                    <br><strong>Format yang diizinkan:</strong> PDF, JPG, PNG.
                </small>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="form-actions" style="margin-top: 20px;">
            <a href="{{ route('sirkulasi.approvals.step2', $loan->id) }}" class="btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn-primary">
                Setujui & Aktifkan Peminjaman
            </button>
        </div>
    </form>
@endsection
