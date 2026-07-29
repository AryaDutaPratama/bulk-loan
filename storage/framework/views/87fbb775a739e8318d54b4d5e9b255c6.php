

<?php $__env->startSection('content'); ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?php echo e(route('sirkulasi.returns.history')); ?>" class="text-decoration-none text-muted d-inline-flex align-items-center mb-2 returns-back-link">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Riwayat
            </a>
            <h1 class="h3 mb-1 text-dark returns-title">Detail Riwayat Pengembalian</h1>
            <p class="text-muted mb-0 returns-subtitle">Informasi sirkulasi pengembalian transaksi <strong>LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></strong></p>
        </div>
        <div>
            <span class="badge returns-status-completed">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Selesai / Dikembalikan
            </span>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-6">
            <div class="card-form h-100 returns-card">
                <div class="d-flex align-items-center mb-4">
                    <div class="returns-icon-wrapper">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                    <div>
                        <h5 class="mb-0 text-dark returns-card-title">Data Pemohon</h5>
                        <p class="text-muted mb-0 returns-card-subtitle">Identitas pribadi penanggung jawab</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Nama Lengkap</span>
                            <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->nama_lengkap ?? '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Nomor Identitas</span>
                            <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->no_identitas ?? '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Nomor HP / WhatsApp</span>
                            <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->no_hp ?? '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Email Peminjam</span>
                            <span class="text-dark returns-info-value-email"><?php echo e($loan->loanRequest->email_peminjam ?? '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 returns-approved-box">
                            <span class="text-muted returns-info-label">Disetujui Oleh (Admin)</span>
                            <span class="badge returns-approved-badge">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                <?php echo e($loan->admin->name ?? '-'); ?>

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card-form h-100 returns-card">
                <div class="d-flex align-items-center mb-4">
                    <div class="returns-icon-wrapper">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="9" y1="22" x2="9" y2="16"></line><line x1="15" y1="22" x2="15" y2="16"></line><line x1="9" y1="16" x2="15" y2="16"></line></svg>
                    </div>
                    <div>
                        <h5 class="mb-0 text-dark returns-card-title">Instansi & Sirkulasi</h5>
                        <p class="text-muted mb-0 returns-card-subtitle">Rincian instansi dan log waktu sirkulasi</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Nama Instansi</span>
                            <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->nama_instansi ?: 'Individu / Pribadi'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Jenis Instansi</span>
                            <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->jenis_instansi ?: '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Tanggal Pinjam</span>
                            <span class="text-dark returns-info-value"><?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('d M Y')); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box-success">
                            <span class="text-success d-block mb-1 returns-info-label-success">Tanggal Kembali</span>
                            <span class="text-success returns-info-value-success"><?php echo e(\Carbon\Carbon::parse($loan->updated_at)->translatedFormat('d M Y')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card-form mt-4 returns-card">
        <div class="d-flex align-items-center mb-4">
            <div class="returns-icon-wrapper">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            </div>
            <div>
                <h4 class="mb-0 text-dark returns-card-title">Rincian Pengembalian Buku</h4>
                <p class="text-muted mb-0 returns-card-subtitle">Data statistik kondisi fisik buku yang dikembalikan</p>
            </div>
        </div>

        <div class="table-responsive returns-table-responsive">
            <table class="table mb-0 returns-table">
                <thead>
                    <tr class="returns-table-header-tr">
                        <th width="5%" class="text-center returns-table-th">No</th>
                        <th class="returns-table-th" style="text-align: left;">Judul Buku / Kategori</th>
                        <th width="15%" class="text-center returns-table-th-highlight">Total Pinjam</th>
                        <th width="15%" class="text-center returns-table-th" style="color: #10b981; font-weight: 700;">Kondisi Baik</th>
                        <th width="15%" class="text-center returns-table-th" style="color: #f59e0b; font-weight: 700;">Rusak</th>
                        <th width="15%" class="text-center returns-table-th" style="color: #ef4444; font-weight: 700;">Hilang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sortedItems = $loan->items->sortBy(function ($item) {
                            $cat = $item->book->category ? $item->book->category->nama : 'ZZZ';
                            return $cat . ' - ' . $item->book->judul;
                        });
                    ?>

                    <?php $__currentLoopData = $sortedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td align="center" class="returns-table-td-num"><?php echo e($loop->iteration); ?></td>
                            <td class="returns-table-td">
                                <strong class="returns-book-title"><?php echo e($item->book->judul); ?></strong><br>
                                <span class="badge mt-1 returns-book-category">
                                    Kategori: <?php echo e(optional($item->book->category)->nama ?? '-'); ?>

                                </span>
                            </td>
                            <td align="center" class="returns-table-td-qty"><?php echo e($item->qty); ?></td>
                            <td align="center" class="returns-table-td" style="font-weight: 800; color: #10b981;"><?php echo e($item->qty_baik ?? 0); ?></td>
                            <td align="center" class="returns-table-td" style="font-weight: 800; color: #f59e0b;"><?php echo e($item->qty_rusak ?? 0); ?></td>
                            <td align="center" class="returns-table-td" style="font-weight: 800; color: #ef4444;"><?php echo e($item->qty_hilang ?? 0); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="returns-footer-actions mt-4">
        <a href="<?php echo e(route('sirkulasi.returns.history')); ?>" class="btn btn-secondary returns-btn-back">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali ke Riwayat
        </a>
        
        <a target="_blank" href="<?php echo e(route('sirkulasi.returns.cetak_bukti', $loan->loan_id)); ?>" class="btn returns-btn-danger-gradient">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            Cetak Bukti Pengembalian
        </a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/sirkulasi/returns/show.blade.php ENDPATH**/ ?>