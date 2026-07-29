

<?php $__env->startSection('title', 'Detail Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <div>
            <h1>Detail Pengajuan Peminjaman</h1>
            <p class="subtitle">Informasi lengkap terkait permohonan sirkulasi Anda.</p>
        </div>
        <div>
            <span class="badge badge-<?php echo e($loanRequest->status); ?>">
                <?php echo e(strtoupper($loanRequest->status)); ?>

            </span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 30px;">

        
        <div class="glass-card" style="padding: 25px;">
            <h3
                style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid var(--primary-purple); padding-left: 10px;">
                Data Peminjam
            </h3>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Nama Lengkap</span>
                    <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->nama_lengkap); ?></strong>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Email</span>
                    <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->email_peminjam); ?></strong>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">No. Identitas</span>
                    <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->no_identitas); ?></strong>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">No. HP / WA</span>
                    <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->no_hp); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding-bottom: 5px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Jabatan</span>
                    <strong
                        style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->jabatan_peminjam ?? '-'); ?></strong>
                </div>
            </div>
        </div>

        
        <div class="glass-card" style="padding: 25px;">
            <h3
                style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid var(--primary-purple); padding-left: 10px;">
                Data Instansi
            </h3>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Nama Instansi</span>
                    <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->nama_instansi); ?></strong>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Jenis Instansi</span>
                    <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->jenis_instansi); ?></strong>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Telepon</span>
                    <strong
                        style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->telepon_instansi ?? '-'); ?></strong>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Email Instansi</span>
                    <strong
                        style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->email_instansi ?? '-'); ?></strong>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px; padding-bottom: 5px;">
                    <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Alamat Instansi</span>
                    <strong
                        style="font-size: 13px; color: var(--text-dark); line-height: 1.4;"><?php echo e($loanRequest->alamat_instansi); ?></strong>
                </div>
            </div>
        </div>

        
        <div class="glass-card" style="padding: 25px; grid-column: 1 / -1;">
            <h3
                style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid var(--primary-purple); padding-left: 10px;">
                Detail Rencana Peminjaman Buku
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
                <div
                    style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                    <span
                        style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal
                        Pengajuan</span>
                    <strong
                        style="font-size: 14.5px; color: var(--text-dark);"><?php echo e($loanRequest->created_at->format('d M Y')); ?></strong>
                </div>
                <div
                    style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                    <span
                        style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Rencana
                        Tanggal Pinjam</span>
                    <strong style="font-size: 14.5px; color: var(--text-dark);">
                        <?php echo e($loanRequest->tanggal_pinjam ? \Carbon\Carbon::parse($loanRequest->tanggal_pinjam)->format('d M Y') : '-'); ?>

                    </strong>
                </div>
                <div
                    style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                    <span
                        style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Jumlah
                        & Durasi</span>
                    <strong style="font-size: 14.5px; color: var(--text-dark);">
                        <?php echo e($loanRequest->jumlah_buku); ?> Buku (<?php echo e($loanRequest->durasi_peminjaman); ?> Hari)
                    </strong>
                </div>
                <div
                    style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                    <span
                        style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal
                        Harus Kembali</span>
                    <strong style="font-size: 14.5px; color: var(--text-dark);">
                        <?php if(optional($loanRequest->loan)->tanggal_jatuh_tempo): ?>
                            <?php echo e(\Carbon\Carbon::parse($loanRequest->loan->tanggal_jatuh_tempo)->format('d M Y')); ?>

                        <?php elseif($loanRequest->tanggal_pinjam && $loanRequest->durasi_peminjaman): ?>
                            <?php echo e(\Carbon\Carbon::parse($loanRequest->tanggal_pinjam)->addDays($loanRequest->durasi_peminjaman)->format('d M Y')); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </strong>
                </div>
            </div>

            <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 15px;">
                <?php if($loanRequest->categories->count() > 0): ?>
                    <div>
                        <span
                            style="color: var(--text-muted); font-size: 13px; font-weight: 600; display: block; margin-bottom: 8px;">Tema
                            / Kategori Buku yang Dipilih:</span>
                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                            <?php $__currentLoopData = $loanRequest->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span
                                    style="background: var(--light-lavender); color: var(--primary-purple); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 30px; border: 1px solid rgba(0, 119, 182, 0.15);">
                                    <?php echo e($cat->nama); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($loanRequest->surat_pengajuan): ?>
                    <div style="margin-top: 10px;">
                        <a href="<?php echo e(asset('storage/' . $loanRequest->surat_pengajuan)); ?>" target="_blank"
                            class="btn-detail" style="display: inline-flex; align-items: center; gap: 8px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            Buka Surat Pengajuan (PDF)
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    
    <div class="form-actions" style="margin-top: 25px;">
        <a href="<?php echo e(route('user.loan_requests.index')); ?>" class="btn-secondary">
            &larr; Kembali ke Daftar
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/frontend/user/peminjaman/show.blade.php ENDPATH**/ ?>