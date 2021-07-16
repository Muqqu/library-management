<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $books = Book::query()
            ->withCount('activeLoans')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('books.create', [
            'book' => new Book([
                'quantity' => 1,
                'available_copies' => 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedBook($request);

        $book = Book::create($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Book added to the catalogue.');
    }

    public function show(Book $book): View
    {
        $book->load([
            'loans' => fn ($query) => $query->with('member')->latest('issued_at')->latest(),
            'reservations' => fn ($query) => $query->with('member')->latest('reserved_at')->latest(),
        ]);

        return view('books.show', [
            'book' => $book,
        ]);
    }

    public function edit(Book $book): View
    {
        return view('books.edit', [
            'book' => $book,
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validatedBook($request, $book);

        $book->update($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Book details updated.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->activeLoans()->exists()) {
            return redirect()
                ->route('books.show', $book)
                ->with('error', 'Return all active loans before deleting this book.');
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book removed from the catalogue.');
    }

    private function validatedBook(Request $request, ?Book $book = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('books', 'isbn')->ignore($book),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:' . now()->year],
            'quantity' => ['required', 'integer', 'min:0'],
            'available_copies' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        if ($validated['available_copies'] > $validated['quantity']) {
            throw ValidationException::withMessages([
                'available_copies' => 'Available copies cannot be greater than total copies.',
            ]);
        }

        return $validated;
    }
}
