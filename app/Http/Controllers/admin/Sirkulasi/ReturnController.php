<?php

namespace App\Http\Controllers\Admin\Sirkulasi;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanRequest;
use App\Models\LoanItem;
use App\Models\ReturnModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $loans = Loan::with([
            'loanRequest',
            'items'
        ])
            ->where('status', 'on_loan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    // 1. Pencarian normal ke kolom ID (kalau user cuma ngetik angka "12")
                    $q->where('id', 'like', "%{$search}%");

                    // 2. Pencarian Cerdas "LOAN-XXXX" (Menerjemahkan LOAN-0012 menjadi 12)
                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('id', $numericId);
                    }

                    // 3. Pencarian Nama Peminjam & Instansi
                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->get();

        return view('backend.sirkulasi.returns.index', compact('loans', 'search'));
    }

    /* STEP 1 */
    public function step1(Loan $loan)
    {
        // Pastikan memuat relasi yang dibutuhkan agar tidak error di view
        $loan->load(['loanRequest.user', 'items']);

        // Jika status bukan 'on_loan', kembalikan ke index (mencegah bug)
        if ($loan->status !== 'on_loan') {
            return redirect()->route('sirkulasi.returns.index')
                ->with('error', 'Peminjaman ini sudah selesai atau tidak aktif.');
        }

        return view('backend.sirkulasi.returns.step1', compact('loan'));
    }



    public function storeStep1(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id'
        ]);

        session([
            'return.loan_id' => $request->loan_id
        ]);

        return redirect()->route('sirkulasi.returns.step2');
    }



    /* STEP 2 */
    public function step2(Request $request)
    {
        // Ambil ID loan dari query string Step 1
        $loanId = $request->get('loan_id');

        $loan = Loan::with([
            'loanRequest.user',
            'items.book.category'
        ])->findOrFail($loanId);

        // Pastikan hanya loan yang berstatus 'on_loan' yang bisa diproses
        if ($loan->status !== 'on_loan') {
            return redirect()->route('sirkulasi.returns.index')
                ->with('error', 'Peminjaman ini sudah diproses pengembaliannya.');
        }

        return view('backend.sirkulasi.returns.step2', compact('loan'));
    }


    public function store(Request $request)
    {
        $loanId = $request->input('loan_id');
        $loan = Loan::with('items')->findOrFail($loanId);

        $returnsData = $request->input('returns', []);

        DB::transaction(function () use ($loan, $returnsData) {

            // 1. Loop setiap item buku yang dikembalikan
            foreach ($loan->items as $item) {
                $bookId = $item->book_id;

                // Ambil input jumlah kondisi dari form
                $qtyBaik = isset($returnsData[$bookId]['baik']) ? (int)$returnsData[$bookId]['baik'] : 0;
                $qtyRusak = isset($returnsData[$bookId]['rusak']) ? (int)$returnsData[$bookId]['rusak'] : 0;
                $qtyHilang = isset($returnsData[$bookId]['hilang']) ? (int)$returnsData[$bookId]['hilang'] : 0;

                $item->qty_baik = $qtyBaik;
                $item->qty_rusak = $qtyRusak;
                $item->qty_hilang = $qtyHilang;
                $item->save();

                // Total yang dikembalikan (baik + rusak) untuk dikembalikan ke rak/stok tersedia
                // Catatan: Buku hilang tidak dikembalikan ke jumlah_total karena fisiknya hilang.
                $totalKembaliKeStok = $qtyBaik + $qtyRusak;

                // Update statistik di tabel Books kamu
                $book = Book::findOrFail($bookId);

                // Kurangi jumlah_dipinjam sesuai total yang kembali
                // Jika ada buku rusak/hilang, kamu bisa menyesuaikan logika stok internal perpusmu di sini
                $totalItemDipinjam = $item->qty;
                $book->decrement('jumlah_dipinjam', $totalItemDipinjam);

                // Jika buku hilang, kurangi jumlah_total buku di perpustakaan
                if ($qtyHilang > 0) {
                    $book->decrement('jumlah_total', $qtyHilang);
                }

                // Simpan detail kondisi pengembalian ke tabel history/log jika ada (Opsional)
                // Misal ke tabel loan_return_details atau sejenisnya.
            }

            // 2. Update status Loan menjadi 'returned' (Selesai)
            $loan->update([
                'status' => 'returned',
                'tanggal_kembali' => now()
            ]);

            // // 3. Update status di LoanRequest juga menjadi 'returned' / 'completed'
            // if ($loan->loan_request_id) {
            //     \App\Models\LoanRequest::where('id', $loan->loan_request_id)->update([
            //         'status' => 'returned'
            //     ]);
            // }
        });

        return redirect()->route('sirkulasi.returns.history')
            ->with('success', 'Proses pengembalian buku berhasil diselesaikan dan stok telah diperbarui!');
    }

    public function history(Request $request)
    {
        // 1. Tangkap semua inputan dari kotak filter Blade
        $search = $request->search;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        // 2. Query cerdas bergaya profesional (Dynamic Query)
        $loans = Loan::with(['loanRequest', 'items'])
            ->where('status', 'returned') // Wajib: Hanya ambil yang sudah dikembalikan

            // FILTER PENCARIAN TEKS 
            // FILTER PENCARIAN TEKS (ID, Nama Peminjam, Instansi, atau Nama Admin)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%");

                    // Tambahan pencarian langsung ke kolom approved_by (Nama Admin)
                    $q->orWhere('approved_by', 'like', "%{$search}%");

                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('id', $numericId);
                    }

                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })

            // FILTER
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('updated_at', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('updated_at', $tahun);
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('backend.sirkulasi.returns.history', compact('loans'));
    }

    public function exportExcel(Request $request)
    {
        $search = $request->search;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        $loans = Loan::with(['loanRequest', 'items.book'])
            ->where('status', 'returned')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%");

                    // Tambahan pencarian nama admin di excel
                    $q->orWhere('approved_by', 'like', "%{$search}%");

                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('id', $numericId);
                    }
                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            // GANTI tanggal_kembali MENJADI updated_at DI BAWAH INI
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('updated_at', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('updated_at', $tahun);
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        $fileName = 'Laporan_Pengembalian_Sirkulasi_' . date('Ymd_His') . '.csv';

        $headers = array(
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $callback = function () use ($loans) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

            // Tambahkan 'Admin Penyetuju' di array columns
            $columns = ['No', 'ID Transaksi', 'Nama Peminjam', 'Instansi', 'Tanggal Pinjam', 'Tanggal Kembali', 'Admin Penyetuju', 'Total Buku', 'Rincian Buku'];
            fputcsv($file, $columns, ';');

            foreach ($loans as $index => $loan) {
                $rincianBuku = $loan->items->map(function ($item) {
                    return $item->book->judul . ' (' . $item->qty . ' buku)';
                })->implode(', ');

                $row['No']              = $index + 1;
                $row['ID Transaksi']    = 'LOAN-' . str_pad($loan->id, 4, '0', STR_PAD_LEFT);
                $row['Nama Peminjam']   = $loan->loanRequest->nama_lengkap ?? '-';
                $row['Instansi']        = $loan->loanRequest->nama_instansi ?: 'Individu / Pribadi';
                $row['Tanggal Pinjam']  = \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('Y-m-d');
                $row['Tanggal Kembali'] = \Carbon\Carbon::parse($loan->updated_at)->format('Y-m-d');
                // Tambahkan baris ini
                $row['Admin Penyetuju'] = $loan->approved_by ?? '-';
                $row['Total Buku']      = $loan->items->sum('qty');
                $row['Rincian Buku']    = $rincianBuku;

                fputcsv($file, array_values($row), ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function cetakLaporan(Request $request)
    {
        $search = $request->search;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        $loans = \App\Models\Loan::with(['loanRequest', 'items.book'])
            ->where('status', 'returned')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%");
                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('id', $numericId);
                    }
                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('updated_at', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('updated_at', $tahun);
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('backend.sirkulasi.returns.cetak-laporan', compact('loans', 'bulan', 'tahun'));
    }

    public function show(Loan $loan)
    {
        abort_if($loan->status !== 'returned', 404);

        $loan->load([
            'loanRequest',
            'items.book'
        ]);

        return view('backend.sirkulasi.returns.show', compact('loan'));
    }
    public function allHistory()
    {
        // 1. DATA DARI LOAN REQUEST (pending, rejected, approved)
        $requests = LoanRequest::latest()
            ->get()
            ->map(function ($item) {
                return (object) [
                    'nama_lengkap'        => $item->nama_lengkap,
                    'nama_instansi'       => $item->nama_instansi,
                    'tanggal_pinjam'      => null,
                    'tanggal_jatuh_tempo' => null,
                    'status'              => $item->status, // pending, rejected, approved
                    'source'              => 'request',
                    'id'                  => $item->id,
                ];
            });

        // 2. DATA DARI LOAN (on_loan, returned)
        $loans = Loan::with('loanRequest')
            ->latest()
            ->get()
            ->map(function ($item) {
                return (object) [
                    'nama_lengkap'        => $item->loanRequest->nama_lengkap ?? '-',
                    'nama_instansi'       => $item->loanRequest->nama_instansi ?? '-',
                    'tanggal_pinjam'      => $item->tanggal_pinjam,
                    'tanggal_jatuh_tempo' => $item->tanggal_jatuh_tempo,
                    'status'              => $item->status, // on_loan, returned
                    'source'              => 'loan',
                    'id'                  => $item->id,
                ];
            });

        // 3. GABUNGKAN & URUTKAN
        $histories = $requests
            ->merge($loans)
            ->sortByDesc(function ($item) {
                return $item->id;
            })
            ->values();

        return view('backend.sirkulasi.returns.history-all', compact('histories'));
    }

    public function cetakDetail(Loan $loan)
    {
        // Load relasi yang dibutuhkan untuk kertas cetak
        $loan->load([
            'loanRequest.user',
            'loanRequest.categories',
            'items.book.category'
        ]);

        return view('backend.sirkulasi.returns.cetak', compact('loan'));
    }

    public function cetakBukti(Loan $loan)
    {
        $loan->load(['loanRequest', 'items.book.category']);
        return view('backend.sirkulasi.returns.cetak-bukti', compact('loan'));
    }
}
