@extends('frontend.user.layouts.app')

@section('content')
    <div class="page-header">
        <h1>Peminjaman Buku</h1>
        <a href="{{ route('user.peminjaman.step1') }}" class="btn-primary">
            + Ajukan Peminjaman
        </a>
    </div>

    <div class="card">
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
                            @if(optional($item->loan)->tanggal_pinjam)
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
                            @if(optional($item->loan)->tanggal_jatuh_tempo)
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
                                $statusClass = $item->status; // default: pending, approved, rejected

                                // Jika permohonan disetujui, kita intip status peminjaman fisiknya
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

                            <span class="badge badge-{{ $statusClass }}"
                                style="padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 12px;
                                {{ $statusClass == 'pending' ? 'background-color: #ffc107; color: #000;' : '' }}
                                {{ $statusClass == 'rejected' ? 'background-color: #dc3545; color: white;' : '' }}
                                {{ $statusClass == 'approved' ? 'background-color: #0dcaf0; color: #000;' : '' }}
                                {{ $statusClass == 'on-loan' ? 'background-color: #0d6efd; color: white;' : '' }}
                                {{ $statusClass == 'returned' ? 'background-color: #198754; color: white;' : '' }}
                            ">
                                {{ $statusText }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td style="white-space: nowrap;">
                            <a href="{{ route('user.loan_requests.show', $item->id) }}" class="btn-detail"
                                style="padding: 5px 10px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px;">
                                Detail
                            </a>

                            <form action="{{ route('user.loan_requests.destroy', $item->id) }}" method="POST"
                                style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"
                                    style="padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 4px; font-size: 13px; cursor: pointer;">
                                    Hapus
                                </button>
                            </form>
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
@endsection
