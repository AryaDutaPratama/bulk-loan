@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Peminjaman Aktif</h1>
        <p>Daftar peminjaman yang sedang berjalan</p>
    </div>
    {{-- FORM PENCARIAN --}}
    <div class="card-form" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('sirkulasi.returns.index') }}" class="filter-form"
            style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari ID Peminjaman, Nama, atau Instansi..." class="search-input"
                style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            <button type="submit" class="btn-primary" style="padding: 10px 20px;">Cari</button>
            @if (request('search'))
                <a href="{{ route('sirkulasi.returns.index') }}" class="btn-secondary"
                    style="padding: 10px 20px; text-decoration: none;">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">ID Peminjaman</th>
                    <th width="20%">Instansi</th>
                    <th width="20%">Peminjam</th>
                    <th width="10%">Jumlah Buku</th>
                    <th width="10%">Status</th>
                    <th width="20%" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $index => $loan)
                    <tr>
                        <td align="center">{{ $index + 1 }}</td>

                        <td>
                            <strong>LOAN-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</strong>
                        </td>

                        <td>
                            {{ $loan->loanRequest->nama_instansi ?: 'Individu / Pribadi' }}
                        </td>

                        <td>
                            <span style="font-weight: 600;">{{ $loan->loanRequest->nama_lengkap }}</span>
                        </td>

                        <td align="center">
                            <strong>{{ $loan->items->sum('qty') }}</strong> Buku
                        </td>

                        <td align="center">
                            <span
                                style="background-color: #ffc107; color: #000; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 13px;">
                                Aktif
                            </span>
                        </td>

                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">

                                {{-- 1. TOMBOL LIHAT BAST (Panggil dari kolom bast_admin) --}}
                                @if ($loan->bast_admin)
                                    <a href="{{ asset('storage/' . $loan->bast_admin) }}" target="_blank"
                                        class="btn-success"
                                        style="text-decoration: none; padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; background-color: #198754; color: white; border-radius: 4px; border: none;">
                                        <i class="fa fa-file-pdf"></i> Lihat BAST
                                    </a>
                                @endif

                                {{-- 2. TOMBOL DETAIL & CETAK (Buka di Tab Baru) --}}
                                <a href="{{ route('sirkulasi.returns.cetak', $loan->id) }}" target="_blank"
                                    class="btn-secondary"
                                    style="text-decoration: none; padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa fa-print"></i> Cetak Detail
                                </a>

                                {{-- 3. TOMBOL PROSES PENGEMBALIAN --}}
                                <a href="{{ route('sirkulasi.returns.step1', $loan->id) }}" class="btn-primary"
                                    style="text-decoration: none; padding: 6px 12px; font-size: 13px;">
                                    Proses Pengembalian
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" align="center" style="padding: 30px; color: #6c757d;">
                            <i>Tidak ada peminjaman aktif saat ini.</i>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
