@extends('frontend.user.layouts.app')

@section('content')
    <div class="page-header">
        <h1>Peminjaman Buku</h1>
        <a href="{{ route('user.peminjaman.step1') }}" class="btn-primary">
            + Ajukan Peminjaman
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loanRequests as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_lengkap ?? '-' }}</td>

                            {{-- TANGGAL PINJAM --}}
                            <td>
                                @if (optional($item->loan)->tanggal_pinjam)
                                    {{-- Jika sudah disetujui admin, ambil tanggal real dari sirkulasi --}}
                                    {{ \Carbon\Carbon::parse($item->loan->tanggal_pinjam)->format('d M Y') }}
                                @elseif($item->tanggal_pinjam)
                                    {{-- Jika masih pending, ambil dari form pengajuan --}}
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- TANGGAL KEMBALI --}}
                            <td>
                                @if (optional($item->loan)->tanggal_jatuh_tempo)
                                    {{-- Jika sudah disetujui, ambil dari sirkulasi --}}
                                    {{ \Carbon\Carbon::parse($item->loan->tanggal_jatuh_tempo)->format('d M Y') }}
                                @elseif($item->tanggal_pinjam && $item->durasi_peminjaman)
                                    {{-- Jika masih pending, kita hitung otomatis: Tanggal Pinjam + Durasi --}}
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->addDays($item->durasi_peminjaman)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- STATUS LOGIC --}}
                            <td>
                                @php
                                    $statusText = strtoupper($item->status);
                                    $statusClass = $item->status;

                                    if ($item->status === 'approved' && $item->loan) {
                                        if ($item->loan->status === 'on_loan') {
                                            $statusText = 'SEDANG DIPINJAM';
                                            $statusClass = 'on-loan';
                                        } elseif ($item->loan->status === 'returned') {
                                            $statusText = 'DIKEMBALIKAN';
                                            $statusClass = 'returned';
                                        }
                                    }
                                @endphp

                                <span class="badge badge-{{ $statusClass }}">
                                    {{ $statusText }}
                                </span>

                                {{-- Tampilkan Alasan Penolakan (Bisa Diklik) --}}
                                @if($item->status === 'rejected' && $item->alasan_penolakan)
                                    <div style="margin-top: 6px; max-width: 200px; white-space: normal;">
                                        <a href="{{ route('user.loan_requests.show', $item->loan_request_id) }}" style="text-decoration: none;">
                                            <small style="color: #dc3545; font-weight: 500; display: block; line-height: 1.3;">
                                                Catatan: {{ Str::limit($item->alasan_penolakan, 45) }} 
                                                <span style="text-decoration: underline; font-size: 11px;">(Lihat)</span>
                                            </small>
                                        </a>
                                    </div>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            {{-- AKSI --}}
                            <td style="white-space: nowrap;">
                                <a href="{{ route('user.loan_requests.show', $item->loan_request_id) }}"
                                    class="btn-detail">
                                    Detail
                                </a>

                                {{-- Tombol Hapus hanya dirender jika status masih pending --}}
                                @if ($item->status === 'pending')
                                    <form action="{{ route('user.loan_requests.destroy', $item->loan_request_id) }}"
                                        method="POST" style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" align="center" style="padding: 20px;">
                                Belum ada pengajuan peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
