

<?php $__env->startSection('title', 'Pengajuan Peminjaman - Langkah 2'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Detail Pengajuan Peminjaman</h1>
        <p class="subtitle">Tentukan jadwal, durasi, dan tema buku yang ingin dipinjam.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Silahkan Pilih Kategori:</strong>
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
        <div class="step active">
            <div class="circle">2</div>
            <span>Detail Pinjam</span>
        </div>
        <div class="line"></div>
        <div class="step">
            <div class="circle">3</div>
            <span>Persetujuan</span>
        </div>
    </div>

    <form method="POST" action="<?php echo e(route('user.peminjaman.step2.store')); ?>" class="glass-card card-form"
        style="max-width: 800px; margin: 0 auto;">
        <?php echo csrf_field(); ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <div class="form-group">
                <label>Tanggal Rencana Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required
                    value="<?php echo e(old('tanggal_pinjam', $step2['tanggal_pinjam'] ?? '')); ?>">
            </div>

            <div class="form-group">
                <label>Durasi Peminjaman (Hari)</label>
                <input type="number" id="durasi_peminjaman" name="durasi_peminjaman" min="1" max="182" placeholder="Maksimal 182 hari/6 bulan"
                    required value="<?php echo e(old('durasi_peminjaman', $step2['durasi_peminjaman'] ?? '')); ?>">

                <div id="info_kembali"
                    style="display:none; margin-top: 8px; padding: 10px; background: rgba(16, 185, 129, 0.08); border-left: 4px solid #10b981; border-radius: 6px;">
                    <small style="color: #065f46; font-weight: 600;">
                        Estimasi tanggal kembali: <span id="tgl_kembali_label"></span>
                    </small>
                </div>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Jumlah Buku yang Ingin Dipinjam</label>
                <input type="number" name="jumlah_buku" min="1" placeholder="Masukkan jumlah buku" required
                    value="<?php echo e(old('jumlah_buku', $step2['jumlah_buku'] ?? '')); ?>">
            </div>
        </div>

        <div class="form-group" style="margin-top: 10px;">
            <label>Pilih Tema / Kategori Buku (Boleh pilih lebih dari satu)</label>
            <div class="category-grid">
                <?php
                    // Ambil data array kategori dari input sebelumnya atau session
                    $selectedCategories = old('category_ids', $step2['category_ids'] ?? []);
                ?>

                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="category-item">
                        <label>
                            <input type="checkbox" name="category_ids[]" value="<?php echo e($category->category_id); ?>"
                                <?php echo e(is_array($selectedCategories) && in_array($category->category_id, $selectedCategories) ? 'checked' : ''); ?>>
                            <?php echo e($category->nama); ?>

                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['category_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <small class="text-danger" style="color: #dc2626; font-weight: 600;"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-actions" style="margin-top: 30px;">
            <a href="<?php echo e(route('user.peminjaman.step1')); ?>" class="btn-secondary">
                Kembali ke Step 1
            </a>
            <button type="submit" class="btn-primary">
                Lanjut Step 3
            </button>
        </div>
    </form>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputPinjam = document.getElementById('tanggal_pinjam');
            const inputDurasi = document.getElementById('durasi_peminjaman');
            const boxInfo = document.getElementById('info_kembali');
            const labelKembali = document.getElementById('tgl_kembali_label');

            function updateTanggalKembali() {
                const tglPinjam = inputPinjam.value;
                const durasi = parseInt(inputDurasi.value);

                if (tglPinjam && !isNaN(durasi)) {
                    let date = new Date(tglPinjam);
                    // Tambahkan durasi hari
                    date.setDate(date.getDate() + durasi);

                    // Format ke Bahasa Indonesia
                    const opsi = {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    };
                    labelKembali.innerText = date.toLocaleDateString('id-ID', opsi);

                    boxInfo.style.display = 'block';
                } else {
                    boxInfo.style.display = 'none';
                }
            }

            inputPinjam.addEventListener('change', updateTanggalKembali);
            inputDurasi.addEventListener('input', updateTanggalKembali);

            // Jalankan saat load pertama kali jika data sudah ada (dari session)
            if (inputPinjam.value && inputDurasi.value) {
                updateTanggalKembali();
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/frontend/user/peminjaman/step-2.blade.php ENDPATH**/ ?>