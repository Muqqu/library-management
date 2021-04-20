@extends('layouts.app')

@section('title', 'Issue Book - Library Management')
@section('heading', 'Issue Book')
@section('subheading', 'Create a loan and reduce available copies.')

@section('actions')
    <a class="btn" href="{{ route('loans.index') }}">Back to Loans</a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-body">
            @if ($books->isEmpty() || $members->isEmpty())
                <div class="alert error">
                    Add at least one member and one book with available copies before issuing a loan.
                </div>
            @endif

            <form method="post" action="{{ route('loans.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="book_id">Book</label>
                        <select id="book_id" name="book_id" required>
                            <option value="">Select book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected((int) old('book_id', $loan->book_id) === $book->id)>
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
                                <option value="{{ $member->id }}" @selected((int) old('member_id', $loan->member_id) === $member->id)>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('member_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="issued_at">Issue Date</label>
                        <input id="issued_at" type="date" name="issued_at" value="{{ old('issued_at', $loan->issued_at?->format('Y-m-d')) }}" required>
                        @error('issued_at') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="due_at">Due Date</label>
                        <input id="due_at" type="date" name="due_at" value="{{ old('due_at', $loan->due_at?->format('Y-m-d')) }}" required>
                        @error('due_at') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field span-2">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes">{{ old('notes', $loan->notes) }}</textarea>
                        @error('notes') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="span-2 actions">
                        <button class="btn primary" type="submit" @disabled($books->isEmpty() || $members->isEmpty())>Issue Book</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
