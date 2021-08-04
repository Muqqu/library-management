<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function inventory(Request $request): View
    {
        $search = $request->string('search')->toString();
        $availability = $request->string('availability')->toString();

        $books = $this->inventoryQuery($search, $availability)
            ->paginate(15)
            ->withQueryString();

        return view('reports.inventory', [
            'books' => $books,
            'search' => $search,
            'availability' => $availability,
        ]);
    }

    public function inventoryCsv(Request $request): StreamedResponse
    {
        $search = $request->string('search')->toString();
        $availability = $request->string('availability')->toString();

        return response()->streamDownload(function () use ($search, $availability) {
            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'Title',
                'Author',
                'ISBN',
                'Category',
                'Total Copies',
                'Available Copies',
                'Active Loans',
                'Active Reservations',
            ]);

            $this->inventoryQuery($search, $availability)
                ->chunk(100, function ($books) use ($output) {
                    foreach ($books as $book) {
                        fputcsv($output, [
                            $book->title,
                            $book->author,
                            $book->isbn,
                            $book->category,
                            $book->quantity,
                            $book->available_copies,
                            $book->active_loans_count,
                            $book->active_reservations_count,
                        ]);
                    }
                });

            fclose($output);
        }, 'library-inventory.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function overdue(Request $request): View
    {
        $search = $request->string('search')->toString();

        $loans = Loan::query()
            ->with(['book', 'member'])
            ->whereNull('returned_at')
            ->whereDate('due_at', '<', today())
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
            ->oldest('due_at')
            ->paginate(15)
            ->withQueryString();

        return view('reports.overdue', [
            'loans' => $loans,
            'search' => $search,
        ]);
    }

    private function inventoryQuery(string $search, string $availability)
    {
        return Book::query()
            ->withCount(['activeLoans', 'activeReservations'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($availability === 'available', fn ($query) => $query->where('available_copies', '>', 0))
            ->when($availability === 'unavailable', fn ($query) => $query->where('available_copies', 0))
            ->when($availability === 'low', fn ($query) => $query->whereColumn('available_copies', '<=', 'quantity')->where('available_copies', '<=', 1))
            ->orderBy('title');
    }
}
