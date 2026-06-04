@extends('layouts.admin')

@section('content')
    <div class="dashboard-wrapper">

        {{-- HEADER --}}
        <div class="dashboard-top">
            <div>
                <h1>Selamat Datang Pustakawan !</h1>
                <p>Berikut ringkasan aktivitas pinjam pakai perpustakaan pada hari ini.</p>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="stat-grid">

            <div class="stat-card">
                <p>Total Buku Keseluruhan</p>
                <h2>{{ $totalBooks }}</h2>
            </div>

            <div class="stat-card">
                <p>Peminjaman Aktif</p>
                <h2>{{ $activeLoans }}</h2>
            </div>

            <div class="stat-card">
                <p>Permohonan Pending</p>
                <h2>{{ $pendingRequests }}</h2>
            </div>

            {{-- <div class="stat-card">
                <p>Total Pengguna Aplikasi</p>
                <h2>{{ $totalUsers }}</h2>
            </div> --}}

        </div>

        {{-- TABLE --}}
        <div class="table-card">
            <h3>Peminjaman Terbaru</h3>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Instansi</th>
                        <th>Peminjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <tbody>

                    {{-- DATA LOAN (ON LOAN & RETURNED) --}}
                    @foreach ($latestLoans as $loan)
                        <tr>
                            <td>LOAN-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $loan->loanRequest->nama_instansi ?? '-' }}</td>
                            <td>{{ $loan->loanRequest->nama_lengkap ?? '-' }}</td>
                            <td>
                                @if ($loan->status === 'on_loan')
                                    <span class="badge badge-onloan">On Loan</span>
                                @elseif ($loan->status === 'returned')
                                    <span class="badge badge-returned">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach


                    {{-- DATA REQUEST (PENDING & REJECTED) --}}
                    @foreach ($latestRequests as $req)
                        <tr>
                            <td>REQ-{{ str_pad($req->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $req->nama_instansi }}</td>
                            <td>{{ $req->nama_lengkap }}</td>
                            <td>
                                @if ($req->status === 'pending')
                                    <span class="badge badge-pending">Pending</span>
                                @elseif ($req->status === 'rejected')
                                    <span class="badge badge-rejected">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if ($latestLoans->isEmpty() && $latestRequests->isEmpty())
                        <tr>
                            <td colspan="4" align="center">Belum ada data</td>
                        </tr>
                    @endif

                </tbody>


                </tbody>
            </table>
        </div>

    </div>
@endsection
