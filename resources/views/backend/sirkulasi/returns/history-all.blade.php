@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Semua Riwayat Sirkulasi</h1>
        <p>Seluruh aktivitas peminjaman & pengembalian buku</p>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Instansi</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($histories as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->nama_instansi ?? '-' }}</td>



                        <td>
                            {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}
                        </td>

                        <td>
                            {{ $item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') : '-' }}
                        </td>

                        <td>
                            @php
                                $status = $item->status;
                            @endphp

                            <span class="badge {{ $item->status }}">
                                {{ strtoupper($item->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" align="center">
                            Belum ada riwayat
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
