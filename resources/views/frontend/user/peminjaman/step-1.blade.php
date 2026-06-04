@extends('frontend.user.layouts.app')

@section('title', 'Pengajuan Peminjaman - Step 1')

@section('content')

<div class="step-indicator">
    <div class="step active">
        <div class="circle">1</div>
        <span>Data Diri</span>
    </div>
    <div class="line"></div>
    <div class="step">
        <div class="circle">2</div>
        <span>Detail Peminjaman</span>
    </div>
    <div class="line"></div>
    <div class="step">
        <div class="circle">3</div>
        <span>Persetujuan</span>
    </div>
</div>

<h2>Data Diri & Instansi</h2>

<form method="POST" action="{{ url('user/peminjaman/step-1') }}">
    @csrf

    <h3>Data Diri</h3>
    <br> <label>Nama Lengkap </label>
    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
    <label>Email Peminjam </label>
    <input type="email" name="email_peminjam" placeholder="Email Peminjam" required>
    <label>NIK / NIP / NIM</label>
    <input type="text" name="no_identitas" placeholder="NIK / NIP / NIM" required>
    <label>No HP</label>
    <input type="text" name="no_hp" placeholder="No HP" required>
    <label>Jabatan (Opsional)</label>
    <input type="text" name="jabatan_peminjam" placeholder="Jabatan (Opsional)">

    <hr>

    <h3>Data Instansi</h3>
    <br>Nama Instansi
    <input type="text" name="nama_instansi" placeholder="Nama Instansi" required>

    jenis_instansi
    <select name="jenis_instansi" required>
        <option value="">-- Pilih Jenis Instansi --</option>
        <option value="Sekolah">Sekolah</option>
        <option value="Perusahaan">Perusahaan</option>
        <option value="Pemerintahan">Pemerintahan</option>
        <option value="Organisasi">Organisasi</option>
    </select>

    Alamat Instansi
    <textarea name="alamat_instansi" placeholder="Alamat Instansi" required></textarea>
    Email Instansi (Opsional)
    <input type="email" name="email_instansi" placeholder="Email Instansi (Opsional)">
    Telepon Instansi (Opsional)
    <input type="text" name="telepon_instansi" placeholder="Telepon Instansi (Opsional)">

    <div class="form-actions" style="margin-top:20px;">
        <button type="submit" class="btn-primary">
            Simpan & Lanjut Step 2 →
        </button>
    </div>
</form>

@endsection