@extends('layouts.app')

@section('title', 'Loan #' . $loan->id . ' - Library Management')
@section('heading', 'Loan #' . $loan->id)
@section('subheading', $loan->book->title . ' issued to ' . $loan->member->name)

@section('actions')
    <a class="btn" href="{{ route('loans.index') }}">Back to Loans</a>
    @if (!$loan->returned_at)
        <form method="post" action="{{ route('loans.return', $loan) }}">
            @csrf
            @method('patch')
            <button class="btn primary" type="submit">Mark Returned</button>
        </form>
    @endif
    <form method="post" action="{{ route('loans.destroy', $loan) }}" onsubmit="return confirm('Delete this loan record?')">
        @csrf
        @method('delete')
        <button class="btn danger" type="submit">Delete</button>
    </form>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-header">
            <h2>Loan Details</h2>
            @if ($loan->returned_at)
                <span class="badge">Returned</span>
            @elseif ($loan->is_overdue)
                <span class="badge danger">Overdue</span>
            @else
                <span class="badge warn">Issued</span>
            @endif
        </div>
        <div class="panel-body">
            <dl class="detail-list">
                <div>
                    <dt>Book</dt>
                    <dd><a class="link" href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></dd>
                </div>
                <div>
                    <dt>Member</dt>
                    <dd><a class="link" href="{{ route('members.show', $loan->member) }}">{{ $loan->member->name }}</a></dd>
                </div>
                <div>
                    <dt>Issued</dt>
                    <dd>{{ $loan->issued_at->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt>Due</dt>
                    <dd>{{ $loan->due_at->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt>Returned</dt>
                    <dd>{{ $loan->returned_at?->format('M d, Y') ?: 'Not returned' }}</dd>
                </div>
                <div>
                    <dt>Status</dt>
                    <dd>{{ ucfirst($loan->status) }}</dd>
                </div>
            </dl>

            @if ($loan->notes)
                <p>{{ $loan->notes }}</p>
            @endif
        </div>
    </div>
@endsection
