@extends('layouts.app')

@section('title', 'Dashboard - Library Management')
@section('heading', 'Dashboard')
@section('subheading', 'Track catalogue health, member activity, and current loans.')

@section('actions')
    <a class="btn primary" href="{{ route('loans.create') }}">Issue Book</a>
    <a class="btn" href="{{ route('reservations.create') }}">Reserve Book</a>
    <a class="btn" href="{{ route('books.create') }}">Add Book</a>
@endsection

@section('content')
    <section class="grid stats">
        <div class="card">
            <div class="stat-label">Books</div>
            <div class="stat-value">{{ $bookCount }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Members</div>
            <div class="stat-value">{{ $memberCount }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Active Loans</div>
            <div class="stat-value">{{ $activeLoanCount }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Overdue</div>
            <div class="stat-value">{{ $overdueLoanCount }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Reservations</div>
            <div class="stat-value">{{ $reservationCount }}</div>
        </div>
        <div class="card">
            <div class="stat-label">Available Copies</div>
            <div class="stat-value">{{ $availableCopies }}</div>
        </div>
    </section>

    <section class="grid two-col">
        <div class="panel">
            <div class="panel-header">
                <h2>Recent Loans</h2>
                <a class="link" href="{{ route('loans.index') }}">View all</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Member</th>
                        <th>Due</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentLoans as $loan)
                        <tr>
                            <td><a class="link" href="{{ route('loans.show', $loan) }}">{{ $loan->book->title }}</a></td>
                            <td>{{ $loan->member->name }}</td>
                            <td>{{ $loan->due_at->format('M d, Y') }}</td>
                            <td>
                                @if ($loan->returned_at)
                                    <span class="badge">Returned</span>
                                @elseif ($loan->is_overdue)
                                    <span class="badge danger">Overdue</span>
                                @else
                                    <span class="badge warn">Issued</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="4">No loans recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2>Recent Reservations</h2>
                <a class="link" href="{{ route('reservations.index') }}">View all</a>
            </div>
            <div class="panel-body">
                @forelse ($recentReservations as $reservation)
                    <p>
                        <a class="link" href="{{ route('reservations.show', $reservation) }}">{{ $reservation->book->title }}</a><br>
                        <span class="meta">{{ $reservation->member->name }} - {{ ucfirst($reservation->display_status) }}</span>
                    </p>
                @empty
                    <p class="empty">No reservations recorded yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="panel" style="margin-top: 16px;">
        <div class="panel-header">
            <h2>Low Availability</h2>
            <a class="link" href="{{ route('books.index') }}">Catalogue</a>
        </div>
        <div class="panel-body">
            @forelse ($lowStockBooks as $book)
                <p>
                    <a class="link" href="{{ route('books.show', $book) }}">{{ $book->title }}</a><br>
                    <span class="meta">{{ $book->available_copies }} of {{ $book->quantity }} copies available</span>
                </p>
            @empty
                <p class="empty">No low-stock books yet.</p>
            @endforelse
        </div>
    </section>
@endsection
