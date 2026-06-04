@extends('layouts.auth')

@section('content')
<div class="login-bg">
    <div class="login-card">
        <h2>Daftar Akun</h2>

        <form method="POST" action="{{ route('user.register') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">DAFTAR</button>
        </form>

        <p style="margin-top:15px;">
            Sudah punya akun?
            <a href="{{ route('user.login') }}" style="color:white; text-decoration:underline;">Login</a>
        </p>
    </div>
</div>
@endsection
