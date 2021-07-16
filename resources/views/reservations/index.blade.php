@extends('layouts.app')

@section('title', 'Reservations - Library Management')
@section('heading', 'Reservations')
@section('subheading', 'Hold books for members and convert available holds into loans.')

@section('actions')
    <a class="btn primary" href="{{ route('reservations.create') }}">Reserve Book</a>
@endsection

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('reservations.index') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search book, ISBN, member">
            <select name="status">
                <option value="">All reservations</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="expired" @selected($status === 'expired')>Expired</option>
                <option value="fulfilled" @selected($status === 'fulfilled')>Fulfilled</option>
                <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
            </select>
            <button class="btn" type="submit">Filter</button>
        </form>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Reserved</th>
                    <th>Expires</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservations as $reservation)
                    <tr>
                        <td><a class="link" href="{{ route('reservations.show', $reservation) }}">{{ $reservation->book->title }}</a></td>
                        <td>{{ $reservation->member->name }}</td>
                        <td>{{ $reservation->reserved_at->format('M d, Y') }}</td>
                        <td>{{ $reservation->expires_at->format('M d, Y') }}</td>
                        <td>
                            @if ($reservation->display_status === 'pending')
                                <span class="badge warn">Pending</span>
                            @elseif ($reservation->display_status === 'fulfilled')
                                <span class="badge">Fulfilled</span>
                            @elseif ($reservation->display_status === 'cancelled')
                                <span class="badge danger">Cancelled</span>
                            @else
                                <span class="badge danger">Expired</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a class="link" href="{{ route('reservations.show', $reservation) }}">View</a>
                                @if ($reservation->display_status === 'pending')
                                    <form method="post" action="{{ route('reservations.fulfill', $reservation) }}">
                                        @csrf
                                        @method('patch')
                                        <button class="link" type="submit" style="border:0;background:transparent;padding:0;cursor:pointer;">Fulfill</button>
                                    </form>
                                    <form method="post" action="{{ route('reservations.cancel', $reservation) }}">
                                        @csrf
                                        @method('patch')
                                        <button class="link" type="submit" style="border:0;background:transparent;padding:0;cursor:pointer;">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No reservations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $reservations->links() }}</div>
    </div>
@endsection
