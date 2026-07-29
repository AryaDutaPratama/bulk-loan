

<?php $__env->startSection('title', 'Pengajuan Peminjaman - Langkah 3'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1>Persetujuan & Unggah Dokumen</h1>
    <p class="subtitle">Unggah surat resmi permohonan peminjaman buku untuk menyelesaikan proses.</p>
</div>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <strong>Oops! Ada beberapa kesalahan input:</strong>
    <ul>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<div class="step-indicator">
    <div class="step done">
        <div class="circle">1</div>
        <span>Data Diri</span>
    </div>
    <div class="line"></div>
    <div class="step done">
        <div class="circle">2</div>
        <span>Detail Pinjam</span>
    </div>
    <div class="line"></div>
    <div class="step active">
        <div class="circle">3</div>
        <span>Persetujuan</span>
    </div>
</div>

<form method="POST" action="<?php echo e(route('user.peminjaman.step3.store')); ?>" enctype="multipart/form-data" class="glass-card card-form" style="max-width: 800px; margin: 0 auto;">
    <?php echo csrf_field(); ?>

    <div class="form-group">
        <label>Surat Pengajuan Resmi (Format PDF, Maks. 2MB)</label>
        <input type="file" name="surat_pengajuan" accept="application/pdf" required>
        <small style="color: var(--text-muted); display: block; margin-top: -10px; margin-bottom: 20px;">
            Pastikan surat bertanda tangan basah dan berstempel resmi dari instansi terkait.
        </small>
    </div>

    <div class="form-group">
        <label class="checkbox">
            <input type="checkbox" name="setuju_syarat" value="1" required>
            <span>Saya menyetujui seluruh syarat dan ketentuan peminjaman buku Perpustakaan Karawang secara bertanggung jawab.</span>
        </label>
    </div>

    <div class="form-actions" style="margin-top: 30px;">
        <a href="<?php echo e(route('user.peminjaman.step2')); ?>" class="btn-secondary">
            Kembali ke Step 2
        </a>
        <button type="submit" class="btn-primary">
            Kirim Pengajuan
        </button>
    </div>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/frontend/user/peminjaman/step-3.blade.php ENDPATH**/ ?>