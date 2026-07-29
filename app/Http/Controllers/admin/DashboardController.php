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
        // 1. Bulanan (12 Bulan Tahun Ini)
        $monthlyData = array_fill(1, 12, 0);
        $monthlyLoans = Loan::selectRaw('MONTH(tanggal_pinjam) as month, COUNT(*) as count')
            ->whereYear('tanggal_pinjam', date('Y'))
            ->groupBy('month')
            ->get();
        foreach ($monthlyLoans as $m) {
            $monthlyData[$m->month] = $m->count;
        }
        $monthlyValues = array_values($monthlyData);

        // 2. Mingguan (4 Minggu Terakhir)
        $weeklyValues = [];
        $weeklyLabels = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = \Carbon\Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = \Carbon\Carbon::now()->subWeeks($i)->endOfWeek();
            $count = Loan::whereBetween('tanggal_pinjam', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])->count();

            $weeklyValues[] = $count;
            $weeklyLabels[] = 'Mgg ' . (4 - $i) . ' (' . $startOfWeek->format('d M') . ')';
        }

        // 3. Tahunan (5 Tahun Terakhir)
        $yearlyValues = [];
        $yearlyLabels = [];
        $currentYear = intval(date('Y'));
        for ($i = 4; $i >= 0; $i--) {
            $year = $currentYear - $i;
            $count = Loan::whereYear('tanggal_pinjam', $year)->count();

            $yearlyValues[] = $count;
            $yearlyLabels[] = strval($year);
        }

        return view('backend.dashboard', [
            'totalBooks'      => Book::count(),
            'activeLoans'     => Loan::where('status', 'on_loan')->count(),
            'pendingRequests' => LoanRequest::where('status', 'pending')
                ->whereNotNull('surat_pengajuan')
                ->count(),
            'totalUsers'      => User::count(),

            // LOANS (on_loan & returned)
            'latestLoans' => Loan::with('loanRequest')
                ->latest()
                ->take(5)
                ->get(),

            // REQUESTS (pending & rejected)
            // REQUESTS (pending & rejected)
            'latestRequests' => LoanRequest::whereNotNull('surat_pengajuan')
                ->latest()
                ->take(5)
                ->get(),
            // CHART DATA
            'monthlyValues' => $monthlyValues,
            'weeklyValues'  => $weeklyValues,
            'weeklyLabels'  => $weeklyLabels,
            'yearlyValues'  => $yearlyValues,
            'yearlyLabels'  => $yearlyLabels,
        ]);
    }
}
