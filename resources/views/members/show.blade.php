@extends('layouts.app')

@section('title', $member->name . ' - Library Management')
@section('heading', $member->name)
@section('subheading', 'Member profile and borrowing history.')

@section('actions')
    <a class="btn" href="{{ route('members.index') }}">Back to Members</a>
    <a class="btn primary" href="{{ route('members.edit', $member) }}">Edit Member</a>
@endsection

@section('content')
    <section class="grid two-col">
        <div class="panel">
            <div class="panel-header">
                <h2>Member Details</h2>
            </div>
            <div class="panel-body">
                <dl class="detail-list">
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $member->email ?: 'Not set' }}</dd>
                    </div>
                    <div>
                        <dt>Phone</dt>
                        <dd>{{ $member->phone ?: 'Not set' }}</dd>
                    </div>
                    <div>
                        <dt>Joined</dt>
                        <dd>{{ $member->joined_at?->format('M d, Y') ?: 'Not set' }}</dd>
                    </div>
                    <div>
                        <dt>Active Loans</dt>
                        <dd>{{ $member->activeLoans()->count() }}</dd>
                    </div>
                </dl>
                @if ($member->address)
                    <p>{{ $member->address }}</p>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2>Borrowing History</h2>
                <a class="link" href="{{ route('loans.create') }}">Issue Book</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Due</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member->loans as $loan)
                        <tr>
                            <td><a class="link" href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
                            <td>{{ $loan->due_at->format('M d, Y') }}</td>
                            <td>{{ $loan->returned_at ? 'Returned' : ($loan->is_overdue ? 'Overdue' : 'Active') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="3">No loans for this member.</td>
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
                    <th>Book</th>
                    <th>Reserved</th>
                    <th>Expires</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($member->reservations as $reservation)
                    <tr>
                        <td><a class="link" href="{{ route('books.show', $reservation->book) }}">{{ $reservation->book->title }}</a></td>
                        <td>{{ $reservation->reserved_at->format('M d, Y') }}</td>
                        <td>{{ $reservation->expires_at->format('M d, Y') }}</td>
                        <td>{{ ucfirst($reservation->display_status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="4">No reservations for this member.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
