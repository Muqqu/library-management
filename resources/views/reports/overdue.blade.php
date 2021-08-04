@extends('layouts.app')

@section('title', 'Overdue Report - Library Management')
@section('heading', 'Overdue Report')
@section('subheading', 'Follow up on active loans past their due date.')

@section('actions')
    <a class="btn" href="{{ route('reports.inventory') }}">Inventory Report</a>
@endsection

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('reports.overdue') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search book, ISBN, member">
            <button class="btn" type="submit">Search</button>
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
                    <th>Days Late</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td><a class="link" href="{{ route('loans.show', $loan) }}">{{ $loan->book->title }}</a></td>
                        <td>{{ $loan->member->name }}</td>
                        <td>{{ $loan->issued_at->format('M d, Y') }}</td>
                        <td>{{ $loan->due_at->format('M d, Y') }}</td>
                        <td>{{ $loan->due_at->diffInDays(today()) }}</td>
                        <td>{{ $loan->member->email ?: $loan->member->phone ?: 'Not set' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No overdue loans found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $loans->links() }}</div>
    </div>
@endsection
