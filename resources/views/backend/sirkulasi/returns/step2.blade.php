@extends('layouts.admin')

@section('content')
    <div class="page-header">
        {{-- Indikator Stepper --}}
        <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px;">
            <div
                style="background: #e9ecef; color: #6c757d; padding: 8px 20px; border-radius: 20px; font-weight: bold; font-size: 14px;">
                1. Verifikasi Data
            </div>
            <div style="color: #adb5bd;">
                <i class="fa fa-chevron-right"></i>
            </div>
            <div
                style="background: #0d6efd; color: white; padding: 8px 20px; border-radius: 20px; font-weight: bold; font-size: 14px;">
                2. Cek Kondisi Buku
            </div>
        </div>

        <div>
            <h1>STEP 2 - Meja Pengecekan Buku</h1>
            <p>Masukkan jumlah fisik buku yang kembali berdasarkan kondisinya masing-masing.</p>
        </div>
    </div>

    {{-- KOTAK WARNING VALIDASI LIVE --}}
    <div id="validationBox"
        style="background-color: #f8d7da; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #dc3545; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h6 style="margin: 0; color: #842029; font-size: 15px; font-weight: bold;">
                <i class="fa fa-exclamation-circle"></i> Peringatan Validasi Hitung
            </h6>
            <small id="validationMessage" style="color: #842029;">Silakan lengkapi data input kondisi buku di bawah
                ini.</small>
        </div>
    </div>

    {{-- DETAIL TRANSAKSI SINGKAT --}}
    <div class="card" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa;">
        <span style="font-size: 14px; color: #6c757d;">Peminjam: <strong>{{ $loan->loanRequest->nama_lengkap }}</strong> |
            Instansi: <strong>{{ $loan->loanRequest->nama_instansi ?: 'Pribadi' }}</strong></span>
        <h5 style="margin: 5px 0 0 0; color: #333;">ID Transaksi: LOAN-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</h5>
    </div>

    {{-- FORM UTAMA UTK SUBMIT KE CONTROLLER --}}
    <form id="formPengembalian" method="POST" action="{{ route('sirkulasi.returns.final') }}">
        @csrf
        <input type="hidden" name="loan_id" value="{{ $loan->id }}">

        <div class="table-card">
            <table class="table" style="width:100%">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th width="5%">#</th>
                        <th width="35%">Judul Buku / Kategori</th>
                        <th width="12%" style="text-align: center; background-color: #e9ecef;">Total Pinjam</th>
                        <th width="16%" style="text-align: center; color: #198754;">Kondisi Baik</th>
                        <th width="16%" style="text-align: center; color: #ffc107;">Kondisi Rusak</th>
                        <th width="16%" style="text-align: center; color: #dc3545;">Kondisi Hilang</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Urutkan item berdasarkan Kategori & Judul biar rapi sesuai struk cetak --}}
                    @php
                        $sortedItems = $loan->items->sortBy(function ($item) {
                            $cat = $item->book->category ? $item->book->category->nama : 'ZZZ';
                            return $cat . ' - ' . $item->book->judul;
                        });
                    @endphp

                    @foreach ($sortedItems as $index => $item)
                        <tr class="book-row" data-total-pinjam="{{ $item->qty }}" data-judul="{{ $item->book->judul }}">
                            <td align="center">{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $item->book->judul }}</strong><br>
                                <small class="text-muted" style="font-size:12px;">Kategori:
                                    {{ optional($item->book->category)->nama ?? '-' }}</small>
                            </td>
                            <td align="center" style="background-color: #f8f9fa; font-weight: bold; font-size: 16px;">
                                {{ $item->qty }}
                            </td>
                            {{-- Input Baik --}}
                            <td align="center">
                                <input type="number" name="returns[{{ $item->book_id }}][baik]"
                                    class="form-control input-kondisi input-baik" min="0" max="{{ $item->qty }}"
                                    value="{{ $item->qty }}" {{-- Default diisi full baik agar mempermudah admin --}}
                                    style="width: 90px; text-align: center; border: 1px solid #198754; border-radius: 4px; padding: 6px;">
                            </td>
                            {{-- Input Rusak --}}
                            <td align="center">
                                <input type="number" name="returns[{{ $item->book_id }}][rusak]"
                                    class="form-control input-kondisi input-rusak" min="0" max="{{ $item->qty }}"
                                    value="0"
                                    style="width: 90px; text-align: center; border: 1px solid #ffc107; border-radius: 4px; padding: 6px;">
                            </td>
                            {{-- Input Hilang --}}
                            <td align="center">
                                <input type="number" name="returns[{{ $item->book_id }}][hilang]"
                                    class="form-control input-kondisi input-hilang" min="0"
                                    max="{{ $item->qty }}" value="0"
                                    style="width: 90px; text-align: center; border: 1px solid #dc3545; border-radius: 4px; padding: 6px;">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="form-actions" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px;">
            <a href="{{ route('sirkulasi.returns.step1', $loan->id) }}" class="btn-secondary"
                style="padding: 10px 20px; text-decoration: none;">
                Kembali ke Step 1
            </a>
            <button type="submit" id="btnSubmitSelesai" class="btn-primary" style="padding: 10px 25px; font-weight: bold;">
                <i class="fa fa-check-circle"></i> Selesaikan Pengembalian
            </button>
        </div>
    </form>

    {{-- LIVE JAVASCRIPT LOGISTICS CALCULATOR --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.book-row');
            const validationBox = document.getElementById('validationBox');
            const validationMessage = document.getElementById('validationMessage');
            const btnSubmit = document.getElementById('btnSubmitSelesai');

            function checkValidation() {
                let errors = [];

                rows.forEach(row => {
                    const judul = row.getAttribute('data-judul');
                    const totalPinjam = parseInt(row.getAttribute('data-total-pinjam')) || 0;

                    const baik = parseInt(row.querySelector('.input-baik').value) || 0;
                    const rusak = parseInt(row.querySelector('.input-rusak').value) || 0;
                    const hilang = parseInt(row.querySelector('.input-hilang').value) || 0;

                    const totalInput = baik + rusak + hilang;

                    if (totalInput !== totalPinjam) {
                        errors.push(
                            `Buku <strong>"${judul}"</strong> tidak cocok! Total pinjam: ${totalPinjam}, tapi total input kondisi kamu: ${totalInput}.`
                            );
                    }
                });

                // Ganti warna kotak info & atur tombol submit berdasarkan hasil validasi
                if (errors.length > 0) {
                    validationBox.style.backgroundColor = '#f8d7da';
                    validationBox.style.borderLeftColor = '#dc3545';
                    validationMessage.innerHTML = errors.join('<br>');
                    validationMessage.style.color = '#842029';
                    btnSubmit.disabled = true;
                    btnSubmit.style.opacity = '0.5';
                    btnSubmit.style.cursor = 'not-allowed';
                } else {
                    validationBox.style.backgroundColor = '#d1e7dd';
                    validationBox.style.borderLeftColor = '#198754';
                    validationMessage.innerHTML =
                        '✅ <strong>Semua jumlah buku cocok!</strong> Siap untuk memproses penyelesaian pengembalian.';
                    validationMessage.style.color = '#0f5132';
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                    btnSubmit.style.cursor = 'pointer';
                }
            }

            // Jalankan fungsi check pas pertama kali dibuka & setiap kali admin ganti angka inputan
            checkValidation();
            document.querySelectorAll('.input-kondisi').forEach(input => {
                input.addEventListener('input', checkValidation);
            });
        });
    </script>
@endsection
