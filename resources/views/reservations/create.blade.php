@extends('layouts.app')

@section('title', 'Reserve Book - Library Management')
@section('heading', 'Reserve Book')
@section('subheading', 'Hold a book for a member until a defined expiry date.')

@section('actions')
    <a class="btn" href="{{ route('reservations.index') }}">Back to Reservations</a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-body">
            @if ($books->isEmpty() || $members->isEmpty())
                <div class="alert error">
                    Add at least one book and one member before creating a reservation.
                </div>
            @endif

            <form method="post" action="{{ route('reservations.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="book_id">Book</label>
                        <select id="book_id" name="book_id" required>
                            <option value="">Select book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected((int) old('book_id', $reservation->book_id) === $book->id)>
                                    {{ $book->title }} by {{ $book->author }} ({{ $book->available_copies }} available)
                                </option>
                            @endforeach
                        </select>
                        @error('book_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="member_id">Member</label>
                        <select id="member_id" name="member_id" required>
                            <option value="">Select member</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" @selected((int) old('member_id', $reservation->member_id) === $member->id)>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('member_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="reserved_at">Reserved Date</label>
                        <input id="reserved_at" type="date" name="reserved_at" value="{{ old('reserved_at', $reservation->reserved_at?->format('Y-m-d')) }}" required>
                        @error('reserved_at') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="expires_at">Expires Date</label>
                        <input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at', $reservation->expires_at?->format('Y-m-d')) }}" required>
                        @error('expires_at') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field span-2">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes">{{ old('notes', $reservation->notes) }}</textarea>
                        @error('notes') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="span-2 actions">
                        <button class="btn primary" type="submit" @disabled($books->isEmpty() || $members->isEmpty())>Create Reservation</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
