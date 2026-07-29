{{-- Cetak Laporan PDF (Keseluruhan) - Laporan Riwayat Pengembalian Buku --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengembalian Buku</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
        }

        /* KOP SURAT */
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-surat h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .judul-laporan {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        /* TABEL DATA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #e9ecef;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        /* TTD */
        .ttd-container {
            width: 100%;
            margin-top: 40px;
        }

        .ttd-box {
            float: right;
            width: 300px;
            text-align: center;
        }

        @media print {
            @page {
                size: landscape;
                margin: 15mm;
            }

            body {
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="kop-surat">
            <h1>PERPUSTAKAAN DAERAH / INSTANSI</h1>
            <p>Jl. Contoh Alamat Resmi No. 123, Kota, Provinsi - Kode Pos 12345</p>
            <p>Email: admin@perpustakaan.com | Telp: (021) 12345678</p>
        </div>

        <div class="judul-laporan">
            LAPORAN RIWAYAT PENGEMBALIAN BUKU
            <br>
            <span style="font-size: 12px; font-weight: normal;">
                PERIODE:
                @if (request('bulan') && request('tahun'))
                    Bulan {{ \Carbon\Carbon::create()->month(request('bulan'))->translatedFormat('F') }} Tahun
                    {{ request('tahun') }}
                @elseif(request('tahun'))
                    Tahun {{ request('tahun') }}
                @elseif(request('bulan'))
                    Bulan {{ \Carbon\Carbon::create()->month(request('bulan'))->translatedFormat('F') }}
                @else
                    KESELURUHAN
                @endif
            </span>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="3%">No</th>
                    <th width="10%">ID Transaksi</th>
                    <th width="15%">Nama Peminjam</th>
                    <th width="12%">Instansi</th>
                    <th width="8%">Tgl Pinjam</th>
                    <th width="8%">Tgl Kembali</th>
                    <th width="12%">Admin Penyetuju</th>
                    <th width="27%">Rincian Buku</th>
                    <th width="5%">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @forelse ($loans as $loan)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">LOAN-{{ str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $loan->loanRequest->nama_lengkap ?? '-' }}</td>
                        <td>{{ $loan->loanRequest->nama_instansi ?: 'Individu' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($loan->updated_at)->format('d/m/y') }}</td>
                        <td class="text-center" style="font-style: italic;">{{ $loan->admin->name ?? '-' }}</td>
                        <td>
                            <ul style="margin: 0; padding-left: 15px;">
                                @foreach ($loan->items as $item)
                                    <li>{{ $item->book->judul }} ({{ $item->qty }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-center">
                            <strong>{{ $loan->items->sum('qty') }}</strong>
                            @php $grandTotal += $loan->items->sum('qty'); @endphp
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 20px;">Tidak ada data pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" style="text-align: right; font-weight: bold;">TOTAL KESELURUHAN BUKU KEMBALI:
                    </td>
                    <td class="text-center" style="font-weight: bold; font-size: 14px;">{{ $grandTotal }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="ttd-container">
            <div class="ttd-box">
                <p>Mengetahui,</p>
                <p>Kepala / Admin Perpustakaan</p>
                <br><br><br><br>
                <p style="font-weight: bold; text-decoration: underline;">( ......................................... )
                </p>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>