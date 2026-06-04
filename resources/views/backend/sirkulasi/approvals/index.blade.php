@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Verifikasi Permohonan</h1>
        <p>Daftar pengajuan peminjaman buku dari instansi maupun individu</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Tgl Pengajuan</th>
                    <th width="25%">Info Pemohon</th>
                    <th width="30%">Detail Permintaan</th>
                    <th width="10%">Dokumen Pengajuan</th>
                    <th width="15%" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $request)
                    <tr>
                        <td align="center">{{ $loop->iteration }}</td>

                        {{-- 1. TANGGAL PENGAJUAN --}}
                        <td>
                            <span
                                style="font-weight: 600;">{{ \Carbon\Carbon::parse($request->created_at)->format('d M Y') }}</span><br>
                            <small style="color: #6c757d;">{{ \Carbon\Carbon::parse($request->created_at)->format('H:i') }}
                                WIB</small>
                        </td>

                        {{-- 2. INFO PEMOHON (Nama & Instansi Digabung) --}}
                        <td>
                            <span
                                style="font-weight: 600; font-size: 15px;">{{ $request->nama_lengkap ?? $request->user->name }}</span><br>
                            <small style="color: #6c757d;">
                                <i class="fa fa-building" style="margin-right: 4px;"></i>
                                {{ $request->nama_instansi ? $request->nama_instansi : 'Individu / Pribadi' }}
                            </small>
                        </td>

                        {{-- 3. DETAIL PERMINTAAN (Jumlah Buku & Tema Digabung) --}}
                        <td>
                            <span style="font-weight: bold; color: #0d6efd; font-size: 14px;">
                                {{ $request->jumlah_buku }} Buku
                            </span><br>
                            <small style="color: #6c757d;">
                                Tema: {{ $request->categories->pluck('nama')->implode(', ') }}
                            </small>
                        </td>

                        {{-- 4. DOKUMEN PENGAJUAN --}}
                        <td align="center">
                            @if ($request->surat_pengajuan)
                                <a href="{{ asset('storage/' . $request->surat_pengajuan) }}" target="_blank"
                                    class="btn-detail" style="text-decoration: none; display: inline-block;">
                                    Lihat PDF
                                </a>
                            @else
                                <span style="color: #dc3545; font-weight: bold;">-</span>
                            @endif
                        </td>

                        {{-- 5. AKSI VERIFIKASI & TOLAK --}}
                        <td class="action-cell" align="center">
                            <form action="{{ route('sirkulasi.approvals.step1', $request->id) }}" style="display:inline">
                                <button class="btn-primary">Verifikasi</button>
                            </form>

                            <form action="{{ route('sirkulasi.approvals.reject', $request->id) }}" method="POST"
                                style="display:inline" onsubmit="return confirm('Yakin ingin menolak permohonan ini?');">
                                @csrf
                                @method('PUT')
                                <button class="btn-delete">Tolak</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" align="center" style="padding: 30px; color: #6c757d;">
                            <i>Belum ada permohonan yang masuk saat ini.</i>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
