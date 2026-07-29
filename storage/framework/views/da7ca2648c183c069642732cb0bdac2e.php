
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
                <?php if(request('bulan') && request('tahun')): ?>
                    Bulan <?php echo e(\Carbon\Carbon::create()->month(request('bulan'))->translatedFormat('F')); ?> Tahun
                    <?php echo e(request('tahun')); ?>

                <?php elseif(request('tahun')): ?>
                    Tahun <?php echo e(request('tahun')); ?>

                <?php elseif(request('bulan')): ?>
                    Bulan <?php echo e(\Carbon\Carbon::create()->month(request('bulan'))->translatedFormat('F')); ?>

                <?php else: ?>
                    KESELURUHAN
                <?php endif; ?>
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
                <?php $grandTotal = 0; ?>
                <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-center">LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></td>
                        <td><?php echo e($loan->loanRequest->nama_lengkap ?? '-'); ?></td>
                        <td><?php echo e($loan->loanRequest->nama_instansi ?: 'Individu'); ?></td>
                        <td class="text-center"><?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/y')); ?></td>
                        <td class="text-center"><?php echo e(\Carbon\Carbon::parse($loan->updated_at)->format('d/m/y')); ?></td>
                        <td class="text-center" style="font-style: italic;"><?php echo e($loan->admin->name ?? '-'); ?></td>
                        <td>
                            <ul style="margin: 0; padding-left: 15px;">
                                <?php $__currentLoopData = $loan->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item->book->judul); ?> (<?php echo e($item->qty); ?>)</li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </td>
                        <td class="text-center">
                            <strong><?php echo e($loan->items->sum('qty')); ?></strong>
                            <?php $grandTotal += $loan->items->sum('qty'); ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 20px;">Tidak ada data pada periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" style="text-align: right; font-weight: bold;">TOTAL KESELURUHAN BUKU KEMBALI:
                    </td>
                    <td class="text-center" style="font-weight: bold; font-size: 14px;"><?php echo e($grandTotal); ?></td>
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

</html><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/sirkulasi/returns/cetak-laporan.blade.php ENDPATH**/ ?>