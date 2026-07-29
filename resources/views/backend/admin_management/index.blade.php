@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark" style="font-weight: 700;">Manajemen Akses Admin</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Tambah, hapus, dan atur hak akses pegawai perpustakaan</p>
        </div>
    </div>

    {{-- TAMPILKAN NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        {{-- BAGIAN ATAS: FORM TAMBAH ADMIN --}}
        <div class="col-12">
            <div class="card-form"
                style="background: #fff; border-radius: 16px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                <h5 class="mb-4" style="font-weight: 700; font-size: 16px;">+ Buat Akun Baru</h5>
                <form action="{{ route('admin.management.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap"
                            maxlength="30" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email"
                            maxlength="50" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter"
                            required>
                    </div>
                    <div class="mb-4">
                        <label style="font-weight: 600; font-size: 13px; color: #475569;">Pilih Hak Akses (Role)</label>
                        <select name="role" class="form-control" required>
                            <option value="admin">Admin Reguler (Hanya Sirkulasi)</option>
                            <option value="super_admin">Super Admin (Akses Penuh)</option>
                        </select>
                    </div>
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary w-100"
                        style="font-weight: 600; border-radius: 8px;">Simpan Akun</button>
                </form>
            </div>
        </div>

        {{-- BAGIAN BAWAH: TABEL DAFTAR ADMIN --}}
        <div class="col-12">
            <div class="table-card"
                style="background: #fff; border-radius: 16px; padding: 0; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                <table class="table mb-0">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 16px;">Nama & Email</th>
                            <th style="padding: 16px;">Hak Akses (Role)</th>
                            <th style="padding: 16px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($admins as $adm)
                            <tr>
                                <td style="padding: 16px;">
                                    <strong>{{ $adm->name }}</strong><br>
                                    <small class="text-muted">{{ $adm->email }}</small>
                                </td>
                                <td style="padding: 16px;">
                                    @if ($adm->role === 'super_admin')
                                        <span class="badge bg-danger" style="padding: 6px 10px;">Super Admin</span>
                                    @else
                                        <span class="badge bg-primary" style="padding: 6px 10px;">Admin Reguler</span>
                                    @endif
                                </td>
                               <td style="padding: 16px; text-align: center;">
                                    <form action="{{ route('admin.management.destroy', $adm->admin_id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            style="font-weight: bold;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
