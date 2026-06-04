@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Peminjaman Aktif</h1>
        <p>Daftar peminjaman yang sedang berjalan</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>ID Peminjaman</th>
                    <th>Instansi</th>
                    <th>Peminjam</th>
                    <th>Jumlah Buku</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Dokumen</th>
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
                            {{ $loan->loanRequest->nama_instansi }}
                        </td>

                        <td>
                            {{ $loan->loanRequest->nama_lengkap }}
                        </td>

                        <td align="center">
                            {{ $loan->items->sum('qty') }} Buku
                        </td>

                        <td>
                            {{ $loan->loanRequest->categories->pluck('nama')->implode(', ') }}
                        </td>

                        <td align="center">
                            <span class="badge badge-warning">
                                On Loan
                            </span>
                        </td>


                        <td align="center">
                            <a href="{{ route('sirkulasi.returns.step1', $loan->id) }}" class="btn-primary">
                                Proses Pengembalian
                            </a>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" align="center">
                            Tidak ada peminjaman aktif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
