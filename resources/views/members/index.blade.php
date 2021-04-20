@extends('layouts.app')

@section('title', 'Members - Library Management')
@section('heading', 'Members')
@section('subheading', 'Maintain borrower records and active loan counts.')

@section('actions')
    <a class="btn primary" href="{{ route('members.create') }}">Add Member</a>
@endsection

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('members.index') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search name, email, phone">
            <button class="btn" type="submit">Search</button>
        </form>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                    <th>Active Loans</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td><a class="link" href="{{ route('members.show', $member) }}">{{ $member->name }}</a></td>
                        <td>{{ $member->email ?: 'Not set' }}</td>
                        <td>{{ $member->phone ?: 'Not set' }}</td>
                        <td>{{ $member->joined_at?->format('M d, Y') ?: 'Not set' }}</td>
                        <td>{{ $member->active_loans_count }}</td>
                        <td>
                            <div class="table-actions">
                                <a class="link" href="{{ route('members.edit', $member) }}">Edit</a>
                                <form method="post" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Delete this member?')">
                                    @csrf
                                    @method('delete')
                                    <button class="link" type="submit" style="border:0;background:transparent;padding:0;cursor:pointer;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No members found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $members->links() }}</div>
    </div>
@endsection
