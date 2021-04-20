<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $loans = Loan::query()
            ->with(['book', 'member'])
            ->when($status === 'active', fn ($query) => $query->whereNull('returned_at'))
            ->when($status === 'returned', fn ($query) => $query->whereNotNull('returned_at'))
            ->when($status === 'overdue', fn ($query) => $query->whereNull('returned_at')->whereDate('due_at', '<', today()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('book', function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('isbn', 'like', "%{$search}%");
                    })->orWhereHas('member', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                });
            })
            ->latest('issued_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('loans.create', [
            'loan' => new Loan([
                'issued_at' => today(),
                'due_at' => today()->addDays(14),
            ]),
            'books' => Book::where('available_copies', '>', 0)->orderBy('title')->get(),
            'members' => Member::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'member_id' => ['required', 'exists:members,id'],
            'issued_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:issued_at'],
            'notes' => ['nullable', 'string'],
        ]);

        $loan = DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'No copies of this book are currently available.',
                ]);
            }

            $book->decrement('available_copies');

            return Loan::create([
                ...$validated,
                'status' => 'issued',
            ]);
        });

        return redirect()
            ->route('loans.show', $loan)
            ->with('success', 'Book issued successfully.');
    }

    public function show(Loan $loan): View
    {
        $loan->load(['book', 'member']);

        return view('loans.show', [
            'loan' => $loan,
        ]);
    }

    public function markReturned(Loan $loan): RedirectResponse
    {
        if ($loan->returned_at !== null) {
            return redirect()
                ->route('loans.show', $loan)
                ->with('error', 'This loan is already marked as returned.');
        }

        DB::transaction(function () use ($loan) {
            $book = Book::whereKey($loan->book_id)->lockForUpdate()->firstOrFail();

            $loan->update([
                'returned_at' => today(),
                'status' => 'returned',
            ]);

            $book->available_copies = min($book->quantity, $book->available_copies + 1);
            $book->save();
        });

        return redirect()
            ->route('loans.show', $loan)
            ->with('success', 'Book marked as returned.');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        DB::transaction(function () use ($loan) {
            if ($loan->returned_at === null) {
                $book = Book::whereKey($loan->book_id)->lockForUpdate()->first();

                if ($book !== null) {
                    $book->available_copies = min($book->quantity, $book->available_copies + 1);
                    $book->save();
                }
            }

            $loan->delete();
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Loan record deleted.');
    }
}
