@extends('frontend.user.layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')
    <h1>Haloo.. {{ auth()->user()->email }}</h1>

    <div class="welcome-box">
        <h2>Selamat Datang di Layanan Pinjam Pakai Perpustakaan</h2>

        <p>
            Website ini disediakan untuk memudahkan peminjam dalam mengajukan,
            memantau, dan melihat riwayat peminjaman buku perpustakaan secara online.
        </p>

        <p>
            Melalui sistem ini, Anda dapat mengajukan peminjaman buku sesuai kebutuhan,
            melihat status pengajuan, serta memastikan proses peminjaman berjalan
            lebih cepat, transparan, dan tertata.
        </p>

        <p class="welcome-note">
            Gunakan menu dan tombol aksi di bawah untuk memulai.
        </p>

        <div class="section">

            <div class="actions">
                <a href="{{ route('user.loan_requests.index') }}" class="action-btn">Ajukan Peminjaman</a>
            </div>
        </div>

        <div class="section info-section">
            <h2>Informasi Penting</h2>

            <div class="info-card">
                <div class="info-text">
                    <h3>Contoh Surat Permohonan Peminjaman</h3>
                    <p>
                        Sebelum mengajukan peminjaman buku, pemohon diwajibkan
                        menyiapkan surat permohonan resmi dari instansi terkait.
                        Surat ini digunakan sebagai syarat administrasi.
                    </p>
                </div>

                <div class="info-image">
                    <img src="{{ asset('images/surat permohonan pinjam.jpg') }}" alt="Contoh Surat Permohonan"
                        onclick="window.open(this.src)">
                </div>
            </div>
        </div>

    </div>


@endsection
