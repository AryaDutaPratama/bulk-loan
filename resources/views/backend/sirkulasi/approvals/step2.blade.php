@extends('layouts.admin')

@section('content')
    <div class="page-header">
        @include('backend.components.stepper', ['currentStep' => 2])

        <div>
            <h1>STEP 2</h1>
            <p>Cari dan pilih buku sesuai permintaan pemohon</p>
        </div>
    </div>


    {{-- FORM NAMA ADMIN PENYETUJU --}}
    <div class="card-form"
        style="margin-bottom:20px; background-color: #fff3cd; border: 1px solid #ffecb5; padding: 15px; border-radius: 8px;">
        <h6 style="margin: 0 0 10px 0; color: #856404; font-size: 15px; font-weight: bold;">
            <i class="fa fa-user-shield"></i> Identitas Petugas Approval
        </h6>
        <div style="display: flex; gap: 15px; align-items: center;">
            <label style="font-weight: 600; color: #555; white-space: nowrap;">Disetujui Oleh (Nama Admin):</label>
            <input type="text" form="formStep2Main" name="approved_by" class="search-input"
                style="flex: 1; border: 1px solid #ffeeba; background: #fff;"
                placeholder="Ketik nama lengkap Anda di sini..." required>
        </div>
        <small style="color: #856404; display: block; margin-top: 5px;">*Wajib diisi sebagai rekam jejak siapa yang
            mengesahkan peminjaman ini.</small>
    </div>
    {{-- FILTER & PENCARIAN --}}
    <div class="card-form" style="margin-bottom:20px;">
        <form method="GET" action="{{ route('sirkulasi.approvals.step2', $id) }}" class="filter-form">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis..."
                class="search-input">

            <select name="category_id" class="search-input">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-primary">Cari</button>
            <a href="{{ route('sirkulasi.approvals.step2', $id) }}" class="btn-secondary">Reset</a>
            <button type="button" class="btn btn-success ms-2" id="openModalBtn">+ Tambah Buku Cepat</button>

            {{-- TOMBOL SAKTI AUTO-PILIH --}}
            <button type="button" class="btn btn-warning ms-2" id="btnAutoPilih"
                style="color: #000; font-weight: bold; border: 2px solid #ffc107;">
                <i class="fa fa-magic"></i> Auto-Pilih Sesuai Kategori
            </button>
            <button type="button" class="btn btn-danger ms-2" id="btnResetPilihan" style="font-weight: bold;">
                <i class="fa fa-trash"></i> Kosongkan Pilihan
            </button>
        </form>
    </div>

    {{-- KOTAK INFO SMART BULK LOAN --}}
    <div
        style="background-color: #d1e7dd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #198754; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h6 style="margin: 0; color: #0f5132; font-size: 16px; font-weight: bold;">
                <i class="fa fa-shopping-cart"></i> Keranjang Peminjaman
            </h6>
            <small style="color: #0f5132;">Kategori Diminta:
                <strong>{{ $loan->categories->pluck('nama')->implode(', ') }}</strong> <br>
                <strong>Jumlah Buku:</strong> {{ $loan->jumlah_buku }} Buku <br>

            </small>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 16px; font-weight: bold; color: #0f5132;">
                <span id="textTotalJudul">0</span> Judul Terpilih (<span id="textTotalBuku">0</span> /
                {{ $loan->jumlah_buku }} Buku)
            </div>
            <div id="textKekurangan" style="font-weight: bold; font-size: 14px; margin-top: 5px;">
                Menghitung...
            </div>
        </div>
    </div>

    {{-- TABEL BUKU --}}
    <div class="table-card">
        <form id="formStep2Main" method="POST" action="{{ route('sirkulasi.approvals.step2.store', $id) }}">
            @csrf

            <div class="table-card">
                <table>
                    <thead>
                        <tr style="user-select: none; background-color: #f8f9fa;">
                            <th width="5%">Pilih</th>
                            <th onclick="sortTable(1)" style="cursor: pointer; position: relative;">
                                Judul <span id="icon-col-1"
                                    style="opacity: 0.3; margin-left: 5px; font-size: 14px;">↕️</span>
                            </th>
                            <th onclick="sortTable(2)" style="cursor: pointer; position: relative;">
                                Penulis <span id="icon-col-2"
                                    style="opacity: 0.3; margin-left: 5px; font-size: 14px;">↕️</span>
                            </th>
                            <th onclick="sortTable(3)" style="cursor: pointer; position: relative;">
                                Kategori <span id="icon-col-3"
                                    style="opacity: 0.3; margin-left: 5px; font-size: 14px;">↕️</span>
                            </th>
                            <th onclick="sortTable(4)" style="cursor: pointer; text-align: center; position: relative;">
                                Stok Buku <span id="icon-col-4"
                                    style="opacity: 0.3; margin-left: 5px; font-size: 14px;">↕️</span>
                            </th>
                            <th>Jumlah Buku Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBukuBody">
                        @foreach ($books as $book)
                            <tr>
                                <td align="center">
                                    <input type="checkbox" name="book_ids[]" value="{{ $book->id }}">
                                </td>
                                <td>{{ $book->judul }}</td>
                                <td>{{ $book->penulis }}</td>
                                <td>{{ optional($book->category)->nama }}</td>
                                <td align="center">
                                    {{ $book->jumlah_total - $book->jumlah_dipinjam }}
                                </td>
                                <td align="center">
                                    {{-- INI LANGKAH 3 YANG DISELIPKAN: Tambah class dan data-attributes --}}
                                    <input type="number" name="books[{{ $book->id }}]" class="book-qty-input"
                                        min="0" max="{{ $book->jumlah_total - $book->jumlah_dipinjam }}"
                                        value="0" data-book-id="{{ $book->id }}"
                                        data-category-id="{{ $book->category_id }}"
                                        style="width:70px; text-align: center;">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-actions" style="margin-top: 20px;">
                <a href="{{ route('sirkulasi.approvals.step1', $id) }}" class="btn-secondary">
                    Kembali
                </a>
                <button type="submit" class="btn-primary">
                    Lanjut ke Step 3 Rangkuman
                </button>
            </div>
        </form>
    </div>

    {{-- MODAL TAMBAH BUKU CEPAT (CSS & HTML Tetap Sama) --}}
    <style>
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .custom-modal-box {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            width: 450px;
            max-width: 90%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .custom-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .custom-input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
    </style>

    <div id="myCustomModal" class="custom-modal-backdrop">
        <div class="custom-modal-box">
            <div class="custom-modal-header">
                <h3 style="margin:0; font-size: 18px;">Tambah Buku Cepat</h3>
                <button type="button" id="closeModalBtn"
                    style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
            </div>

            <form id="formAjaxBukuCepat" action="{{ route('sirkulasi.approvals.quick_add_book', $id) }}" method="POST">
                @csrf
                <div>
                    <label>Judul Buku</label>
                    <input type="text" name="judul" class="custom-input" required>
                </div>
                <div>
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="custom-input" required>
                </div>
                <div>
                    <label>Kategori/Tema</label>
                    <select name="category_id" class="custom-input" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Jumlah Stok (Total)</label>
                    <input type="number" name="jumlah_total" class="custom-input" min="1" required>
                </div>

                <div style="text-align: right; margin-top: 10px;">
                    <button type="button" class="btn-secondary" id="cancelModalBtn"
                        style="margin-right: 10px;">Batal</button>
                    <button type="submit" class="btn-primary" id="submitModalBtn">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>

    {{-- GABUNGAN JAVASCRIPT ULTIMATE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data Setup
            const storageKey = 'approval_books_data_{{ $id }}';
            let selectedBooks = JSON.parse(localStorage.getItem(storageKey)) || {};
            const targetBuku = {{ $loan->jumlah_buku }};
            const requestedCategoryIds = {!! json_encode($loan->categories->pluck('id')->toArray()) !!};

            // DOM Elements
            const elJudul = document.getElementById('textTotalJudul');
            const elBuku = document.getElementById('textTotalBuku');
            const elKurang = document.getElementById('textKekurangan');
            const tabelBody = document.getElementById('tabelBukuBody');

            // ==========================================
            // 1. FUNGSI UPDATE COUNTER & UI
            // ==========================================
            function updateCounter() {
                let totalJudul = Object.keys(selectedBooks).length;
                let totalBuku = 0;
                for (let id in selectedBooks) {
                    totalBuku += parseInt(selectedBooks[id]) || 0;
                }
                let sisa = targetBuku - totalBuku;

                if (elJudul) elJudul.innerText = totalJudul;
                if (elBuku) elBuku.innerText = totalBuku;

                if (elKurang) {
                    if (sisa > 0) {
                        elKurang.innerHTML = `⚠️ Kurang: ${sisa} Buku (Klik Auto-Pilih!)`;
                        elKurang.style.color = '#dc3545';
                    } else if (sisa < 0) {
                        elKurang.innerHTML = `❌ Kelebihan: ${Math.abs(sisa)} Buku!`;
                        elKurang.style.color = '#dc3545';
                    } else {
                        elKurang.innerHTML = `✅ Jumlah Pas Sesuai Permintaan!`;
                        elKurang.style.color = '#198754';
                    }
                }
            }

            // ==========================================
            // 2. RESTORE DARI MEMORI LOCAL STORAGE
            // ==========================================
            function restoreState() {
                document.querySelectorAll('input[name="book_ids[]"]').forEach(cb => {
                    const bookId = cb.value;
                    const qtyInput = document.querySelector(`input[name="books[${bookId}]"]`);

                    if (selectedBooks[bookId] && parseInt(selectedBooks[bookId]) > 0) {
                        cb.checked = true;
                        if (qtyInput) qtyInput.value = selectedBooks[bookId];
                    } else {
                        cb.checked = false;
                        if (qtyInput) qtyInput.value = "0";
                    }
                });
                updateCounter();
            }
            restoreState();

            // ==========================================
            // 3. EVENT LISTENER MANUAL (Check & Input)
            // ==========================================
            tabelBody.addEventListener('change', function(e) {
                if (e.target.name === 'book_ids[]') {
                    const bookId = e.target.value;
                    const qtyInput = document.querySelector(`input[name="books[${bookId}]"]`);
                    if (e.target.checked) {
                        if (qtyInput && (qtyInput.value === "0" || qtyInput.value === "")) qtyInput.value =
                            "1";
                        selectedBooks[bookId] = qtyInput ? qtyInput.value : 1;
                    } else {
                        delete selectedBooks[bookId];
                        if (qtyInput) qtyInput.value = "0";
                    }
                    localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                    updateCounter();
                }
            });

            tabelBody.addEventListener('input', function(e) {
                if (e.target.name && e.target.name.startsWith('books[')) {
                    const match = e.target.name.match(/books\[(\d+)\]/);
                    if (match) {
                        const bookId = match[1];
                        const cb = document.querySelector(`input[name="book_ids[]"][value="${bookId}"]`);
                        if (parseInt(e.target.value) > 0) {
                            if (cb && !cb.checked) cb.checked = true;
                            selectedBooks[bookId] = e.target.value;
                        } else {
                            if (cb && cb.checked) cb.checked = false;
                            delete selectedBooks[bookId];
                        }
                        localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                        updateCounter();
                    }
                }
            });

            // ==========================================
            // 4. FITUR AUTO-PILIH CERDAS (BULK LOAN)
            // ==========================================
            const btnAuto = document.getElementById('btnAutoPilih');
            if (btnAuto) {
                btnAuto.addEventListener('click', function() {
                    let currentTotal = 0;
                    for (let id in selectedBooks) {
                        currentTotal += parseInt(selectedBooks[id]) || 0;
                    }
                    let deficit = targetBuku - currentTotal;

                    if (deficit <= 0) {
                        alert('✅ Kuota buku sudah terpenuhi! Tidak perlu auto-pilih lagi.');
                        return;
                    }

                    let allInputs = Array.from(document.querySelectorAll('.book-qty-input'));

                    // Filter berdasarkan kategori yang diminta
                    let validInputs = allInputs;
                    if (requestedCategoryIds.length > 0) {
                        validInputs = allInputs.filter(input => {
                            let catId = parseInt(input.getAttribute('data-category-id'));
                            return requestedCategoryIds.includes(catId);
                        });
                    }

                    if (validInputs.length === 0) {
                        alert('⚠️ Tidak ada stok buku di layar ini yang sesuai dengan Kategori peminjam.');
                        return;
                    }

                    // Acak (Gacha mode)
                    validInputs.sort(() => Math.random() - 0.5);
                    let addedCount = 0;

                    validInputs.forEach(input => {
                        if (deficit <= 0) return;

                        const bookId = input.getAttribute('data-book-id');
                        const maxStock = parseInt(input.max) || 0;
                        const currentVal = parseInt(input.value) || 0;
                        const available = maxStock - currentVal;

                        if (available > 0) {
                            let take = Math.min(deficit, available);
                            input.value = currentVal + take;
                            deficit -= take;
                            addedCount += take;

                            selectedBooks[bookId] = input.value;
                            const cb = document.querySelector(
                                `input[name="book_ids[]"][value="${bookId}"]`);
                            if (cb) cb.checked = true;
                        }
                    });

                    localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                    updateCounter();

                    if (deficit > 0) {
                        alert(
                            `Sistem mengambil ${addedCount} buku yang sesuai.\n\n⚠️ Stok buku Kategori tersebut di layar ini habis! Masih KURANG ${deficit} buku lagi.`
                        );
                    } else {
                        alert(
                            `🪄 Sistem berhasil memilihkan ${addedCount} buku sesuai dengan permintaan.\n\n✅ Target terpenuhi! Silakan klik Lanjut ke Step 3.`
                        );
                    }
                });
            }

            // FITUR KOSONGKAN SEMUA PILIHAN (RESET)
            // ==========================================
            const btnReset = document.getElementById('btnResetPilihan');
            if (btnReset) {
                btnReset.addEventListener('click', function() {
                    if (confirm(
                            'Yakin ingin mengosongkan semua buku yang sudah ada di Keranjang Peminjaman?'
                        )) {
                        // 1. Kosongkan memori variabel
                        selectedBooks = {};

                        // 2. Hapus memori di browser
                        localStorage.removeItem(storageKey);

                        // 3. Kembalikan semua input di layar ke angka 0 dan hilangkan centangnya
                        const allQtyInputs = document.querySelectorAll('.book-qty-input');
                        allQtyInputs.forEach(input => {
                            input.value = "0";
                            const bookId = input.getAttribute('data-book-id');
                            const cb = document.querySelector(
                                `input[name="book_ids[]"][value="${bookId}"]`);
                            if (cb) cb.checked = false;
                        });

                        // 4. Update tampilan counter indikator
                        updateCounter();
                    }
                });
            }

            // ==========================================
            // 5. SUBMIT FORM (Gabungkan dari localstorage)
            // ==========================================
            const mainForm = document.getElementById('formStep2Main');
            if (mainForm) {
                mainForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    document.querySelectorAll('#tabelBukuBody input').forEach(el => el.disabled = true);
                    for (const [bookId, qty] of Object.entries(selectedBooks)) {
                        if (parseInt(qty) > 0) {
                            const hiddenCb = document.createElement('input');
                            hiddenCb.type = 'hidden';
                            hiddenCb.name = 'book_ids[]';
                            hiddenCb.value = bookId;
                            mainForm.appendChild(hiddenCb);

                            const hiddenQty = document.createElement('input');
                            hiddenQty.type = 'hidden';
                            hiddenQty.name = `books[${bookId}]`;
                            hiddenQty.value = qty;
                            mainForm.appendChild(hiddenQty);
                        }
                    }
                    localStorage.removeItem(storageKey);
                    mainForm.submit();
                });
            }

            // ==========================================
            // 6. QUICK ADD BUKU CEPAT (AJAX)
            // ==========================================
            const modal = document.getElementById('myCustomModal');
            const openBtn = document.getElementById('openModalBtn');
            const closeBtn = document.getElementById('closeModalBtn');
            const cancelBtn = document.getElementById('cancelModalBtn');
            const formQuickAdd = document.getElementById('formAjaxBukuCepat');

            if (openBtn) openBtn.addEventListener('click', e => {
                e.preventDefault();
                modal.style.display = 'flex';
            });

            function closeModal() {
                modal.style.display = 'none';
                formQuickAdd.reset();
            }
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

            if (formQuickAdd) {
                formQuickAdd.addEventListener('submit', function(e) {
                    e.preventDefault();
                    let url = this.getAttribute('action');
                    let formData = new FormData(this);
                    let submitBtn = document.getElementById('submitModalBtn');
                    let originalText = submitBtn.innerHTML;

                    submitBtn.innerHTML = 'Menyimpan...';
                    submitBtn.disabled = true;

                    fetch(url, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                closeModal();
                                let newRow = `
                                <tr style="background-color: #ffffff;">
                                    <td align="center"><input type="checkbox" name="book_ids[]" value="${data.book.id}" checked></td>
                                    <td>${data.book.judul}</td>
                                    <td>${data.book.penulis}</td>
                                    <td>${data.book.category.nama}</td>
                                    <td align="center">${data.book.jumlah_total}</td>
                                    <td align="center">
                                        <input type="number" name="books[${data.book.id}]" class="book-qty-input" min="0" max="${data.book.jumlah_total}" value="1" data-book-id="${data.book.id}" data-category-id="${data.book.category_id}" style="width:70px; text-align: center;">
                                    </td>
                                </tr>`;
                                tabelBody.insertAdjacentHTML('afterbegin', newRow);

                                selectedBooks[data.book.id] = "1";
                                localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                                updateCounter();
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            alert('Gagal memproses data.');
                        })
                        .finally(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        });
                });
            }
        });

        // ==========================================
        // FITUR SORTIR TABEL (A-Z & DIGITAL COUNTER)
        // ==========================================
        let currentSortColumn = -1;
        let isAscending = true;

        function sortTable(columnIndex) {
            const tableBody = document.getElementById("tabelBukuBody");
            const rows = Array.from(tableBody.querySelectorAll("tr"));

            // Tentukan arah sortir (Toggle Ascending / Descending)
            if (currentSortColumn === columnIndex) {
                isAscending = !isAscending;
            } else {
                isAscending = true;
                currentSortColumn = columnIndex;
            }

            // 1. Reset semua ikon panah ke default (↕️) dan diredupkan
            for (let i = 1; i <= 4; i++) {
                let icon = document.getElementById("icon-col-" + i);
                if (icon) {
                    icon.innerText = "↕️";
                    icon.style.opacity = "0.3";
                }
            }

            // 2. Nyalakan ikon panah pada kolom yang sedang diklik (🔼 atau 🔽)
            const activeIcon = document.getElementById("icon-col-" + columnIndex);
            if (activeIcon) {
                activeIcon.innerText = isAscending ? "🔼" : "🔽";
                activeIcon.style.opacity = "1"; // Bikin terang menderang
            }

            // 3. Jalankan algoritma pengurutan baris
            rows.sort((rowA, rowB) => {
                let cellA = rowA.children[columnIndex].innerText.trim();
                let cellB = rowB.children[columnIndex].innerText.trim();

                // Jika kolom yang dipilih adalah "Stok Buku" (Angka/Numerik)
                if (columnIndex === 4) {
                    let numA = parseInt(cellA) || 0;
                    let numB = parseInt(cellB) || 0;
                    return isAscending ? numA - numB : numB - numA;
                }

                // Jika kolom teks biasa (String)
                return isAscending ?
                    cellA.localeCompare(cellB, 'id', {
                        sensitivity: 'base'
                    }) :
                    cellB.localeCompare(cellA, 'id', {
                        sensitivity: 'base'
                    });
            });

            // 4. Render ulang tabel
            rows.forEach(row => tableBody.appendChild(row));
        }
    </script>
@endsection
