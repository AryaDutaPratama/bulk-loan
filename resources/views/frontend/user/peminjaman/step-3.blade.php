@extends('frontend.user.layouts.app')

@section('title', 'Pengajuan Peminjaman - Step 3')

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
    <div class="step done">
        <div class="circle">2</div>
        <span>Detail Peminjaman</span>
    </div>
    <div class="line"></div>
    <div class="step active">
        <div class="circle">3</div>
        <span>Persetujuan</span>
    </div>
</div>

<h2>Upload Surat Pengajuan</h2>

<form method="POST"
      action="{{ route('user.peminjaman.step3.store') }}"
      enctype="multipart/form-data">
    @csrf

    <label>Surat Pengajuan (PDF)</label>
    <input type="file" name="surat_pengajuan" accept="application/pdf" required>

    <label class="checkbox">
        <input type="checkbox" name="setuju_syarat" value="1" required>
        Saya menyetujui syarat dan ketentuan peminjaman
    </label>

    <div class="form-actions">
        <button type="submit" class="btn-primary">
            Selesaikan Pengajuan
        </button>
    </div>
</form>

@endsection
