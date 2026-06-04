@extends('layouts.admin')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h1 style="margin: 0;">Detail Riwayat Pengembalian</h1>
            <p style="margin: 5px 0 0 0; color: #6c757d;">Informasi lengkap transaksi
                <strong>LOAN-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</strong>
            </p>
        </div>
        <div>
            <span
                style="background-color: #198754; color: white; padding: 8px 15px; border-radius: 6px; font-weight: bold; font-size: 14px; box-shadow: 0 2px 4px rgba(25,135,84,0.2);">
                <i class="fa fa-check-circle"></i> Selesai / Dikembalikan
            </span>
        </div>
    </div>

    {{-- KOTAK INFORMASI DIBAGI DUA (KIRI & KANAN) --}}
    <div style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">

        {{-- KIRI: DATA PEMOHON --}}
        <div class="card" style="flex: 1; min-width: 300px; padding: 20px;">
            <h3
                style="border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; margin-bottom: 15px; color: #0d6efd; font-size: 16px;">
                <i class="fa fa-user"></i> Data Pemohon
            </h3>
            <table class="table-detail" style="width: 100%; text-align: left; font-size: 14px;">
                <tr>
                    <td width="120" style="padding: 8px 0; font-weight: 600; color: #555;">Nama Lengkap</td>
                    <td style="padding: 8px 0;">: {{ $loan->loanRequest->nama_lengkap ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #555;">Email</td>
                    <td style="padding: 8px 0;">: {{ $loan->loanRequest->email_peminjam ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #555;">No Identitas</td>
                    <td style="padding: 8px 0;">: {{ $loan->loanRequest->no_identitas ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #555;">No HP / WA</td>
                    <td style="padding: 8px 0;">: {{ $loan->loanRequest->no_hp ?? '-' }}</td>
                </tr>
            </table>
        </div>

        {{-- SISIPKAN BARIS INI --}}
        <tr>
            <td style="padding: 8px 0; font-weight: 600; color: #555;">Disetujui Oleh</td>
            <td style="padding: 8px 0;">:
                <span
                    style="background: #e9ecef; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 13px;">
                    <i class="fa fa-user-shield"></i> {{ $loan->approved_by ?? '-' }}
                </span>
            </td>
        </tr>
        {{-- KANAN: DATA INSTANSI & WAKTU TRANSAKSI --}}
        <div class="card" style="flex: 1; min-width: 300px; padding: 20px;">
            <h3
                style="border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; margin-bottom: 15px; color: #0d6efd; font-size: 16px;">
                <i class="fa fa-building"></i> Instansi & Transaksi
            </h3>
            <table class="table-detail" style="width: 100%; text-align: left; font-size: 14px;">
                <tr>
                    <td width="120" style="padding: 8px 0; font-weight: 600; color: #555;">Instansi</td>
                    <td style="padding: 8px 0;">:
                        <strong>{{ $loan->loanRequest->nama_instansi ?: 'Individu / Pribadi' }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #555;">Jenis Instansi</td>
                    <td style="padding: 8px 0;">: {{ $loan->loanRequest->jenis_instansi ?: '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #555;">Tanggal Pinjam</td>
                    <td style="padding: 8px 0;">:
                        {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #555;">Tanggal Kembali</td>
                    <td style="padding: 8px 0; color: #198754; font-weight: bold;">
                        : {{ \Carbon\Carbon::parse($loan->updated_at)->translatedFormat('d F Y') }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- TABEL RINCIAN BUKU & KONDISI --}}
    <div class="card" style="padding: 20px;">
        <h3
            style="border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; margin-bottom: 15px; color: #0d6efd; font-size: 16px;">
            <i class="fa fa-book"></i> Rincian Buku & Kondisi Pengembalian
        </h3>

        <div class="table-card" style="box-shadow: none; border: 1px solid #dee2e6;">
            <table class="table" style="width: 100%; margin: 0;">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th width="5%" style="text-align: center;">No</th>
                        <th width="35%">Judul Buku</th>
                        <th width="15%" style="text-align: center;">Total Pinjam</th>
                        <th width="15%" style="text-align: center; color: #198754;">Kondisi Baik</th>
                        <th width="15%" style="text-align: center; color: #ffc107;">Rusak</th>
                        <th width="15%" style="text-align: center; color: #dc3545;">Hilang</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sortedItems = $loan->items->sortBy(function ($item) {
                            $cat = $item->book->category ? $item->book->category->nama : 'ZZZ';
                            return $cat . ' - ' . $item->book->judul;
                        });
                    @endphp

                    @foreach ($sortedItems as $item)
                        <tr>
                            <td align="center">{{ $loop->iteration }}</td>
                            <td style="font-weight: 600;">
                                {{ $item->book->judul }}
                                <br><small class="text-muted" style="font-weight: normal;">Kategori:
                                    {{ optional($item->book->category)->nama ?? '-' }}</small>
                            </td>
                            <td align="center" style="font-weight: bold; background-color: #f8f9fa;">{{ $item->qty }}
                            </td>
                            <td align="center"><span
                                    style="color: #198754; font-weight: bold;">{{ $item->qty_baik ?? 0 }}</span></td>
                            <td align="center"><span
                                    style="color: #ffc107; font-weight: bold;">{{ $item->qty_rusak ?? 0 }}</span></td>
                            <td align="center"><span
                                    style="color: #dc3545; font-weight: bold;">{{ $item->qty_hilang ?? 0 }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- TOMBOL KEMBALI & CETAK --}}
    <div style="margin-top: 25px; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('sirkulasi.returns.history') }}" class="btn-secondary"
            style="padding: 10px 20px; text-decoration: none; font-weight: bold;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <a target="_blank" href="{{ route('sirkulasi.returns.cetak_bukti', $loan->id) }}" class="btn btn-danger"
            style="padding: 10px 20px; font-weight: bold; text-decoration: none;">
            <i class="fa fa-print"></i> Cetak Bukti Pengembalian
        </a>
    </div>
@endsection
