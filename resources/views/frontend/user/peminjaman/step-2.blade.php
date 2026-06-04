@extends('frontend.user.layouts.app')

@section('title', 'Pengajuan Peminjaman - Step 2')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger" style="background: #f8d7da; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <strong style="color: #721c24;">Oops! Ada kesalahan:</strong>
        <ul style="color: #721c24; margin-bottom: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="step-indicator">
    <div class="step done">
        <div class="circle">1</div>
        <span>Data Diri</span>
    </div>
    <div class="line"></div>
    <div class="step active">
        <div class="circle">2</div>
        <span>Detail Peminjaman</span>
    </div>
    <div class="line"></div>
    <div class="step">
        <div class="circle">3</div>
        <span>Persetujuan</span>
    </div>
</div>

<h2>Detail Peminjaman Buku</h2>

<form method="POST" action="{{ route('user.peminjaman.step2.store') }}">
    @csrf

    <div class="form-group">
        <label>Tanggal Pinjam</label>
        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Durasi Peminjaman (hari)</label>
        <input type="number" id="durasi_peminjaman" name="durasi_peminjaman" class="form-control" min="1" placeholder="Contoh: 7" required>
        
        <div id="info_kembali" style="display:none; margin-top: 8px; padding: 10px; background: #e9f7ef; border-left: 4px solid #28a745; border-radius: 4px;">
            <small style="color: #155724;">
                <i class="fa fa-calendar"></i> Estimasi tanggal kembali: <strong id="tgl_kembali_label"></strong>
            </small>
        </div>
    </div>

    <div class="form-group">
        <label>Jumlah Buku</label>
        <input type="number" name="jumlah_buku" min="1" required>
    </div>

    <div class="form-group">
        <label>Pilih Tema Buku (Boleh pilih lebih dari satu)</label>
        <div class="category-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; margin-top: 10px; padding: 15px; border: 1px solid #ddd; border-radius: 8px;">
            @foreach($categories as $category)
                <div class="category-item">
                    <label style="font-weight: normal; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" name="category_ids[]" value="{{ $category->id }}">
                        {{ $category->nama }}
                    </label>
                </div>
            @endforeach
        </div>
        @error('category_ids')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-actions" style="margin-top:20px;">
        <button type="submit" class="btn-primary">
            Simpan & Lanjut Step 3 →
        </button>
    </div>
</form>

@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputPinjam = document.getElementById('tanggal_pinjam');
        const inputDurasi = document.getElementById('durasi_peminjaman');
        const boxInfo = document.getElementById('info_kembali');
        const labelKembali = document.getElementById('tgl_kembali_label');

        function updateTanggalKembali() {
            const tglPinjam = inputPinjam.value;
            const durasi = parseInt(inputDurasi.value);

            if (tglPinjam && !isNaN(durasi)) {
                let date = new Date(tglPinjam);
                // Tambahkan durasi hari
                date.setDate(date.getDate() + durasi);

                // Format ke Bahasa Indonesia
                const opsi = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                labelKembali.innerText = date.toLocaleDateString('id-ID', opsi);
                
                boxInfo.style.display = 'block';
            } else {
                boxInfo.style.display = 'none';
            }
        }

        inputPinjam.addEventListener('change', updateTanggalKembali);
        inputDurasi.addEventListener('input', updateTanggalKembali);
    });
</script>
@endsection
