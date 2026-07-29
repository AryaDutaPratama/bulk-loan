

<?php $__env->startSection('content'); ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td align="center"><?php echo e($loop->iteration); ?></td>

                        
                        <td>
                            <span
                                style="font-weight: 600;"><?php echo e(\Carbon\Carbon::parse($request->created_at)->format('d M Y')); ?></span><br>
                            <small style="color: #6c757d;"><?php echo e(\Carbon\Carbon::parse($request->created_at)->format('H:i')); ?>

                                WIB</small>
                        </td>

                        
                        <td>
                            <span
                                style="font-weight: 600; font-size: 15px;"><?php echo e($request->nama_lengkap ?? $request->user->name); ?></span><br>
                            <small style="color: #6c757d;">
                                <i class="fa fa-building" style="margin-right: 4px;"></i>
                                <?php echo e($request->nama_instansi ? $request->nama_instansi : 'Individu / Pribadi'); ?>

                            </small>
                        </td>

                        
                        <td>
                            <span style="font-weight: bold; color: #0d6efd; font-size: 14px;">
                                <?php echo e($request->jumlah_buku); ?> Buku
                            </span><br>
                            <small style="color: #6c757d;">
                                Tema: <?php echo e($request->categories->pluck('nama')->implode(', ')); ?>

                            </small>
                        </td>

                        
                        <td align="center">
                            <?php if($request->surat_pengajuan): ?>
                                <a href="<?php echo e(asset('storage/' . $request->surat_pengajuan)); ?>" target="_blank"
                                    class="btn-detail" style="text-decoration: none; display: inline-block;">
                                    Lihat PDF
                                </a>
                            <?php else: ?>
                                <span style="color: #dc3545; font-weight: bold;">-</span>
                            <?php endif; ?>
                        </td>

                        
                        <td class="action-cell" align="center">
                            <form action="<?php echo e(route('sirkulasi.approvals.step1', $request->id)); ?>" style="display:inline">
                                <button class="btn-primary">Verifikasi</button>
                            </form>

                            <form action="<?php echo e(route('sirkulasi.approvals.reject', $request->id)); ?>" method="POST"
                                style="display:inline" onsubmit="return confirm('Yakin ingin menolak permohonan ini?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button class="btn-delete">Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" align="center" style="padding: 30px; color: #6c757d;">
                            <i>Belum ada permohonan yang masuk saat ini.</i>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/backend/sirkulasi/approvals/index.blade.php ENDPATH**/ ?>