<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\LoanRequest;

class DashboardController extends Controller
{
    public function index()
    {
       return view('backend.dashboard', [
        'totalBooks'      => Book::count(),
        'activeLoans'     => Loan::where('status', 'on_loan')->count(),
        'pendingRequests' => LoanRequest::where('status', 'pending')->count(),
        // 'totalUsers'      => User::count(),

        // LOANS (on_loan & returned)
        'latestLoans' => Loan::with('loanRequest')
            ->latest()
            ->take(5)
            ->get(),

        // REQUESTS (pending & rejected)
        'latestRequests' => LoanRequest::latest()
            ->take(5)
            ->get(),
    ]);
    }
}
