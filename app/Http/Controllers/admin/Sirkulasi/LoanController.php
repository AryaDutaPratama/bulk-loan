<?php

namespace App\Http\Controllers\Admin\Sirkulasi;

use App\Http\Controllers\Controller;
use App\Models\Loan;

class LoanController extends Controller
{
    /**
     * Daftar peminjaman aktif
     */
    public function active()
    {
        $loans = Loan::with([
            'loanRequest.category',
            'loanRequest.user',
            'items'
        ])
        ->where('status', 'on_loan')
        ->latest()
        ->get();

        return view('backend.sirkulasi.loans.active', compact('loans'));
    }

    public function items(Loan $loan)
{
    $loan->load([
        'items.book',
        'loanRequest'
    ]);

    return view(
        'backend.sirkulasi.loans.items',
        compact('loan')
    );
}



}
