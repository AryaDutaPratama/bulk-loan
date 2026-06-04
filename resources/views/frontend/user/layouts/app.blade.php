<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Peminjam')</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>

<body>

    <div class="user-wrapper">

        <!-- SIDEBAR -->
        <aside class="user-sidebar">
            <h2 class="logo">PERPUSTAKAAN</h2>

            <ul class="menu">
                <li>
                    <a href="{{ route('user.dashboard') }}">Dashboard</a>
                </li>

                <li>
                    <a href="{{ route('user.loan_requests.index') }}">
                        Ajukan Peminjaman
                    </a>
                </li>

                {{-- <li><a href="#">Riwayat</a></li> --}}

                {{-- LOGOUT --}}
                {{-- <form id="user-logout-form" method="POST" action="{{ route('user.logout') }}">
                    @csrf
                </form>

                <a href="#"
                    onclick="event.preventDefault(); document.getElementById('user-logout-form').submit();">
                    Logout
                </a> --}}
                <li>
                    <form action="{{ route('user.logout') }}" method="POST" class="sidebar-logout-form">
                        @csrf
                        <button type="submit" class="sidebar-logout-btn">Logout</button>
                    </form>
                </li>


        </aside>

        <!-- CONTENT -->
        <main class="user-content">
            @yield('content')
        </main>

    </div>
    
@yield('scripts') 
</body>

</html>
