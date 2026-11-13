<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanServiceTest extends TestCase
{
    use RefreshDatabase;

    protected LoanService $loanService;
    protected User $member;
    protected Category $category;
    protected Book $book;

    protected function setUp(): void
    {
        parent::setUp();
        $this->loanService = app(LoanService::class);

        $this->member = User::factory()->create(['role' => 'member']);
        $this->category = Category::create(['name' => 'IT', 'slug' => 'it']);
        $this->book = Book::create([
            'category_id' => $this->category->id,
            'title'       => 'Pemrograman Web',
            'author'      => 'Penulis',
            'publisher'   => 'Penerbit',
            'year'        => 2024,
            'isbn'        => '123-456-789',
            'stock'       => 2,
        ]);
    }

    public function test_borrow_decrements_book_stock_and_creates_loan(): void
    {
        $loan = $this->loanService->borrow($this->member->id, $this->book->id);

        $this->assertSame(1, $this->book->fresh()->stock);
        $this->assertSame('dipinjam', $loan->status);
        $this->assertSame($this->member->id, $loan->user_id);
    }

    public function test_borrow_fails_when_stock_is_zero(): void
    {
        $this->book->update(['stock' => 0]);

        $this->expectException(\Exception::class);
        $this->loanService->borrow($this->member->id, $this->book->id);
    }

    public function test_borrow_fails_when_active_loan_quota_exceeded(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $b = Book::create([
                'category_id' => $this->category->id,
                'title'       => 'Book ' . $i,
                'author'      => 'A',
                'publisher'   => 'P',
                'year'        => 2024,
                'isbn'        => 'ISBN-' . $i,
                'stock'       => 5,
            ]);
            $this->loanService->borrow($this->member->id, $b->id);
        }

        $anotherBook = Book::create([
            'category_id' => $this->category->id,
            'title'       => 'Over Book',
            'author'      => 'A',
            'publisher'   => 'P',
            'year'        => 2024,
            'isbn'        => 'ISBN-OVER',
            'stock'       => 5,
        ]);

        $this->expectException(\Exception::class);
        $this->loanService->borrow($this->member->id, $anotherBook->id);
    }

    public function test_return_calculates_fine_when_overdue(): void
    {
        $loan = Loan::create([
            'user_id'   => $this->member->id,
            'book_id'   => $this->book->id,
            'loan_date' => Carbon::today()->subDays(9),
            'due_date'  => Carbon::today()->subDays(2),
            'status'    => 'dipinjam',
            'fine'      => 0,
        ]);
        $this->book->update(['stock' => 0]);

        $returnedLoan = $this->loanService->returnBook($loan->id);

        $this->assertSame('terlambat', $returnedLoan->status);
        $this->assertSame(2000, $returnedLoan->fine);
        $this->assertSame(1, $this->book->fresh()->stock);
    }

    public function test_return_fails_when_already_returned(): void
    {
        $loan = Loan::create([
            'user_id'     => $this->member->id,
            'book_id'     => $this->book->id,
            'loan_date'   => Carbon::today(),
            'due_date'    => Carbon::today()->addDays(7),
            'return_date' => Carbon::today(),
            'status'      => 'dikembalikan',
            'fine'        => 0,
        ]);

        $this->expectException(\Exception::class);
        $this->loanService->returnBook($loan->id);
    }
}
