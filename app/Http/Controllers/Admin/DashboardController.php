<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks   = Book::count();
        $totalStock   = Book::sum('stock');
        $totalMembers = User::where('role', 'member')->count();
        $activeLoans  = Loan::where('status', 'dipinjam')->count();
        $overdueLoans = Loan::where('status', 'dipinjam')
            ->where('due_date', '<', Carbon::today())
            ->count();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalStock',
            'totalMembers',
            'activeLoans',
            'overdueLoans'
        ));
    }
}
