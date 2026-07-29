@extends('layouts.admin')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="margin: 0;">Data Akun Peminjam</h1>
            <p style="margin: 5px 0 0 0; color: #6c757d;">Daftar pengguna (instansi & individu) yang terdaftar di
                perpustakaan</p>
        </div>
    </div>

    {{-- BAR PENCARIAN --}}
    <div class="table-card"
        style="padding: 15px; margin-bottom: 20px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e9ecef;">
        <form method="GET" action="{{ route('admin.akun_pengguna.index') }}"
            style="display: flex; gap: 12px; align-items: center;">
            <div style="flex: 1; max-width: 350px;">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama, email, No. Identitas, atau instansi..." class="search-input"
                    style="width: 100%; margin: 0; height: 42px; box-sizing: border-box;">
            </div>
            <button type="submit" class="btn-primary"
                style="height: 42px; display: inline-flex; align-items: center; justify-content: center; margin: 0;">Filter</button>
            @if ($search)
                <a href="{{ route('admin.akun_pengguna.index') }}" class="btn-secondary"
                    style="height: 42px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; margin: 0;">Reset</a>
            @endif
        </form>
    </div>

    {{-- TABEL DATA --}}
    <div class="table-card" style="overflow-x: auto;">
        <table class="table" style="width: 100%; min-width: 800px;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th width="5%" style="text-align: center;">No</th>
                    <th width="25%">Identitas Peminjam</th>
                    <th width="20%">Kontak</th>
                    <th width="20%">Instansi</th>
                    <th width="20%">Alamat</th>
                    <th style="text-align: center;" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td align="center" style="vertical-align: top; padding-top: 15px;">
                            {{ $users->firstItem() + $index }}
                        </td>
                        <td style="vertical-align: top;">
                            @if ($user->name)
                                <strong style="color: #1e293b; font-size: 15px;">{{ $user->name }}</strong>
                            @else
                                <span
                                    style="color: #ef4444; font-size: 12px; font-weight: 600; background: #fee2e2; padding: 2px 8px; border-radius: 12px;">Belum
                                    Dilengkapi</span>
                            @endif
                            <div style="margin-top: 4px; font-size: 13px; color: #64748b;">
                                NIK: <strong>{{ $user->no_identitas ?? '-' }}</strong>
                            </div>
                        </td>
                        <td style="vertical-align: top;">
                            <div style="color: #334155; font-weight: 500;">{{ $user->email }}</div>
                            <div style="margin-top: 4px; font-size: 13px; color: #64748b;">
                                HP: {{ $user->no_hp ?? '-' }}
                            </div>
                        </td>
                        <td style="vertical-align: top;">
                            @if ($user->instansi)
                                <span
                                    style="background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 4px; font-size: 13px; font-weight: 600;">
                                    {{ $user->instansi }}
                                </span>
                            @else
                                <span style="color: #94a3b8; font-size: 13px;">-</span>
                            @endif
                        </td>
                        <td style="vertical-align: top; font-size: 13px; color: #475569;">
                            {{ $user->alamat ?? '-' }}
                        </td>
                        <td align="center" style="vertical-align: top; padding-top: 15px;">
                            <form action="{{ route('admin.akun_pengguna.destroy', $user->user_id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini secara permanen?')"
                                style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete"
                                    style="padding: 6px 10px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; cursor: pointer;">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" align="center" style="padding: 40px; color: #6c757d;">
                            <i class="fa fa-users"
                                style="font-size: 30px; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                            Belum ada peminjam yang mendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Navigasi Paginasi Halaman --}}
        <div style="margin-top: 15px;">
            {{ $users->appends(['search' => $search])->links() }}
        </div>
    </div>
@endsection
