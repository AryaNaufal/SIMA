<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Loan;
use App\Models\LoanLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $assetAvailable = Asset::where('status','AVAILABLE')->count();
        $assetBorrowed  = Asset::where('status','BORROWED')->count();
        $loanRequested  = Loan::where('status','REQUESTED')->count();

        $overdueLoans = Loan::with(['asset','user'])
            ->whereIn('status', ['APPROVED','BORROWED'])
            ->where('end_at', '<', now())
            ->orderBy('end_at')
            ->limit(8)
            ->get();

        $latestLogs = LoanLog::with('loan.asset')
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'assetAvailable','assetBorrowed','loanRequested','overdueLoans','latestLogs'
        ));
    }
}
