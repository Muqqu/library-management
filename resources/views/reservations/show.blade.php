@extends('layouts.app')

@section('title', 'Reservation #' . $reservation->id . ' - Library Management')
@section('heading', 'Reservation #' . $reservation->id)
@section('subheading', $reservation->book->title . ' reserved for ' . $reservation->member->name)

@section('actions')
    <a class="btn" href="{{ route('reservations.index') }}">Back to Reservations</a>
    @if ($reservation->display_status === 'pending')
        <form method="post" action="{{ route('reservations.fulfill', $reservation) }}">
            @csrf
            @method('patch')
            <button class="btn primary" type="submit">Fulfill</button>
        </form>
        <form method="post" action="{{ route('reservations.cancel', $reservation) }}">
            @csrf
            @method('patch')
            <button class="btn" type="submit">Cancel</button>
        </form>
    @endif
    <form method="post" action="{{ route('reservations.destroy', $reservation) }}" onsubmit="return confirm('Delete this reservation record?')">
        @csrf
        @method('delete')
        <button class="btn danger" type="submit">Delete</button>
    </form>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-header">
            <h2>Reservation Details</h2>
            @if ($reservation->display_status === 'pending')
                <span class="badge warn">Pending</span>
            @elseif ($reservation->display_status === 'fulfilled')
                <span class="badge">Fulfilled</span>
            @elseif ($reservation->display_status === 'cancelled')
                <span class="badge danger">Cancelled</span>
            @else
                <span class="badge danger">Expired</span>
            @endif
        </div>
        <div class="panel-body">
            <dl class="detail-list">
                <div>
                    <dt>Book</dt>
                    <dd><a class="link" href="{{ route('books.show', $reservation->book) }}">{{ $reservation->book->title }}</a></dd>
                </div>
                <div>
                    <dt>Member</dt>
                    <dd><a class="link" href="{{ route('members.show', $reservation->member) }}">{{ $reservation->member->name }}</a></dd>
                </div>
                <div>
                    <dt>Reserved</dt>
                    <dd>{{ $reservation->reserved_at->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt>Expires</dt>
                    <dd>{{ $reservation->expires_at->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt>Fulfilled</dt>
                    <dd>{{ $reservation->fulfilled_at?->format('M d, Y') ?: 'Not fulfilled' }}</dd>
                </div>
                <div>
                    <dt>Cancelled</dt>
                    <dd>{{ $reservation->cancelled_at?->format('M d, Y') ?: 'Not cancelled' }}</dd>
                </div>
            </dl>

            @if ($reservation->notes)
                <p>{{ $reservation->notes }}</p>
            @endif
        </div>
    </div>
@endsection
