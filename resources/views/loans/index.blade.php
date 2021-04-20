@extends('layouts.app')

@section('title', 'Loans - Library Management')
@section('heading', 'Loans')
@section('subheading', 'Issue books, track due dates, and process returns.')

@section('actions')
    <a class="btn primary" href="{{ route('loans.create') }}">Issue Book</a>
@endsection

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('loans.index') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search book, ISBN, member">
            <select name="status">
                <option value="">All loans</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="overdue" @selected($status === 'overdue')>Overdue</option>
                <option value="returned" @selected($status === 'returned')>Returned</option>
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
                    <th>Issued</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td><a class="link" href="{{ route('loans.show', $loan) }}">{{ $loan->book->title }}</a></td>
                        <td>{{ $loan->member->name }}</td>
                        <td>{{ $loan->issued_at->format('M d, Y') }}</td>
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
                        <td>
                            <div class="table-actions">
                                <a class="link" href="{{ route('loans.show', $loan) }}">View</a>
                                @if (!$loan->returned_at)
                                    <form method="post" action="{{ route('loans.return', $loan) }}">
                                        @csrf
                                        @method('patch')
                                        <button class="link" type="submit" style="border:0;background:transparent;padding:0;cursor:pointer;">Return</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No loans found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $loans->links() }}</div>
    </div>
@endsection
