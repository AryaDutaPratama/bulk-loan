<?php $__env->startSection('title', 'Profil Pengguna'); ?>

<?php $__env->startSection('content'); ?>
    <div class="dashboard-header mb-4">
        <div class="header-left">
            <h1 class="welcome-title">Pengaturan Profil 👤</h1>
            <p class="welcome-subtitle">Kelola informasi pribadi dan keamanan akun Anda di sini.</p>
        </div>
    </div>

    <?php if(session('success_profile')): ?>
        <div class="alert alert-success mb-4"
            style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px;">
            ✅ <?php echo e(session('success_profile')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('success_password')): ?>
        <div class="alert alert-success mb-4"
            style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px;">
            ✅ <?php echo e(session('success_password')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error_password')): ?>
        <div class="alert alert-danger mb-4" style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 10px;">
            ❌ <?php echo e(session('error_password')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-4"
            style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 10px;">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4" style="display: flex; gap: 20px; flex-wrap: wrap;">

        
        <div class="col-md-7" style="flex: 1; min-width: 300px;">
            <div class="glass-card"
                style="padding: 30px; border-radius: 16px; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <h3
                    style="font-size: 18px; font-weight: 700; margin-bottom: 20px; color: #1e293b; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                    Informasi Pribadi</h3>

                <form action="<?php echo e(route('user.profile.update')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Nama
                            Lengkap</label>
                        <input type="text" name="name" maxlength="30" value="<?php echo e(old('name', $user->name)); ?>"
                            class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;"
                            required>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Alamat
                            Email</label>
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc;"
                            readonly>
                        <small style="color: #64748b;">Email tidak dapat diubah secara mandiri.</small>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">No.
                            Identitas (KTP/NIM/NIP)</label>
                        <input type="text" name="no_identitas" maxlength="30"
                            value="<?php echo e(old('no_identitas', $user->no_identitas)); ?>" class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Asal
                            Instansi/Universitas</label>
                        <input type="text" name="instansi" maxlength="60" value="<?php echo e(old('instansi', $user->instansi)); ?>"
                            class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Nomor
                            Handphone/WhatsApp</label>
                        <input type="text" name="no_hp" maxlength="20" value="<?php echo e(old('no_hp', $user->no_hp)); ?>"
                            class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Alamat
                            Lengkap</label>
                        <textarea name="alamat" class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; height: 80px;"><?php echo e(old('alamat', $user->alamat)); ?></textarea>
                    </div>

                    <button type="submit"
                        style="background: #4f46e5; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%;">
                        💾 Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>

        
        <div class="col-md-5" style="flex: 1; min-width: 300px;">
            <div class="glass-card"
                style="padding: 30px; border-radius: 16px; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <h3
                    style="font-size: 18px; font-weight: 700; margin-bottom: 20px; color: #1e293b; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                    Ubah Kata Sandi</h3>

                <form action="<?php echo e(route('user.profile.password')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Password
                            Saat Ini</label>
                        <input type="password" name="current_password" class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;"
                            required>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Password
                            Baru</label>
                        <input type="password" name="new_password" class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;"
                            required>
                        <small style="color: #64748b;">Minimal 6 karakter.</small>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label
                            style="font-weight: 600; color: #475569; font-size: 13px; margin-bottom: 5px; display: block;">Konfirmasi
                            Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control"
                            style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px;"
                            required>
                    </div>

                    <button type="submit"
                        style="background: #1e293b; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%;">
                        🔒 Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/frontend/user/profile.blade.php ENDPATH**/ ?>