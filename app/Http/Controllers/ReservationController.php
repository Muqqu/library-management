<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Reservation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $reservations = Reservation::query()
            ->with(['book', 'member'])
            ->when($status === 'pending', fn ($query) => $query->where('status', 'pending')->whereDate('expires_at', '>=', today()))
            ->when($status === 'expired', fn ($query) => $query->where('status', 'pending')->whereDate('expires_at', '<', today()))
            ->when(in_array($status, ['fulfilled', 'cancelled'], true), fn ($query) => $query->where('status', $status))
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
            ->latest('reserved_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reservations.index', [
            'reservations' => $reservations,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('reservations.create', [
            'reservation' => new Reservation([
                'reserved_at' => today(),
                'expires_at' => today()->addDays(7),
            ]),
            'books' => Book::orderBy('title')->get(),
            'members' => Member::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'member_id' => ['required', 'exists:members,id'],
            'reserved_at' => ['required', 'date'],
            'expires_at' => ['required', 'date', 'after_or_equal:reserved_at'],
            'notes' => ['nullable', 'string'],
        ]);

        $duplicate = Reservation::where('book_id', $validated['book_id'])
            ->where('member_id', $validated['member_id'])
            ->where('status', 'pending')
            ->whereDate('expires_at', '>=', today())
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'member_id' => 'This member already has an active reservation for this book.',
            ]);
        }

        $reservation = Reservation::create([
            ...$validated,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', 'Reservation created.');
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load(['book', 'member']);

        return view('reservations.show', [
            'reservation' => $reservation,
        ]);
    }

    public function fulfill(Reservation $reservation): RedirectResponse
    {
        if ($reservation->display_status !== 'pending') {
            return redirect()
                ->route('reservations.show', $reservation)
                ->with('error', 'Only pending reservations can be fulfilled.');
        }

        $loan = DB::transaction(function () use ($reservation) {
            $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();

            if ($book->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'No copies are available to fulfill this reservation.',
                ]);
            }

            $book->decrement('available_copies');

            $reservation->update([
                'fulfilled_at' => today(),
                'status' => 'fulfilled',
            ]);

            return Loan::create([
                'book_id' => $reservation->book_id,
                'member_id' => $reservation->member_id,
                'issued_at' => today(),
                'due_at' => today()->addDays(14),
                'status' => 'issued',
                'notes' => 'Created from reservation #' . $reservation->id,
            ]);
        });

        return redirect()
            ->route('loans.show', $loan)
            ->with('success', 'Reservation fulfilled and loan created.');
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        if ($reservation->display_status !== 'pending') {
            return redirect()
                ->route('reservations.show', $reservation)
                ->with('error', 'Only pending reservations can be cancelled.');
        }

        $reservation->update([
            'cancelled_at' => today(),
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', 'Reservation cancelled.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservation record deleted.');
    }
}
