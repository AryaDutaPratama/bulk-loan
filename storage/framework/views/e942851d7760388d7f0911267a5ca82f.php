

<?php $__env->startSection('content'); ?>
    <div class="login-bg">
        <!-- Floating Bubbles -->
        <span class="bubble" style="width: 80px; height: 80px; left: 8%; animation-duration: 18s; animation-delay: 0s;"></span>
        <span class="bubble" style="width: 120px; height: 120px; left: 22%; animation-duration: 25s; animation-delay: 2s;"></span>
        <span class="bubble" style="width: 60px; height: 60px; left: 38%; animation-duration: 15s; animation-delay: 5s;"></span>
        <span class="bubble" style="width: 90px; height: 90px; left: 52%; animation-duration: 22s; animation-delay: 1s;"></span>
        <span class="bubble" style="width: 140px; height: 140px; left: 68%; animation-duration: 28s; animation-delay: 7s;"></span>
        <span class="bubble" style="width: 75px; height: 75px; left: 86%; animation-duration: 19s; animation-delay: 3.5s;"></span>

        <div class="login-container">
            <!-- Left Side: Branding and Illustration -->
            <div class="login-left">
                <!-- Curve divider SVG -->
                <div class="curve-divider">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M 0,0 Q 80,35 30,65 T 0,100 Z" />
                    </svg>
                </div>

                <div class="brand-header">
                    <div class="brand-logo">
                        <img src="<?php echo e(asset('images/logo_perpustakaan.png')); ?>" alt="Logo Perpustakaan">
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">PERPUSTAKAAN</span>
                        <span class="brand-subtitle">Kabupaten Karawang</span>
                    </div>
                </div>

                <div class="illustration-container">
                    <img src="<?php echo e(asset('images/login_illustration.png')); ?>" alt="Library Illustration"
                        class="illustration-img">
                </div>

                <div class="brand-footer">
                    &copy; 2026 ABF Arya-Bayu-FAkhri.
                </div>
            </div>

            <!-- Right Side: Register Form -->
            <div class="login-right">
                <div class="login-form-wrapper">
                    <h2>Daftar Akun</h2>

                    <?php if(session('error')): ?>
                        <div class="error-alert">
                            <span class="error-icon">⚠️</span>
                            <span class="error-msg"><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('user.register')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Masukkan password (min. 6 karakter)" required minlength="6">
                        </div>

                        <button type="submit" class="btn-submit">DAFTAR</button>
                    </form>

                    <div class="form-footer" style="margin-top: 25px;">
                        Sudah punya akun? <a href="<?php echo e(route('user.login')); ?>">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PinjamPakai\resources\views/frontend/user/auth/register.blade.php ENDPATH**/ ?>