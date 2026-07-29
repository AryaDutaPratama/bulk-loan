

<?php $__env->startSection('content'); ?>
    
    <div class="page-header">
        <div class="page-title">
            <h1>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    style="vertical-align:middle; margin-right:8px; color:var(--primary-purple)">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                    <line x1="7" y1="7" x2="7.01" y2="7"></line>
                </svg>
                Kategori Buku
            </h1>
            <p>Kelola kategori atau tema koleksi buku perpustakaan</p>
        </div>
    </div>

    
    <div class="table-card" style="margin-bottom: 20px; padding: 20px;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:16px;">
            <div
                style="width:32px; height:32px; background:linear-gradient(135deg, var(--primary-purple), var(--accent-purple)); border-radius:8px; display:flex; align-items:center; justify-content:center;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#fff" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
            <h3 style="margin:0; font-size:15px; color:var(--text-dark); font-weight:700;">Tambah Kategori Baru</h3>
        </div>

        <form action="<?php echo e(route('admin.categories.store')); ?>" method="POST"
            style="display:flex; align-items:flex-start; gap:12px; flex-wrap:wrap;">
            <?php echo csrf_field(); ?>
            <div style="flex:1; min-width:280px; display:flex; flex-direction:column;">
                <input type="text" name="nama" placeholder="Masukkan nama kategori" maxlength="90" required
                    value="<?php echo e(old('nama')); ?>"
                    style="width:100%; height:42px; padding:11px 14px; border:1.5px solid #e5e7eb; border-radius:8px; outline:none; font-size:14px; transition:0.2s; box-sizing:border-box;">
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
            <button type="submit" class="btn-primary"
                style="height:42px; display:inline-flex; align-items:center; justify-content:center; gap:8px; box-sizing:border-box; white-space:nowrap;">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Kategori
            </button>
        </form>
    </div>

    
    <div class="table-card">
        
        <?php if(session('success')): ?>
            <div class="alert-success" style="margin-bottom:16px; display:flex; align-items:center; gap:8px;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert-error" style="margin-bottom:16px; display:flex; align-items:center; gap:8px;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th style="width:60px; text-align:center;">#</th>
                    <th>Nama Kategori</th>
                    <th style="width:160px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="text-align:center; color:var(--text-muted); font-weight:500;"><?php echo e($loop->iteration); ?></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div
                                    style="width:32px; height:32px; background:rgba(0,119,182,0.08); border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                        stroke="var(--primary-purple)" stroke-width="2">
                                        <path
                                            d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z">
                                        </path>
                                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                                    </svg>
                                </div>
                                <span style="font-weight:600; color:var(--text-dark);"><?php echo e($kategori->nama); ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="action-cell">
                                
                                <a href="<?php echo e(route('admin.categories.edit', $kategori->category_id)); ?>" class="btn-edit"
                                    style="display:inline-flex; align-items:center; gap:4px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Edit
                                </a>

                                
                                <form action="<?php echo e(route('categories.destroy', $kategori->category_id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin hapus kategori ini?')" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete"
                                        style="display:inline-flex; align-items:center; gap:4px;">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" style="text-align:center; padding:40px 20px;">
                            <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="#d1d5db"
                                stroke-width="1.5" style="display:block; margin:0 auto 10px;">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z">
                                </path>
                            </svg>
                            <span style="color:#9ca3af; font-size:14px;">Belum ada kategori tersedia</span>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/kategori/index.blade.php ENDPATH**/ ?>