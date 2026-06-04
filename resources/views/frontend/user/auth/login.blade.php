@extends('layouts.auth')

@section('content')
    <div class="login-bg">
        <div class="login-card">

            {{-- Login User --}}

            <div class="login-icon">
                P
            </div>

            <h2>Login Peminjam</h2>

            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('user.login.process') }}">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">LOGIN</button>
            </form>

            <div style="margin-top:15px">
                <a href="{{ route('login.google') }}" class="google-btn">
                    Login dengan Google
                </a>
            </div>

            <p style="margin-top:15px; color:white;">
                Belum punya akun?
                <a href="{{ route('user.register') }}" style="color:white; text-decoration:underline;">
                    Daftar
                </a>
            </p>

        </div>
    </div>
@endsection
