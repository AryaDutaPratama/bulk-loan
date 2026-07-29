
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Bukti Pengembalian - LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 20px;
            font-size: 14px;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        table.data th {
            background-color: #f8f9fa;
            text-align: center;
            font-weight: bold;
        }

        .ttd-box {
            width: 100%;
            margin-top: 50px;
            text-align: center;
        }

        .ttd-box td {
            width: 50%;
            padding-top: 20px;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <button onclick="window.print();" class="no-print"
        style="margin-bottom: 20px; padding: 10px 20px; background: #0d6efd; color: #fff; border: none; cursor: pointer; font-weight: bold;">🖨️
        Cetak PDF</button>

    <div class="kop-surat">
        <h2>TANDA TERIMA PENGEMBALIAN BUKU</h2>
        <p><strong>ID TRANSAKSI: LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></strong></p>
    </div>

    <table class="info-table">
        <tr>
            <td width="150"><strong>Nama Peminjam</strong></td>
            <td>: <?php echo e($loan->loanRequest->nama_lengkap ?? '-'); ?></td>
            <td width="150"><strong>Tanggal Pinjam</strong></td>
            <td>: <?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d F Y')); ?></td>
        </tr>
        <tr>
            <td><strong>Instansi</strong></td>
            <td>: <?php echo e($loan->loanRequest->nama_instansi ?: 'Individu'); ?></td>
            <td><strong>Tanggal Kembali</strong></td>
            <td>: <?php echo e(\Carbon\Carbon::parse($loan->updated_at)->format('d F Y')); ?></td>
        </tr>
        
        <tr>
            <td><strong>Disetujui Oleh (Admin)</strong></td>
            <td colspan="3">: <?php echo e($loan->admin->name ?? '-'); ?></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Judul Buku</th>
                <th width="20%">Kategori</th>
                <th width="10%">Pinjam</th>
                <th width="10%">Baik</th>
                <th width="10%">Rusak</th>
                <th width="10%">Hilang</th>
            </tr>
        </thead>
        <tbody>
            
            <?php
            $sortedItems = $loan->items
            ->sortBy(function ($item) {
            $cat = $item->book->category ? $item->book->category->nama : 'ZZZ';
            return $cat . ' - ' . $item->book->judul;
            })
            ->values();
            ?>

            <?php $__currentLoopData = $sortedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td align="center"><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($item->book->judul); ?></td>
                <td align="center"><?php echo e(optional($item->book->category)->nama ?? '-'); ?></td>
                <td align="center"><strong><?php echo e($item->qty); ?></strong></td>
                <td align="center"><?php echo e($item->qty_baik ?? 0); ?></td>
                <td align="center"><?php echo e($item->qty_rusak ?? 0); ?></td>
                <td align="center"><?php echo e($item->qty_hilang ?? 0); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <table class="ttd-box">
        <tr>
            <td>
                <p>Peminjam,</p>
                <br><br><br><br>
                <p><strong>(<?php echo e($loan->loanRequest->nama_lengkap ?? '.......................'); ?>)</strong></p>
            </td>
            <td>
                <p>Petugas Perpustakaan,</p>
                <br><br><br><br>
                <p><strong>(.......................................)</strong></p>
            </td>
        </tr>
    </table>
</body>

</html><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/sirkulasi/returns/cetak-bukti.blade.php ENDPATH**/ ?>