@extends('layouts.auth')

@section('content')
    <div class="login-bg">
        <!-- Floating Bubbles -->
        <span class="bubble"
            style="width: 80px; height: 80px; left: 8%; animation-duration: 18s; animation-delay: 0s;"></span>
        <span class="bubble"
            style="width: 120px; height: 120px; left: 22%; animation-duration: 25s; animation-delay: 2s;"></span>
        <span class="bubble"
            style="width: 60px; height: 60px; left: 38%; animation-duration: 15s; animation-delay: 5s;"></span>
        <span class="bubble"
            style="width: 90px; height: 90px; left: 52%; animation-duration: 22s; animation-delay: 1s;"></span>
        <span class="bubble"
            style="width: 140px; height: 140px; left: 68%; animation-duration: 28s; animation-delay: 7s;"></span>
        <span class="bubble"
            style="width: 75px; height: 75px; left: 86%; animation-duration: 19s; animation-delay: 3.5s;"></span>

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
                        {{-- <img src="{{ asset('images/logo_perpustakaan.png') }}" alt="Logo Perpustakaan"> --}}
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">PERPUSTAKAAN</span>
                        <span class="brand-subtitle">Kabupaten Karawang</span>
                    </div>
                </div>

                <div class="illustration-container">
                    <img src="{{ asset('images/logo_perpusda.png') }}" alt="Library Illustration" class="illustration-img">
                </div>

                <div class="brand-footer">
                    &copy; 2026 ABF Arya-Bayu-Fakhri.
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="login-right">
                <div class="login-form-wrapper">
                    <h2>Login Peminjam</h2>

                    @if (session('success'))
                        <div id="success-alert"
                            style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; border: 1px solid #34d399;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="error-alert">
                            <span class="error-icon">⚠️</span>
                            <span class="error-msg">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.login.process') }}">
                        @csrf
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email" required
                                autocomplete="email">
                        </div>

                        <div class="input-group" style="position: relative;">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" placeholder="Masukkan Password" required
                                style="padding-right: 40px;">

                            <button type="button" id="togglePassword"
                                style="position: absolute; right: 12px; top: 40px; background: transparent; border: none; cursor: pointer; color: #94a3b8; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <!-- Ikon Mata (Terlihat) -->
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="30" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="btn-submit">LOGIN</button>
                    </form>

                    <div class="divider">atau</div>

                    {{-- <div class="social-login">
                        <a href="{{ route('login.google') }}" class="google-btn">
                            <!-- SVG Google Logo -->
                            <svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                    fill="#4285F4" />
                                <path
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                    fill="#34A853" />
                                <path
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                                    fill="#FBBC05" />
                                <path
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                                    fill="#EA4335" />
                            </svg>
                            <span>Login dengan Google</span>
                        </a>
                    </div> --}}

                    <div class="form-footer">
                        Belum punya akun? <a href="{{ route('user.register') }}">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
        <script>
            // Ambil elemen dari DOM
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            // SVG Paths untuk bentuk mata
            const svgEye =
                '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            const svgEyeSlash =
                '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

            // Tambahkan event listener saat tombol diklik
            togglePassword.addEventListener('click', function() {
                // Toggle tipe atribut input
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);

                if (type === 'text') {
                    eyeIcon.innerHTML = svgEyeSlash;
                    togglePassword.style.color = '#3b82f6'; // Berubah warna agar interaktif
                } else {
                    eyeIcon.innerHTML = svgEye;
                    togglePassword.style.color = '#94a3b8';
                }
            });

            // Menghilangkan notifikasi sukses otomatis
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.transition = 'opacity 0.5s ease';
                    successAlert.style.opacity = '0';
                    setTimeout(() => successAlert.remove(), 500);
                }, 5000); // Hilang dalam 5 detik
            }
        </script>
    @endsection
