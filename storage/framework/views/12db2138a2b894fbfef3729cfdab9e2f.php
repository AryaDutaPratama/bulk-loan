

<?php $__env->startSection('content'); ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>

                        <td><?php echo e($item->nama_lengkap ?? '-'); ?></td>
                        <td><?php echo e($item->nama_instansi ?? '-'); ?></td>



                        <td>
                            <?php echo e($item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-'); ?>

                        </td>

                        <td>
                            <?php echo e($item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') : '-'); ?>

                        </td>

                        <td>
                            <?php
                                $status = $item->status;
                            ?>

                            <span class="badge <?php echo e($item->status); ?>">
                                <?php echo e(strtoupper($item->status)); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" align="center">
                            Belum ada riwayat
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/backend/sirkulasi/returns/history-all.blade.php ENDPATH**/ ?>