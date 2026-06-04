@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Proses Pengembalian</h1>
        <p>Input data pengembalian buku</p>
    </div>

    <div class="card-form">

        {{-- INPUT ID PEMINJAMAN --}}
        <method="POST"
        action="{{ route('sirkulasi.returns.store') }}"
        enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>ID Peminjaman</label>
            <input type="text" name="loan_id" placeholder="Contoh: LOAN-001" required>
        </div>

        {{-- DATA PEMINJAMAN (DUMMY DISPLAY) --}}
        <hr>

        <div class="form-group">
            <label>Nama Instansi</label>
            <input type="text" value="Dinas Pendidikan Karawang" disabled>
        </div>

        <div class="form-group">
            <label>Nama Pemohon</label>
            <input type="text" value="Ahmad Fauzi" disabled>
        </div>

        <div class="form-group">
            <label>Jumlah Buku Dipinjam</label>
            <input type="number" value="50" disabled>
        </div>

        <hr>

        {{-- INPUT KONDISI BUKU --}}
        <div class="form-group">
            <label>Jumlah Buku Kembali</label>
            <input type="number" name="jumlah_kembali" required>
        </div>

        <div class="form-group">
            <label>Jumlah Buku Rusak</label>
            <input type="number" name="jumlah_rusak" value="0">
        </div>

        <div class="form-group">
            <label>Jumlah Buku Hilang</label>
            <input type="number" name="jumlah_hilang" value="0">
        </div>

        <div class="form-group" id="bukti-wrapper" style="display:none;">
            <label>Bukti Buku Rusak / Hilang</label>
            <input type="file" name="bukti" id="bukti" accept="image/*">
            <small style="color:#64748b;">
                Upload foto buku rusak atau bukti kehilangan
            </small>
        </div>


        <div class="form-actions">
            <a href="{{ route('sirkulasi.returns.index') }}" class="btn-secondary">
                Batal
            </a>
            <button class="btn-primary">
                Proses Pengembalian
            </button>
        </div>
        </form>

{{-- script upload bukti otomatis jika buka hilang/rusak >0 --}}
        <script>
            const rusakInput = document.querySelector('input[name="jumlah_rusak"]');
            const hilangInput = document.querySelector('input[name="jumlah_hilang"]');
            const buktiWrapper = document.getElementById('bukti-wrapper');
            const buktiInput = document.getElementById('bukti');

            function toggleBukti() {
                const rusak = parseInt(rusakInput.value) || 0;
                const hilang = parseInt(hilangInput.value) || 0;

                if (rusak > 0 || hilang > 0) {
                    buktiWrapper.style.display = 'block';
                    buktiInput.setAttribute('required', true);
                } else {
                    buktiWrapper.style.display = 'none';
                    buktiInput.removeAttribute('required');
                    buktiInput.value = '';
                }
            }

            rusakInput.addEventListener('input', toggleBukti);
            hilangInput.addEventListener('input', toggleBukti);
        </script>


    </div>
@endsection
