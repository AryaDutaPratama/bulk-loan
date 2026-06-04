@extends('layouts.admin')

@section('content')
    <div class="page-header">
        {{-- Indikator Stepper Sederhana --}}
        <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px;">
            <div
                style="background: #0d6efd; color: white; padding: 8px 20px; border-radius: 20px; font-weight: bold; font-size: 14px;">
                1. Verifikasi Data
            </div>
            <div style="color: #adb5bd;">
                <i class="fa fa-chevron-right"></i>
            </div>
            <div
                style="background: #e9ecef; color: #6c757d; padding: 8px 20px; border-radius: 20px; font-weight: bold; font-size: 14px;">
                2. Cek Kondisi Buku
            </div>
        </div>

        <div>
            <h1>STEP 1 - Verifikasi Permohonan</h1>
            <p>Cek kembali data peminjam sebelum melakukan pembongkaran dan pengecekan fisik buku.</p>
        </div>
    </div>

    <div class="card" style="margin-bottom: 20px; padding: 20px;">
        <h3 style="border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; margin-bottom: 15px; color: #0d6efd;">Data Pemohon
        </h3>
        <table class="table-detail" style="width: 100%; text-align: left; font-size: 15px;">
            <tr>
                <td width="200" style="padding: 8px 0; font-weight: 600;">Nama Lengkap</td>
                <td style="padding: 8px 0;">: {{ $loan->loanRequest->nama_lengkap ?? $loan->loanRequest->user->name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600;">Email Peminjam</td>
                <td style="padding: 8px 0;">: {{ $loan->loanRequest->email_peminjam ?? $loan->loanRequest->user->email }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600;">No. Identitas</td>
                <td style="padding: 8px 0;">: {{ $loan->loanRequest->no_identitas ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600;">No. HP / WhatsApp</td>
                <td style="padding: 8px 0;">: {{ $loan->loanRequest->no_hp ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="card" style="margin-bottom: 20px; padding: 20px;">
        <h3 style="border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; margin-bottom: 15px; color: #0d6efd;">Data
            Instansi</h3>
        <table class="table-detail" style="width: 100%; text-align: left; font-size: 15px;">
            <tr>
                <td width="200" style="padding: 8px 0; font-weight: 600;">Nama Instansi</td>
                <td style="padding: 8px 0;">: {{ $loan->loanRequest->nama_instansi ?: 'Individu / Pribadi' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600;">Jenis Instansi</td>
                <td style="padding: 8px 0;">: {{ $loan->loanRequest->jenis_instansi ?: '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="card" style="margin-bottom: 20px; padding: 20px;">
        <h3 style="border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; margin-bottom: 15px; color: #0d6efd;">Detail
            Peminjaman & Status</h3>

        {{-- LOGIKA PENGHITUNG KETERLAMBATAN --}}
        @php
            \Carbon\Carbon::setLocale('id');
            $jatuhTempo = \Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->startOfDay();
            $sekarang = \Carbon\Carbon::now()->startOfDay();

            // Hitung selisih hari. Negatif berarti hari H sudah terlewat
            $selisihHari = $sekarang->diffInDays($jatuhTempo, false);

            $statusBadge = '';
            if ($selisihHari < 0) {
                $statusBadge =
                    '<span style="background-color: #dc3545; color: white; padding: 5px 12px; border-radius: 4px; font-weight: bold; font-size: 13px;"><i class="fa fa-exclamation-triangle"></i> Terlambat ' .
                    abs(intval($selisihHari)) .
                    ' Hari</span>';
            } elseif ($selisihHari == 0) {
                $statusBadge =
                    '<span style="background-color: #ffc107; color: #000; padding: 5px 12px; border-radius: 4px; font-weight: bold; font-size: 13px;"><i class="fa fa-bell"></i> Jatuh Tempo Hari Ini</span>';
            } else {
                $statusBadge =
                    '<span style="background-color: #198754; color: white; padding: 5px 12px; border-radius: 4px; font-weight: bold; font-size: 13px;"><i class="fa fa-check"></i> Aman (Sisa ' .
                    intval($selisihHari) .
                    ' Hari)</span>';
            }
        @endphp

        <table class="table-detail" style="width: 100%; text-align: left; font-size: 15px;">
            <tr>
                <td width="200" style="padding: 12px 0; font-weight: 600;">ID Transaksi</td>
                <td style="padding: 12px 0;">: <strong>LOAN-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 12px 0; font-weight: 600;">Tanggal Pinjam</td>
                <td style="padding: 12px 0;">: {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('d F Y') }}
                </td>
            </tr>
            <tr>
                <td style="padding: 12px 0; font-weight: 600;">Tanggal Jatuh Tempo</td>
                <td style="padding: 12px 0; display: flex; align-items: center; gap: 10px;">
                    : {{ $jatuhTempo->translatedFormat('d F Y') }}
                    {!! $statusBadge !!}
                </td>
            </tr>
            <tr>
                <td style="padding: 12px 0; font-weight: 600;">Total Buku Dipinjam</td>
                <td style="padding: 12px 0;">:
                    <span style="background: #e9ecef; padding: 4px 10px; border-radius: 4px; font-weight: bold;">
                        {{ $loan->items->sum('qty') }} Eksemplar
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- TOMBOL AKSI --}}
    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
        <a href="{{ route('sirkulasi.returns.index') }}" class="btn-secondary"
            style="padding: 10px 20px; text-decoration: none;">
            Kembali
        </a>
        {{-- Lanjut ke route Step 2 pengembalian milikmu --}}
        <form action="{{ route('sirkulasi.returns.step2') }}" method="GET">
            <input type="hidden" name="loan_id" value="{{ $loan->id }}">
            <button type="submit" class="btn-primary" style="padding: 10px 20px; font-weight: bold;">
                Lanjut Cek Fisik Buku &nbsp;<i class="fa fa-arrow-right"></i>
            </button>
        </form>
    </div>
@endsection
