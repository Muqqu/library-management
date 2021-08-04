@extends('layouts.app')

@section('title', 'Inventory Report - Library Management')
@section('heading', 'Inventory Report')
@section('subheading', 'Review copy counts, active loans, and active reservations.')

@section('actions')
    <a class="btn" href="{{ route('reports.overdue') }}">Overdue Report</a>
    <a class="btn primary" href="{{ route('reports.inventory.export', request()->query()) }}">Export CSV</a>
@endsection

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('reports.inventory') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search title, author, ISBN, category">
            <select name="availability">
                <option value="">All books</option>
                <option value="available" @selected($availability === 'available')>Available</option>
                <option value="unavailable" @selected($availability === 'unavailable')>Unavailable</option>
                <option value="low" @selected($availability === 'low')>Low availability</option>
            </select>
            <button class="btn" type="submit">Filter</button>
        </form>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Category</th>
                    <th>Total</th>
                    <th>Available</th>
                    <th>Active Loans</th>
                    <th>Reservations</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            <a class="link" href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                            <div class="meta">{{ $book->author }}</div>
                        </td>
                        <td>{{ $book->category ?: 'Uncategorized' }}</td>
                        <td>{{ $book->quantity }}</td>
                        <td>{{ $book->available_copies }}</td>
                        <td>{{ $book->active_loans_count }}</td>
                        <td>{{ $book->active_reservations_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No books match this report.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $books->links() }}</div>
    </div>
@endsection
