<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LoanRequestController extends Controller
{
    public function index()
    {
        $loanRequests = LoanRequest::with('loan')
            ->where('user_id', auth()
                ->id())

            ->latest()
            ->get();

        return view('frontend.user.peminjaman.index', compact('loanRequests'));
    }

    /* =====================
       STEP 1
    ===================== */
    public function step1()
    {
        return view('frontend.user.peminjaman.step-1');
    }

    public function storeStep1(Request $request)
    {
        $request->validate([
            'nama_lengkap'      => 'required',
            'email_peminjam'    => 'required|email',
            'no_identitas'      => 'required',
            'no_hp'             => 'required',
            'jabatan_peminjam'  => 'nullable',

            'nama_instansi'          => 'required',
            'jenis_instansi'    => 'required',
            'alamat_instansi'   => 'required',
            'email_instansi'    => 'nullable|email',
            'telepon_instansi'  => 'nullable',
        ]);

        $loan = LoanRequest::updateOrCreate(
            [
                'id'      => session('loan_request_id'),
                'user_id' => Auth::id(),
            ],
            [
                'nama_lengkap'     => $request->nama_lengkap,
                'email_peminjam'   => $request->email_peminjam,
                'no_identitas'     => $request->no_identitas,
                'no_hp'            => $request->no_hp,
                'jabatan_peminjam' => $request->jabatan_peminjam,
                'nama_instansi'    => $request->nama_instansi,
                'jenis_instansi'   => $request->jenis_instansi,
                'alamat_instansi'  => $request->alamat_instansi,
                'email_instansi'   => $request->email_instansi,
                'telepon_instansi' => $request->telepon_instansi,
                'status'           => 'pending',
                'current_step'     => 2,
            ]
        );

        // Simpan ID yang baru dibuat/diupdate ke session
        session(['loan_request_id' => $loan->id]);

        return redirect()->route('user.peminjaman.step2');
    }


    /* =====================
       STEP 2
    ===================== */
    public function step2()
    {
        $categories = Category::all();
        return view('frontend.user.peminjaman.step-2', compact('categories'));
    }

    public function storeStep2(Request $request)
    {
        // 1. Validasi dirubah untuk menerima array (category_ids)
        $request->validate([
            'tanggal_pinjam'    => 'required|date',
            'durasi_peminjaman' => 'required|integer|min:1',
            'jumlah_buku'       => 'required|integer|min:1',
            'category_ids'      => 'required|array|min:1', // Harus array dan minimal pilih 1
            'category_ids.*'    => 'exists:categories,id'  // Validasi tiap ID yang dipilih
        ]);

        $loan = LoanRequest::findOrFail(session('loan_request_id'));

        // 2. Update data dasar (Kolom category_id dihapus dari sini)
        $loan->update([
            'tanggal_pinjam'    => $request->tanggal_pinjam,
            'durasi_peminjaman' => $request->durasi_peminjaman,
            'jumlah_buku'       => $request->jumlah_buku,
            'current_step'      => 3
        ]);

        // 3. Simpan relasi ke tabel pivot menggunakan sync()
        // Ini akan otomatis mengisi tabel category_loan_request
        $loan->categories()->sync($request->category_ids);

        return redirect()->route('user.peminjaman.step3');
    }

    /* =====================
        STEP 3
    ===================== */
    public function step3()
    {
        return view('frontend.user.peminjaman.step-3');
    }

    public function storeStep3(Request $request)
    {
        $request->validate([
            'surat_pengajuan' => 'required|mimes:pdf|max:2048',
            'setuju_syarat'   => 'required'
        ]);

        $loan = LoanRequest::findOrFail(session('loan_request_id'));

        $path = $request->file('surat_pengajuan')->store('surat_pengajuan', 'public');

        $loan->update([
            'surat_pengajuan' => $path,
            'status'          => 'pending',
            // current_step tetap 3 atau bisa dianggap selesai
        ]);

        // Hapus session agar proses dimulai dari awal jika ingin input lagi
        session()->forget('loan_request_id');

        return redirect()->route('user.loan_requests.index')
            ->with('success', 'Pengajuan berhasil dikirim');
    }

    public function show(LoanRequest $loanRequest)
    {
        return view('frontend.user.peminjaman.show', compact('loanRequest'));
    }

    public function destroy(LoanRequest $loanRequest)
    {
        $loanRequest->delete();

        return redirect()
            ->route('user.loan_requests.index')
            ->with('success', 'Pengajuan berhasil dihapus');
    }
}
