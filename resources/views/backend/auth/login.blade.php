@extends('layouts.auth')

@section('content')
    <div class="login-bg">z
        <div class="login-card">

            {{-- Login Admin --}}
            {{-- ICON ORANG --}}
            <div class="login-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"
                        fill="#1e3a8a" />
                </svg>
            </div>


            <h2>Admin Login</h2>

            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.process') }}">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">LOGIN</button>
            </form>

        </div>
    </div>
@endsection
