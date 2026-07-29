

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <div class="page-title">
            <h1>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    style="vertical-align:middle; margin-right:8px; color:var(--primary-purple)">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Kategori
            </h1>
            <p>Perbarui nama kategori buku perpustakaan</p>
        </div>
    </div>

    <div class="card-form">
        <div
            style="display:flex; align-items:center; gap:8px; margin-bottom:24px; font-size:13px; color:var(--text-muted);">
            <a href="<?php echo e(route('admin.categories')); ?>"
                style="color:var(--primary-purple); text-decoration:none; font-weight:600;">Kategori Buku</a>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
            <span>Edit: <?php echo e($category->nama); ?></span>
        </div>

        <form method="POST" action="<?php echo e(route('admin.categories.update', $category->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-group" style="margin-bottom: 24px;">
                <label style="font-size:13px; font-weight:600; color:var(--text-muted); display:flex; align-items:center; gap:6px; margin-bottom:8px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                    </svg>
                    Nama Kategori <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="nama" value="<?php echo e(old('nama', $category->nama)); ?>" required maxlength="90" placeholder="Masukkan nama kategori"
                    style="width:100%; height:44px; padding:11px 16px; border:1.5px solid #e5e7eb; border-radius:10px; outline:none; font-size:14px; transition:all 0.3s; box-sizing:border-box;"
                    onfocus="this.style.borderColor='var(--primary-purple)'; this.style.boxShadow='0 0 0 3px rgba(0, 119, 182, 0.1)';"
                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none';">
                <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small style="color:#ef4444; margin-top:4px; display:block;"><?php echo e($message); ?></small>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-actions" style="display:flex; justify-content:flex-end; gap:12px; margin-top:28px; padding-top:20px; border-top:1px solid #f1f5f9;">
                <a href="<?php echo e(route('admin.categories')); ?>"
                    style="display:inline-flex; align-items:center; gap:6px; background:rgba(0,119,182,0.06); color:var(--primary-purple); border:1px solid rgba(0,119,182,0.15); padding:10px 18px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; transition:all 0.3s; height:42px; box-sizing:border-box;"
                    onmouseover="this.style.background='rgba(0,119,182,0.12)'; this.style.borderColor='var(--primary-purple)';"
                    onmouseout="this.style.background='rgba(0,119,182,0.06)'; this.style.borderColor='rgba(0,119,182,0.15)';">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Kembali
                </a>
                <button type="submit" class="btn-primary" style="display:inline-flex; align-items:center; gap:6px; height:42px; padding:10px 18px; border-radius:8px; border:none; font-size:14px; font-weight:600; box-sizing:border-box; cursor:pointer;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/kategori/edit.blade.php ENDPATH**/ ?>