
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan Peminjaman - LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></title>
    <style>
        /* CSS Khusus Print (Kertas A4) */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.5;
            background: #fff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #555;
        }

        .info-table {
            width: 100%;
            margin-bottom: 25px;
        }

        .info-table td {
            padding: 6px;
            vertical-align: top;
            font-size: 14px;
        }

        .info-label {
            width: 150px;
            font-weight: bold;
        }

        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .book-table th,
        .book-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }

        .book-table th {
            background-color: #f8f9fa;
            text-align: center;
            font-weight: bold;
        }

        .footer-ttd {
            width: 100%;
            margin-top: 50px;
        }

        .footer-ttd table {
            width: 100%;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
            }
        }

        /* Tombol print manual di layar */
        .btn-print {
            display: block;
            width: 220px;
            margin: 20px auto;
            padding: 12px;
            background-color: #0d6efd;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            border: 2px solid #0b5ed7;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        .btn-print:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body>

    <button onclick="window.print();" class="btn-print no-print">
        🖨️ Cetak Surat Peminjaman
    </button>

    <div class="container">
        <div class="header">
            <h2>LAMPIRAN DAFTAR JUDUL PEMINJAMAN BUKU</h2>
            <h2>PERPUSTAKAAN UMUM DAERAH KABUPATEN KARAWANG</h2>
            <p><strong>ID TRANSAKSI:</strong> LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></p>
        </div>

        <table class="info-table">
            <tr>
                <td class="info-label">Nama Peminjam</td>
                <td>: <?php echo e($loan->loanRequest->nama_lengkap ?? $loan->loanRequest->user->name); ?></td>
            </tr>
            <tr>
                <td class="info-label">Instansi</td>
                <td>: <?php echo e($loan->loanRequest->nama_instansi ?: 'Individu / Pribadi'); ?></td>
            </tr>
            <tr>
                <td class="info-label">Nomor Telepon</td>
                <td>: <?php echo e($loan->loanRequest->no_hp ?: '-'); ?></td>
            </tr>
            <tr>
                <td class="info-label">Tanggal Pinjam</td>
                <td>: <?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d F Y')); ?></td>
            </tr>
            <tr>
                <td class="info-label">Jatuh Tempo</td>
                <td>: <?php echo e(\Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->format('d F Y')); ?></td>
            </tr>
            <tr>
                <td class="info-label">Tema Pengajuan</td>
                <td>: <?php echo e($loan->loanRequest->categories->pluck('nama')->implode(', ')); ?></td>
            </tr>
            
            <tr>
                <td class="info-label">Disetujui Oleh</td>
                <td>: <strong><?php echo e($loan->admin->name ?? '-'); ?></strong> (Admin Perpustakaan)</td>
            </tr>
        </table>

        <h3 style="margin-bottom: 12px; font-size: 16px;">Daftar Rincian Buku :</h3>

        <table class="book-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul Buku</th>
                    <th width="20%">Penulis</th>
                    <th width="15%">Kategori</th>
                    <th width="10%">Qty</th>
                </tr>
            </thead>
            <tbody>
                
                <?php
                    $totalQty = 0;

                    $sortedItems = $loan->items
                        ->sortBy(function ($item) {
                            $kategori = $item->book->category ? $item->book->category->nama : 'ZZZ';
                            return $kategori . ' - ' . $item->book->judul;
                        })
                        ->values();
                ?>

                <?php $__currentLoopData = $sortedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td align="center"><?php echo e($index + 1); ?></td>
                        <td><strong><?php echo e($item->book->judul); ?></strong></td>
                        <td><?php echo e($item->book->penulis); ?></td>
                        <td align="center"><?php echo e(optional($item->book->category)->nama ?? '-'); ?></td>
                        <td align="center"><?php echo e($item->qty); ?></td>
                    </tr>
                    <?php $totalQty += $item->qty; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" align="right"><strong>Total Keseluruhan :</strong></td>
                    <td align="center"><strong><?php echo e($totalQty); ?> Buku</strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="footer-ttd">
            <table>
                <tr>
                    <td width="50%">
                        <p>Peminjam,</p>
                        <br><br><br><br>
                        <p><strong>(<?php echo e($loan->loanRequest->nama_lengkap ?? '.....................................'); ?>)</strong>
                        </p>
                    </td>
                    <td width="50%">
                        <p>Petugas Perpustakaan,</p>
                        <br><br><br><br>
                        
                        <p><strong>(<?php echo e($loan->admin->name ?? '.....................................'); ?>)</strong></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>
<?php /**PATH C:\laravel\bulk_loan\resources\views/backend/sirkulasi/returns/cetak.blade.php ENDPATH**/ ?>