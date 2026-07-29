

<?php $__env->startSection('content'); ?>
    
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div class="page-title">
            <h1>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    style="vertical-align:middle; margin-right:8px; color:var(--primary-purple)">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                Detail Buku
            </h1>
            <p>Informasi lengkap koleksi buku perpustakaan</p>
        </div>
        <a href="<?php echo e(route('admin.books')); ?>" class="btn-secondary"
            style="display:inline-flex; align-items:center; gap:6px;">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            Kembali
        </a>
    </div>

    
    <div class="card-form" style="max-width:640px;">
        
        <div
            style="display:flex; align-items:center; gap:16px; padding:20px; background:linear-gradient(135deg, rgba(0,119,182,0.06), rgba(0,180,216,0.04)); border-radius:12px; margin-bottom:24px; border:1px solid rgba(0,119,182,0.1);">
            <div
                style="width:52px; height:52px; background:linear-gradient(135deg, var(--primary-purple), var(--accent-purple)); border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <div>
                <div style="font-size:18px; font-weight:700; color:var(--text-dark);"><?php echo e($book->judul); ?></div>
                <div style="font-size:13px; color:var(--text-muted); margin-top:3px;">oleh <?php echo e($book->penulis); ?></div>
            </div>
        </div>

        
        <div style="display:flex; flex-direction:column; gap:0;">
            <div style="display:flex; align-items:center; padding:14px 0;">
                <div
                    style="width:40%; display:flex; align-items:center; gap:8px; color:var(--text-muted); font-weight:600; font-size:13px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Judul Buku
                </div>
                <div style="width:60%; color:var(--text-dark); font-size:14px;"><?php echo e($book->judul); ?></div>
            </div>

            <div style="display:flex; align-items:center; padding:14px 0; border-top:1px solid #f1f5f9;">
                <div
                    style="width:40%; display:flex; align-items:center; gap:8px; color:var(--text-muted); font-weight:600; font-size:13px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Penulis
                </div>
                <div style="width:60%; color:var(--text-dark); font-size:14px;"><?php echo e($book->penulis); ?></div>
            </div>

            <div style="display:flex; align-items:center; padding:14px 0; border-top:1px solid #f1f5f9;">
                <div
                    style="width:40%; display:flex; align-items:center; gap:8px; color:var(--text-muted); font-weight:600; font-size:13px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    Kategori
                </div>
                <div style="width:60%; color:var(--text-dark); font-size:14px;"><?php echo e(optional($book->category)->nama ?? '—'); ?>

                </div>
            </div>
        </div>

        
        <div
            style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-top:20px; padding-top:20px; border-top:1px solid #f1f5f9;">
            <div style="text-align:center; padding:16px; background:#f0fdf4; border-radius:10px;">
                <div style="font-size:26px; font-weight:800; color:#059669;">
                    <?php echo e($book->jumlah_total - $book->jumlah_dipinjam); ?></div>
                <div style="font-size:11px; color:#6b7280; margin-top:4px; font-weight:600;">TERSEDIA</div>
            </div>
            <div style="text-align:center; padding:16px; background:#fffbeb; border-radius:10px;">
                <div style="font-size:26px; font-weight:800; color:#d97706;"><?php echo e($book->jumlah_dipinjam); ?></div>
                <div style="font-size:11px; color:#6b7280; margin-top:4px; font-weight:600;">DIPINJAM</div>
            </div>
            <div style="text-align:center; padding:16px; background:rgba(0,119,182,0.06); border-radius:10px;">
                <div style="font-size:26px; font-weight:800; color:var(--primary-purple);"><?php echo e($book->jumlah_total); ?></div>
                <div style="font-size:11px; color:#6b7280; margin-top:4px; font-weight:600;">TOTAL</div>
            </div>
        </div>

        
        <div
            style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:20px; border-top:1px solid #f1f5f9;">
            <a href="<?php echo e(route('admin.books.edit', $book->book_id)); ?>" class="btn-edit"
                style="display:inline-flex; align-items:center; gap:6px;">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Buku
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laravel\bulk_loan\resources\views/backend/books/show.blade.php ENDPATH**/ ?>