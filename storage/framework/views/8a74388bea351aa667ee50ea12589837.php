

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark" style="font-weight: 700;">Manajemen Akses Admin</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Tambah, hapus, dan atur hak akses pegawai perpustakaan</p>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        
        <div class="col-12">
            <div class="card-form"
                style="background: #fff; border-radius: 16px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                <h5 class="mb-4" style="font-weight: 700; font-size: 16px;">+ Buat Akun Baru</h5>
                <form action="<?php echo e(route('admin.management.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap"
                            maxlength="30" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email"
                            maxlength="50" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter"
                            required>
                    </div>
                    <div class="mb-4">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Pilih Hak Akses (Role)</label>
                        <select name="role" class="form-control" required>
                            <option value="admin">Admin Reguler (Hanya Sirkulasi)</option>
                            <option value="super_admin">Super Admin (Akses Penuh)</option>
                        </select>
                    </div>
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary w-100"
                        style="font-weight: 600; border-radius: 8px;">Simpan Akun</button>
                </form>
            </div>
        </div>

        
        <div class="col-12">
            <div class="table-card"
                style="background: #fff; border-radius: 16px; padding: 0; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                <table class="table mb-0">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 16px;">Nama & Email</th>
                            <th style="padding: 16px;">Hak Akses (Role)</th>
                            <th style="padding: 16px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td style="padding: 16px;">
                                    <strong><?php echo e($adm->name); ?></strong><br>
                                    <small class="text-muted"><?php echo e($adm->email); ?></small>
                                </td>
                                <td style="padding: 16px;">
                                    <?php if($adm->role === 'super_admin'): ?>
                                        <span class="badge bg-danger" style="padding: 6px 10px;">Super Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary" style="padding: 6px 10px;">Admin Reguler</span>
                                    <?php endif; ?>
                                </td>
                               <td style="padding: 16px; text-align: center;">
                                    <form action="<?php echo e(route('admin.management.destroy', $adm->admin_id)); ?>" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            style="font-weight: bold;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/admin_management/index.blade.php ENDPATH**/ ?>