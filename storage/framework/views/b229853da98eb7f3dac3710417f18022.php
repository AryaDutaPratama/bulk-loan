

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Peminjaman Aktif</h1>
        <p>Daftar peminjaman yang sedang berjalan</p>
    </div>
    
    <div class="table-card" style="margin-bottom: 20px; padding: 20px;">
        <form method="GET" action="<?php echo e(route('sirkulasi.returns.index')); ?>" class="filter-form"
            style="display: flex; gap: 10px; align-items: center;">
            <div style="position: relative; flex: 1;">
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>"
                    placeholder="Cari ID Peminjaman, Nama, atau Instansi..." class="search-input"
                    style="width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: all 0.3s;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#9ca3af" stroke-width="2"
                    style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%);">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <button type="submit" class="btn-primary" style="border-radius: 10px; padding: 12px 24px;">Cari</button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('sirkulasi.returns.index')); ?>" class="btn-secondary"
                    style="border-radius: 10px; padding: 12px 20px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">ID Peminjaman</th>
                    <th width="20%">Instansi</th>
                    <th width="20%">Peminjam</th>
                    <th width="10%">Jumlah Buku</th>
                    <th width="10%">Status</th>
                    <th width="20%" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td align="center"><?php echo e($index + 1); ?></td>

                        <td>
                            <strong>LOAN-<?php echo e(str_pad($loan->id, 4, '0', STR_PAD_LEFT)); ?></strong>
                        </td>

                        <td>
                            <?php echo e($loan->loanRequest->nama_instansi ?: 'Individu / Pribadi'); ?>

                        </td>

                        <td>
                            <span style="font-weight: 600;"><?php echo e($loan->loanRequest->nama_lengkap); ?></span>
                        </td>

                        <td align="center" style="font-weight: 600; font-size: 13px; color: var(--text-dark);">
                            <?php echo e($loan->items->sum('qty')); ?> Buku
                        </td>

                        <td align="center">
                            <span class="badge on_loan">
                                Aktif
                            </span>
                        </td>

                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">

                                
                                <?php if($loan->bast_admin): ?>
                                    <a href="<?php echo e(asset('storage/' . $loan->bast_admin)); ?>" target="_blank"
                                        class="btn-success" style="display: inline-flex; align-items: center; gap: 6px;">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <polyline points="10 9 9 9 8 9"></polyline>
                                        </svg>
                                        Lihat BAST
                                    </a>
                                <?php endif; ?>

                                
                                <a href="<?php echo e(route('sirkulasi.returns.cetak', $loan->id)); ?>" target="_blank"
                                    class="btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polygon points="6 9 6 2 18 2 18 9"></polygon>
                                        <path
                                            d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                        </path>
                                        <rect x="6" y="14" width="12" height="8"></rect>
                                    </svg>
                                    Cetak Detail
                                </a>

                                
                                <a href="<?php echo e(route('sirkulasi.returns.step1', $loan->id)); ?>" class="btn-primary"
                                    style="display: inline-flex; align-items: center; gap: 6px;">
                                    Proses Pengembalian
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" align="center" style="padding: 30px; color: #6c757d;">
                            <i>Tidak ada peminjaman aktif saat ini.</i>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/backend/sirkulasi/returns/index.blade.php ENDPATH**/ ?>