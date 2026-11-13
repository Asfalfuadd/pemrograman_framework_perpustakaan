<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function __construct(
        protected LoanService $loanService
    ) {}

    public function index()
    {
        $loans = Loan::with(['user', 'book'])->latest('loan_date')->paginate(15);
        $members = User::where('role', 'member')->orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('admin.loans.index', compact('loans', 'members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
        ]);

        try {
            $this->loanService->borrow((int) $validated['user_id'], (int) $validated['book_id']);
            return redirect()->route('admin.loans.index')->with('success', 'Transaksi peminjaman berhasil dicatat.');
        } catch (\Exception $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }
    }

    public function returnBook(Loan $loan)
    {
        try {
            $result = $this->loanService->returnBook($loan->id);

            $msg = 'Buku berhasil dikembalikan.';
            if ($result->fine > 0) {
                $msg .= ' Denda keterlambatan: Rp ' . number_format($result->fine, 0, ',', '.');
            }

            return redirect()->route('admin.loans.index')->with('success', $msg);
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
