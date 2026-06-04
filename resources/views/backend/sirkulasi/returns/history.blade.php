@extends('layouts.admin')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="margin: 0;">Riwayat & Laporan</h1>
            <p style="margin: 5px 0 0 0; color: #6c757d;">Daftar peminjaman selesai & fitur cetak laporan sirkulasi</p>
        </div>
        <div style="display: flex; gap: 10px;">
            {{-- TOMBOL EXCEL --}}
            {{-- Kita gunakan request()->all() agar saat admin sedang mem-filter bulan tertentu, tombol Excel ini juga hanya mengekspor bulan tersebut! --}}
            <a href="{{ route('sirkulasi.returns.export_excel', request()->all()) }}" class="btn btn-success"
                style="font-weight: bold; display: flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa fa-file-excel"></i> Export Excel
            </a>
            {{-- TOMBOL CETAK PDF --}}
            <a target="_blank" href="{{ route('sirkulasi.returns.cetak_pdf', request()->all()) }}" class="btn btn-danger"
                style="font-weight: bold; display: flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa fa-file-pdf"></i> Cetak Laporan PDF
            </a>
        </div>
    </div>

    {{-- KOTAK FILTER PENCARIAN & PERIODE LAPORAN --}}
    <div class="card-form"
        style="margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef;">
        <form method="GET" action="{{ route('sirkulasi.returns.history') }}"
            style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">

            {{-- Pencarian --}}
            <div style="flex: 1; min-width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari ID, Peminjam, Instansi, atau Nama Admin..." class="search-input"
                    style="width: 100%; margin: 0;">
            </div>

            {{-- Filter Bulan --}}
            <div>
                <select name="bulan" class="search-input" style="width: 160px; margin: 0;">
                    <option value="">-- Semua Bulan --</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}"
                            {{ request('bulan') == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Tahun --}}
            <div>
                <select name="tahun" class="search-input" style="width: 140px; margin: 0;">
                    <option value="">-- Semua Tahun --</option>
                    @php $currentYear = date('Y'); @endphp
                    @for ($i = $currentYear; $i >= $currentYear - 3; $i--)
                        <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                            {{ $i }}</option>
                    @endfor
                </select>
            </div>

            {{-- Aksi --}}
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-primary" style="margin: 0;"><i class="fa fa-filter"></i> Filter</button>
                <a href="{{ route('sirkulasi.returns.history') }}" class="btn-secondary" style="margin: 0;">Reset</a>
            </div>
        </form>
    </div>

    {{-- TABEL DATA --}}
    <div class="table-card">
        <table class="table" style="width: 100%;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th width="5%">No</th>
                    <th>ID Peminjaman</th>
                    <th>Nama Peminjam</th>
                    <th>Instansi</th>
                    <th style="text-align: center;">Total Buku</th>
                    <th>Tanggal Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td align="center">{{ $loop->iteration }}</td>
                        <td><strong>LOAN-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $loan->loanRequest->nama_lengkap ?? '-' }}</td>
                        <td>{{ $loan->loanRequest->nama_instansi ?: 'Individu / Pribadi' }}</td>
                        <td align="center">
                            <span
                                style="background: #e9ecef; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 13px;">
                                {{ $loan->items->sum('qty') }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($loan->tanggal_kembali ?? $loan->updated_at)->format('d M Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('sirkulasi.returns.show', $loan->id) }}" class="btn-detail"
                                    style="padding: 5px 12px; background: #0dcaf0; color: #000; text-decoration: none; border-radius: 4px; font-weight: 500; font-size: 13px;">
                                    Detail
                                </a>
                                <a target="_blank" href="{{ route('sirkulasi.returns.cetak_bukti', $loan->id) }}"
                                    style="padding: 5px 10px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px;"
                                    title="Cetak Bukti">
                                    <i class="fa fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" align="center" style="padding: 30px; color: #6c757d;">
                            <i class="fa fa-folder-open" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                            Belum ada riwayat pengembalian untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
