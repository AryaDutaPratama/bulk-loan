

<?php $__env->startSection('content'); ?>
    
    <div class="page-header">
        <div class="page-title">
            <h1>
                <!-- <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        style="vertical-align:middle; margin-right:8px; color:var(--primary-purple)">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg> -->
                Tambah Buku
            </h1>
            <p>Masukkan data buku baru ke koleksi perpustakaan</p>
        </div>
    </div>

    <div class="card-form">
        
        <div
            style="display:flex; align-items:center; gap:8px; margin-bottom:24px; font-size:13px; color:var(--text-muted);">
            <a href="<?php echo e(route('admin.books')); ?>"
                style="color:var(--primary-purple); text-decoration:none; font-weight:600;">Data Buku</a>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
            <span>Tambah Buku</span>
        </div>

        <form action="<?php echo e(route('admin.books.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Judul Buku <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="judul" required value="<?php echo e(old('judul')); ?>" maxlength="90"
                    placeholder="Masukkan judul buku"
                    style="width:100%; padding:11px 14px; border:1.5px solid #e5e7eb; border-radius:8px; outline:none; transition:0.2s; font-size:14px;">
                <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small style="color:#ef4444;"><?php echo e($message); ?></small>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Penulis <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="penulis" placeholder="Nama penulis buku" required value="<?php echo e(old('penulis')); ?>"
                    maxlength="60"
                    style="width:100%; padding:11px 14px; border:1.5px solid #e5e7eb; border-radius:8px; outline:none; transition:0.2s; font-size:14px;">
                <?php $__errorArgs = ['penulis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small style="color:#ef4444;"><?php echo e($message); ?></small>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    Kategori <span style="color:#ef4444;">*</span>
                </label>
                <select name="category_id" required
                    style="width:100%; padding:11px 14px; border:1.5px solid #e5e7eb; border-radius:8px; outline:none; transition:0.2s; font-size:14px; background:#fff;">
                    <option value="">— Pilih Kategori —</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->category_id); ?>"
                            <?php echo e(old('category_id') == $category->category_id ? 'selected' : ''); ?>>
                            <?php echo e($category->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small style="color:#ef4444;"><?php echo e($message); ?></small>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Jumlah Eksemplar <span style="color:#ef4444;">*</span>
                </label>
                <input type="number" name="jumlah_total" min="1" placeholder="Masukkan jumlah eksemplar"
                    required value="<?php echo e(old('jumlah_total')); ?>"
                    style="width:100%; padding:11px 14px; border:1.5px solid #e5e7eb; border-radius:8px; outline:none; transition:0.2s; font-size:14px;">
                <?php $__errorArgs = ['jumlah_total'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <small style="color:#ef4444;"><?php echo e($message); ?></small>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('admin.books')); ?>" class="btn-secondary"
                    style="display:inline-flex; align-items:center; gap:6px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Batal
                </a>
                <button type="submit" class="btn-primary" style="display:inline-flex; align-items:center; gap:6px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/books/create.blade.php ENDPATH**/ ?>