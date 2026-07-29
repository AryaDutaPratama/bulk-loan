

<?php $__env->startSection('title', 'Pengajuan Peminjaman - Step 1'); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-header">
        <h1>Ajukan Peminjaman Buku</h1>
        <p class="subtitle">Silakan isi formulir pengajuan sirkulasi di bawah ini.</p>
    </div>

    <div class="step-indicator">
        <div class="step active">
            <div class="circle">1</div>
            <span>Data Diri</span>
        </div>
        <div class="line"></div>
        <div class="step">
            <div class="circle">2</div>
            <span>Detail Pinjam</span>
        </div>
        <div class="line"></div>
        <div class="step">
            <div class="circle">3</div>
            <span>Persetujuan</span>
        </div>
    </div>

    <form method="POST" action="<?php echo e(url('user/peminjaman/step-1')); ?>" class="glass-card card-form"
        style="max-width: 800px; margin: 0 auto;">
        <?php echo csrf_field(); ?>

        <div class="form-section">
            <h3>Data Diri Peminjam</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" placeholder="Nama lengkap Anda" required
                        value="<?php echo e(old('nama_lengkap')); ?>">
                </div>

                <div class="form-group">
                    <label>Email Peminjam</label>
                    <input type="email" name="email_peminjam" placeholder="Email aktif Anda" required
                        value="<?php echo e(old('email_peminjam', auth()->user()->email)); ?>">
                </div>

                <div class="form-group">
                    <label>NIK / NIP / NIM (No. Identitas)</label>
                    <input type="text" name="no_identitas" placeholder="Nomor NIK/NIP/NIM" required
                        value="<?php echo e(old('no_identitas')); ?>">
                </div>

                <div class="form-group">
                    <label>No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" placeholder="Nomor handphone/WA aktif" required
                        value="<?php echo e(old('no_hp')); ?>">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Jabatan (Opsional)</label>
                    <input type="text" name="jabatan_peminjam" placeholder="Jabatan di instansi Anda"
                        value="<?php echo e(old('jabatan_peminjam')); ?>">
                </div>
            </div>
        </div>

        <hr>

        <div class="form-section">
            <h3>Data Instansi</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <div class="form-group">
                    <label>Nama Instansi</label>
                    <input type="text" name="nama_instansi" placeholder="Nama sekolah/instansi/perusahaan" required
                        value="<?php echo e(old('nama_instansi')); ?>">
                </div>

                <div class="form-group">
                    <label>Jenis Instansi</label>
                    <select name="jenis_instansi" required>
                        <option value="">-- Pilih Jenis Instansi --</option>
                        <option value="Sekolah" <?php echo e(old('jenis_instansi') == 'Sekolah' ? 'selected' : ''); ?>>Sekolah /
                            Universitas</option>
                        <option value="Perusahaan" <?php echo e(old('jenis_instansi') == 'Perusahaan' ? 'selected' : ''); ?>>Perusahaan
                            / Swasta</option>
                        <option value="Pemerintahan" <?php echo e(old('jenis_instansi') == 'Pemerintahan' ? 'selected' : ''); ?>>
                            Instansi Pemerintahan</option>
                        <option value="Organisasi" <?php echo e(old('jenis_instansi') == 'Organisasi' ? 'selected' : ''); ?>>Organisasi
                            / Komunitas</option>
                    </select>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Alamat Instansi</label>
                    <textarea name="alamat_instansi" placeholder="Alamat lengkap instansi" rows="3" required><?php echo e(old('alamat_instansi')); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Email Instansi (Opsional)</label>
                    <input type="email" name="email_instansi" placeholder="Email resmi instansi"
                        value="<?php echo e(old('email_instansi')); ?>">
                </div>

                <div class="form-group">
                    <label>Telepon Instansi (Opsional)</label>
                    <input type="text" name="telepon_instansi" placeholder="No. telepon resmi instansi"
                        value="<?php echo e(old('telepon_instansi')); ?>">
                </div>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 30px;">
            <a href="<?php echo e(route('user.loan_requests.index')); ?>" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Lanjut Step 2
            </button>
        </div>
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/frontend/user/peminjaman/step-1.blade.php ENDPATH**/ ?>