

<?php $__env->startSection('content'); ?>
    
    <div class="page-header">
        <div class="page-title">
            <h1>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    style="vertical-align:middle; margin-right:8px; color:var(--primary-purple)">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                Data Buku
            </h1>
            <p>Daftar seluruh koleksi buku pinjam pakai perpustakaan</p>
        </div>
    </div>

    
    <div class="table-card"
        style="padding: 18px 25px; margin-bottom: 20px; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
        <form method="GET" action="<?php echo e(route('admin.books')); ?>" class="filter-form" style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; flex:1;">
            <div style="position:relative; width: 280px; max-width: 100%;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#9ca3af" stroke-width="2"
                    style="position:absolute; left:12px; top:50%; transform:translateY(-50%)">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                    placeholder="Cari judul atau penulis..." class="search-input" style="padding-left:38px; width:100%; height:42px; box-sizing:border-box;">
            </div>
            <select name="category_id" class="search-input" style="width:180px; height:42px; box-sizing:border-box;">
                <option value="">Semua Kategori</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->nama); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn-primary" style="height:42px; display:inline-flex; align-items:center; justify-content:center; box-sizing:border-box;">Filter</button>
            <?php if(request('search') || request('category_id')): ?>
                <a href="<?php echo e(route('admin.books')); ?>" class="btn-secondary" style="height:42px; display:inline-flex; align-items:center; justify-content:center; box-sizing:border-box; text-decoration:none;">Reset</a>
            <?php endif; ?>
        </form>
        <a href="<?php echo e(route('admin.books.create')); ?>" class="btn-primary"
            style="white-space:nowrap; display:inline-flex; align-items:center; justify-content:center; gap:6px; height:42px; box-sizing:border-box; text-decoration:none;">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Buku
        </a>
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
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th style="width:35%">Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th style="text-align:center">Tersedia</th>
                    <th style="text-align:center">Dipinjam</th>
                    <th style="text-align:center">Total</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <span style="font-weight:600; color:var(--text-dark);"><?php echo e($book->judul); ?></span>
                        </td>
                        <td style="color:var(--text-muted);"><?php echo e($book->penulis); ?></td>
                        <td>
                            <?php if(optional($book->category)->nama): ?>
                                <span
                                    style="background:rgba(0,119,182,0.08); color:var(--primary-purple); padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600;">
                                    <?php echo e($book->category->nama); ?>

                                </span>
                            <?php else: ?>
                                <span style="color:#9ca3af;">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <span
                                style="font-weight:700; color:<?php echo e($book->jumlah_total - $book->jumlah_dipinjam > 0 ? '#059669' : '#dc2626'); ?>;">
                                <?php echo e($book->jumlah_total - $book->jumlah_dipinjam); ?>

                            </span>
                        </td>
                        <td style="text-align:center; font-weight:600; color:var(--text-muted);">
                            <?php echo e($book->jumlah_dipinjam); ?></td>
                        <td style="text-align:center; font-weight:700; color:var(--text-dark);"><?php echo e($book->jumlah_total); ?>

                        </td>
                        <td>
                            <div class="action-cell">
                                <a href="<?php echo e(route('admin.books.show', $book->id)); ?>" class="btn-detail"
                                    style="display:inline-flex; align-items:center; gap:4px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    Detail
                                </a>
                                <a href="<?php echo e(route('admin.books.edit', $book->id)); ?>" class="btn-edit"
                                    style="display:inline-flex; align-items:center; gap:4px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Edit
                                </a>
                                <form action="<?php echo e(route('admin.books.destroy', $book->id)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin hapus buku ini?')" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete"
                                        style="display:inline-flex; align-items:center; gap:4px;">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                            <path d="M10 11v6M14 11v6"></path>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:50px 20px;">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#d1d5db"
                                stroke-width="1.5" style="display:block; margin:0 auto 12px;">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            <span style="color:#9ca3af; font-size:14px;">Data buku tidak ditemukan</span>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/backend/books/index.blade.php ENDPATH**/ ?>