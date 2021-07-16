@extends('layouts.app')

@section('title', $book->title . ' - Library Management')
@section('heading', $book->title)
@section('subheading', $book->author)

@section('actions')
    <a class="btn" href="{{ route('books.index') }}">Back to Books</a>
    <a class="btn primary" href="{{ route('books.edit', $book) }}">Edit Book</a>
@endsection

@section('content')
    <section class="grid two-col">
        <div class="panel">
            <div class="panel-header">
                <h2>Book Details</h2>
            </div>
            <div class="panel-body">
                <dl class="detail-list">
                    <div>
                        <dt>ISBN</dt>
                        <dd>{{ $book->isbn ?: 'Not set' }}</dd>
                    </div>
                    <div>
                        <dt>Category</dt>
                        <dd>{{ $book->category ?: 'Uncategorized' }}</dd>
                    </div>
                    <div>
                        <dt>Published Year</dt>
                        <dd>{{ $book->published_year ?: 'Not set' }}</dd>
                    </div>
                    <div>
                        <dt>Copies</dt>
                        <dd>{{ $book->available_copies }} available of {{ $book->quantity }}</dd>
                    </div>
                </dl>
                @if ($book->description)
                    <p>{{ $book->description }}</p>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2>Loan History</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Issued</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($book->loans as $loan)
                        <tr>
                            <td><a class="link" href="{{ route('members.show', $loan->member) }}">{{ $loan->member->name }}</a></td>
                            <td>{{ $loan->issued_at->format('M d, Y') }}</td>
                            <td>{{ $loan->returned_at ? 'Returned' : 'Active' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="3">No loans for this book.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel" style="margin-top: 16px;">
        <div class="panel-header">
            <h2>Reservation History</h2>
            <a class="link" href="{{ route('reservations.create') }}">Reserve Book</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Reserved</th>
                    <th>Expires</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($book->reservations as $reservation)
                    <tr>
                        <td><a class="link" href="{{ route('members.show', $reservation->member) }}">{{ $reservation->member->name }}</a></td>
                        <td>{{ $reservation->reserved_at->format('M d, Y') }}</td>
                        <td>{{ $reservation->expires_at->format('M d, Y') }}</td>
                        <td>{{ ucfirst($reservation->display_status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="4">No reservations for this book.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
