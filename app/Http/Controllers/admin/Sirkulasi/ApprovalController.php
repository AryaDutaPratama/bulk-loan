<?php

namespace App\Http\Controllers\Admin\Sirkulasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\LoanRequest;
use Carbon\Carbon;



class ApprovalController extends Controller
{
    public function index()
    {
        // UBAH 'category' MENJADI 'categories'
        $requests = LoanRequest::with(['user', 'categories'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('backend.sirkulasi.approvals.index', compact('requests'));
    }

    public function step1($id)
    {
        // UBAH 'category' MENJADI 'categories'
        $loan = LoanRequest::with(['categories', 'user'])
            ->findOrFail($id);

        return view('backend.sirkulasi.approvals.step1', compact('loan'));
    }

    public function step2(Request $request, $id)
    {
        $loan = LoanRequest::with('categories')->findOrFail($id);
        if ($loan->status !== 'pending') {
            return redirect()
                ->route('sirkulasi.approvals.index')
                ->with('error', 'Permohonan sudah diproses');
        }


        // 🔒 pastikan masih pending
        if ($loan->status !== 'pending') {
            return redirect()
                ->route('sirkulasi.approvals.index')
                ->with('error', 'Status permohonan tidak valid');
        }

        // 🔒 pastikan step 1 sudah ada datanya
        if (
            !$loan->nama_lengkap ||
            !$loan->nama_instansi ||
            !$loan->jumlah_buku
        ) {
            return redirect()
                ->route('sirkulasi.approvals.step1', $id)
                ->with('error', 'Data pemohon belum lengkap');
        }

        $query = Book::with('category');

        // SEARCH judul / penulis
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        // FILTER kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // hanya buku yang stoknya tersedia
        $query->whereRaw('(jumlah_total - jumlah_dipinjam) > 0');

        $books = $query->get();
        $categories = Category::all();


        return view('backend.sirkulasi.approvals.step2', compact(
            'books',
            'categories',
            'id',
            'loan'
        ));
    }

    public function storeStep2(Request $request, $id)
    {
        // Validasi wajib isi nama admin penyetuju
        $request->validate([
            'approved_by' => 'required|string|max:255'
        ], [
            'approved_by.required' => 'Nama Admin Penyetuju wajib diisi!'
        ]);

        // books = [book_id => qty]
        $booksWithQty = collect($request->books ?? [])
            ->filter(fn($qty) => $qty > 0);

        if ($booksWithQty->isEmpty()) {
            return back()->with('error', 'Pilih minimal 1 buku dengan qty > 0');
        }

        // simpan buku dan nama admin ke session
        session([
            'approval_books_' . $id => $booksWithQty->toArray(),
            'approved_by_' . $id    => $request->approved_by
        ]);

        return redirect()
            ->route('sirkulasi.approvals.step3', $id);
    }


    public function step3($id)
    {
        $loan = LoanRequest::with(['user', 'categories'])
            ->findOrFail($id);


        $booksWithQty = session('approval_books_' . $id);

        if (!$booksWithQty || count($booksWithQty) === 0) {
            return redirect()
                ->route('sirkulasi.approvals.step2', $id)
                ->with('error', 'Silakan pilih buku terlebih dahulu');
        }

        // ⬅️ INI POTONGAN KODE KAMU
        $books = Book::with('category')
            ->whereIn('id', array_keys($booksWithQty))
            ->get();

        return view('backend.sirkulasi.approvals.step3', compact(
            'loan',
            'books',
            'booksWithQty',
            'id'
        ));
    }



    public function reject($id)
    {
        $request = LoanRequest::findOrFail($id);
        $request->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Permohonan ditolak');
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'bast_file' => 'required|file|mimes:pdf,jpg,jpeg,png'
        ]);

        $bookIds = session('approval_books_' . $id, []);
        $approvedBy = session('approved_by_' . $id); // Ambil nama admin dari session

        if (empty($bookIds)) {
            return back()->with('error', 'Data buku tidak ditemukan');
        }

        // Tambahkan $approvedBy ke dalam klausa use() agar terbaca di dalam transaksi
        DB::transaction(function () use ($request, $bookIds, $id, $approvedBy) {

            // upload BAST
            $path = $request->file('bast_file')->store('bast', 'public');

            // buat loan aktif beserta nama admin penyetuju
            $loanRequest = LoanRequest::findOrFail($id);

            // Hitung jatuh tempo berdasarkan input user (tgl_pinjam + durasi)
            // Jika user tidak isi durasi, defaultnya pakai 7 hari
            $durasiHari = $loanRequest->durasi_peminjaman ?? 7;

            // Gunakan Carbon untuk memastikan penambahan harinya akurat
            $tanggalPinjam = $loanRequest->tanggal_pinjam ? \Carbon\Carbon::parse($loanRequest->tanggal_pinjam) : now();
            $jatuhTempo = (clone $tanggalPinjam)->addDays($durasiHari);

            $loan = Loan::create([
                'loan_request_id' => $id,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_jatuh_tempo' => $jatuhTempo,
                'status' => 'on_loan',
                'bast_admin' => $path,
                'approved_by' => $approvedBy
            ]);

            // simpan item + qty
            foreach ($bookIds as $bookId => $qty) {
                LoanItem::create([
                    'loan_id' => $loan->id,
                    'book_id' => $bookId,
                    'qty' => $qty
                ]);

                Book::where('id', $bookId)
                    ->increment('jumlah_dipinjam', $qty);
            }

            // Update status permohonan
            LoanRequest::where('id', $id)->update([
                'status' => 'approved',
                'current_step' => 3,
                'approved_at' => now()
            ]);
        });

        // bersihkan semua session step yang berkaitan
        session()->forget(['approval_books_' . $id, 'approved_by_' . $id]);

        return redirect()
            ->route('sirkulasi.approvals.index')
            ->with('success', 'Peminjaman berhasil diaktifkan');
    }

    // FITUR QUICK ADD BUKU (VERSI AJAX)
    public function storeQuickBook(Request $request, $id)
    {
        $request->validate([
            'judul'         => 'required|string|max:255',
            'penulis'       => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'jumlah_total'  => 'required|integer|min:1',
        ]);

        $book = Book::create([
            'judul'           => $request->judul,
            'penulis'         => $request->penulis,
            'category_id'     => $request->category_id,
            'jumlah_total'    => $request->jumlah_total,
            'jumlah_dipinjam' => 0,
        ]);

        // Panggil relasi kategori biar namanya bisa ditampilin di Javascript
        $book->load('category');

        // Kembalikan response berupa JSON
        return response()->json([
            'success' => true,
            'book'    => $book,
            'message' => 'Buku berhasil ditambahkan!'
        ]);
    }
}
