{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.x.x/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="admin-wrapper">

        {{-- SIDEBAR --}}
        <aside class="sidebar">
            <div class="logo">
                LAYANAN PINJAM PAKAI PERPUSTAKAAN
            </div>

            <ul class="menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>

                {{-- MANAJEMEN BUKU --}}
                <li class="has-dropdown">
                    <a href="#" class="dropdown-toggle">
                        <span>Manajemen Buku</span>
                        <span class="arrow">Γû╛</span>
                    </a>
                    <ul class="dropdown">
                        <li><a href="{{ route('admin.books') }}">Data Buku</a></li>
                        <li><a href="{{ route('admin.categories') }}">Kategori Buku</a></li>
                    </ul>
                </li>

                {{-- SIRKULASI --}}
                <li class="has-dropdown">
                    <a href="#" class="dropdown-toggle">
                        <span>Sirkulasi</span>
                        <span class="arrow">Γû╛</span>
                    </a>
                    <ul class="dropdown">
                        <li>
                            <a href="{{ route('sirkulasi.approvals.index') }}">
                                Verifikasi Permohonan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sirkulasi.returns.index') }}">
                                Peminjaman Aktif & Pengembalian
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sirkulasi.returns.history') }}">
                                Riwayat Selesai & Laporan
                            </a>
                        </li>
                        <!-- <li>
                            <a href="{{ route('sirkulasi.returns.history.all') }}">
                                Semua Riwayat
                            </a>
                        </li> -->
                    </ul>
                </li>
                {{-- LOGOUT --}}
                <form action="{{ route('admin.logout') }}" method="POST" class="sidebar-logout-form">
                    @csrf
                    <button type="submit" class="sidebar-logout-btn">Logout</button>
                </form>



            </ul>
        </aside>

        {{-- CONTENT --}}
        {{-- CONTENT --}}
        <main class="content" style="position: relative; padding-top: 50px;">

            {{-- =======================================
                 SISTEM NOTIFIKASI PINTAR (BELL ICON)
                 ======================================= --}}
            @php
            $sekarang = \Carbon\Carbon::now();
            $batasHampir = \Carbon\Carbon::now()->addDays(2); // Peringatan H-2

            // 1. Permohonan Baru
            $notifBaru = \App\Models\LoanRequest::where('status', 'pending')->get();

            // 2. Hampir Jatuh Tempo
            $notifHampir = \App\Models\Loan::with('loanRequest')
            ->where('status', 'on_loan')
            ->whereDate('tanggal_jatuh_tempo', '>=', $sekarang->toDateString())
            ->whereDate('tanggal_jatuh_tempo', '<=', $batasHampir->toDateString())
                ->get();

                // 3. Terlambat
                $notifTelat = \App\Models\Loan::with('loanRequest')
                ->where('status', 'on_loan')
                ->whereDate('tanggal_jatuh_tempo', '<', $sekarang->toDateString())
                    ->get();

                    $totalNotif = $notifBaru->count() + $notifHampir->count() + $notifTelat->count();
                    @endphp

                    <style>
                        .notif-wrapper {
                            position: absolute;
                            top: 15px;
                            right: 25px;
                            z-index: 1050;
                        }

                        .notif-btn {
                            background: #fff;
                            border: 1px solid #dee2e6;
                            padding: 8px 12px;
                            border-radius: 8px;
                            cursor: pointer;
                            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                            font-size: 18px;
                            position: relative;
                            color: #495057;
                            transition: 0.2s;
                        }

                        .notif-btn:hover {
                            background: #f8f9fa;
                            border-color: #c6c8ca;
                        }

                        .notif-badge {
                            position: absolute;
                            top: -5px;
                            right: -8px;
                            background: #dc3545;
                            color: white;
                            border-radius: 50%;
                            padding: 2px 6px;
                            font-size: 11px;
                            font-weight: bold;
                            border: 2px solid white;
                            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
                        }

                        .notif-dropdown {
                            display: none;
                            position: absolute;
                            right: 0;
                            top: 50px;
                            width: 340px;
                            background: white;
                            border: 1px solid #e9ecef;
                            border-radius: 10px;
                            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                            overflow: hidden;
                        }

                        .notif-header {
                            background: #f8f9fa;
                            padding: 12px 15px;
                            font-weight: 700;
                            border-bottom: 1px solid #e9ecef;
                            font-size: 14px;
                            color: #343a40;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        }

                        .notif-body {
                            max-height: 400px;
                            overflow-y: auto;
                            background: #fff;
                        }

                        .notif-item {
                            display: flex;
                            align-items: flex-start;
                            padding: 12px 15px;
                            border-bottom: 1px solid #f1f3f5;
                            text-decoration: none;
                            color: #495057;
                            transition: background 0.2s;
                        }

                        .notif-item:hover {
                            background: #f8f9fa;
                        }

                        .notif-icon {
                            flex-shrink: 0;
                            width: 36px;
                            height: 36px;
                            line-height: 36px;
                            text-align: center;
                            border-radius: 50%;
                            color: white;
                            margin-right: 12px;
                            font-size: 14px;
                        }

                        .notif-text {
                            flex-grow: 1;
                            font-size: 13px;
                            line-height: 1.4;
                        }

                        .notif-text strong {
                            display: block;
                            font-size: 13.5px;
                            color: #212529;
                            margin-bottom: 2px;
                        }

                        .show-notif {
                            display: block !important;
                        }

                        /* Custom Scrollbar */
                        .notif-body::-webkit-scrollbar {
                            width: 6px;
                        }

                        .notif-body::-webkit-scrollbar-track {
                            background: #f1f1f1;
                        }

                        .notif-body::-webkit-scrollbar-thumb {
                            background: #c1c1c1;
                            border-radius: 10px;
                        }

                        .notif-body::-webkit-scrollbar-thumb:hover {
                            background: #a8a8a8;
                        }
                    </style>

                    <div class="notif-wrapper">
                        <div class="notif-btn" id="notifBtn">
                            ≡ƒöö
                            @if ($totalNotif > 0)
                            <span class="notif-badge">{{ $totalNotif }}</span>
                            @endif
                        </div>

                        <div class="notif-dropdown" id="notifDropdown">
                            <div class="notif-header">
                                <span>Pusat Notifikasi</span>
                                <span
                                    style="background: #e9ecef; padding: 2px 8px; border-radius: 12px; font-size: 11px;">{{ $totalNotif }}
                                    Baru</span>
                            </div>
                            <div class="notif-body">

                                @if ($totalNotif == 0)
                                <div style="padding: 30px 20px; text-align: center; color: #6c757d; font-size: 13px;">
                                    <div style="font-size: 30px; margin-bottom: 10px;">≡ƒÄë</div>
                                    <strong>Semua Terkendali!</strong><br>
                                    Tidak ada tugas atau peringatan tertunda.
                                </div>
                                @endif

                                {{-- 1. NOTIFIKASI TERLAMBAT (Prioritas Utama - Merah) --}}
                                @foreach ($notifTelat as $telat)
                                <a href="{{ route('sirkulasi.returns.step1', $telat->id) }}" class="notif-item">
                                    <span class="notif-icon" style="background: #dc3545;">ΓÜá∩╕Å</span>
                                    <div class="notif-text">
                                        <strong>TERLAMBAT: LOAN-{{ str_pad($telat->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                        Peminjam: {{ $telat->loanRequest->nama_lengkap }} <br>
                                        <span style="color: #dc3545; font-weight: bold; font-size: 11px;">Tenggat:
                                            {{ \Carbon\Carbon::parse($telat->tanggal_jatuh_tempo)->format('d M Y') }}</span>
                                    </div>
                                </a>
                                @endforeach

                                {{-- 2. NOTIFIKASI HAMPIR JATUH TEMPO (Peringatan - Kuning) --}}
                                @foreach ($notifHampir as $hampir)
                                <a href="{{ route('sirkulasi.returns.step1', $hampir->id) }}" class="notif-item">
                                    <span class="notif-icon" style="background: #ffc107; color: #000;">ΓÅ│</span>
                                    <div class="notif-text">
                                        <strong>Segera Jatuh Tempo</strong>
                                        LOAN-{{ str_pad($hampir->id, 4, '0', STR_PAD_LEFT) }}
                                        ({{ $hampir->loanRequest->nama_lengkap }}) <br>
                                        <span style="color: #856404; font-size: 11px;">Tenggat:
                                            {{ \Carbon\Carbon::parse($hampir->tanggal_jatuh_tempo)->diffForHumans() }}</span>
                                    </div>
                                </a>
                                @endforeach

                                {{-- 3. NOTIFIKASI PERMOHONAN BARU (Info - Biru) --}}
                                @foreach ($notifBaru as $baru)
                                <a href="{{ route('sirkulasi.approvals.step1', $baru->id) }}" class="notif-item">
                                    <span class="notif-icon" style="background: #0d6efd;">≡ƒô⌐</span>
                                    <div class="notif-text">
                                        <strong>Permohonan Baru</strong>
                                        {{ $baru->nama_lengkap }} ({{ $baru->nama_instansi ?: 'Individu' }}) mengajukan
                                        {{ $baru->jumlah_buku }} buku.
                                    </div>
                                </a>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <script>
                        document.getElementById('notifBtn').addEventListener('click', function(e) {
                            e.stopPropagation();
                            document.getElementById('notifDropdown').classList.toggle('show-notif');
                        });

                        document.addEventListener('click', function(e) {
                            if (!document.getElementById('notifDropdown').contains(e.target)) {
                                document.getElementById('notifDropdown').classList.remove('show-notif');
                            }
                        });
                    </script>
                    {{-- =======================================
                 AKHIR SISTEM NOTIFIKASI
                 ======================================= --}}

                    {{-- KONTEN ASLI HALAMAN --}}
                    @yield('content')
        </main>

    </div>

    <script>
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                this.parentElement.classList.toggle('active');
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.x.x/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html> --}}