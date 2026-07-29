@extends('layouts.admin')

@section('content')
    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-title">
            <h1>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    style="vertical-align:middle; margin-right:8px; color:var(--primary-purple)">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Buku
            </h1>
            <p>Perbarui data buku yang sudah ada</p>
        </div>
    </div>

    <div class="card-form">
        {{-- BREADCRUMB --}}
        <div
            style="display:flex; align-items:center; gap:8px; margin-bottom:24px; font-size:13px; color:var(--text-muted);">
            <a href="{{ route('admin.books') }}"
                style="color:var(--primary-purple); text-decoration:none; font-weight:600;">Data Buku</a>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
            <span>Edit: {{ Str::limit($book->judul, 40) }}</span>
        </div>

        <form method="POST" action="{{ route('admin.books.update', $book->book_id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Judul Buku <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" maxlength="90"
                    placeholder="Masukkan judul buku" required>
                @error('judul')
                    <small style="color:#ef4444;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Penulis <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" maxlength="30"
                    placeholder="Masukkan nama penulis" required>
                @error('penulis')
                    <small style="color:#ef4444;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    Kategori <span style="color:#ef4444;">*</span>
                </label>
                <select name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->category_id }}"
                            {{ old('category_id', $book->category_id) == $category->category_id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small style="color:#ef4444;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2" style="vertical-align:middle; margin-right:5px;">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Jumlah Eksemplar <span style="color:#ef4444;">*</span>
                </label>
                <input type="number" name="jumlah_total" value="{{ old('jumlah_total', $book->jumlah_total) }}"
                    min="0" required>
                <small style="color:var(--text-muted); margin-top:4px; display:block;">Saat ini sedang dipinjam:
                    <strong>{{ $book->jumlah_dipinjam }}</strong> buku</small>
                @error('jumlah_total')
                    <small style="color:#ef4444;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.books') }}" class="btn-secondary"
                    style="display:inline-flex; align-items:center; gap:6px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Kembali
                </a>
                <button type="submit" class="btn-primary" style="display:inline-flex; align-items:center; gap:6px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Update Buku
                </button>
            </div>
        </form>
    </div>
@endsection
