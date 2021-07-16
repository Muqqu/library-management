<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Reservation;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $activeLoans = Loan::whereNull('returned_at');

        return view('dashboard', [
            'bookCount' => Book::count(),
            'memberCount' => Member::count(),
            'activeLoanCount' => (clone $activeLoans)->count(),
            'overdueLoanCount' => (clone $activeLoans)->whereDate('due_at', '<', today())->count(),
            'reservationCount' => Reservation::where('status', 'pending')->whereDate('expires_at', '>=', today())->count(),
            'availableCopies' => Book::sum('available_copies'),
            'recentLoans' => Loan::with(['book', 'member'])
                ->latest('issued_at')
                ->latest()
                ->limit(6)
                ->get(),
            'recentReservations' => Reservation::with(['book', 'member'])
                ->latest('reserved_at')
                ->latest()
                ->limit(6)
                ->get(),
            'lowStockBooks' => Book::where('available_copies', '<=', 1)
                ->orderBy('available_copies')
                ->orderBy('title')
                ->limit(6)
                ->get(),
        ]);
    }
}
