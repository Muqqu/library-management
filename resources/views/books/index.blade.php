@extends('layouts.app')

@section('title', 'Books - Library Management')
@section('heading', 'Books')
@section('subheading', 'Manage catalogue records and copy availability.')

@section('actions')
    <a class="btn primary" href="{{ route('books.create') }}">Add Book</a>
@endsection

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('books.index') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search title, author, ISBN, category">
            <button class="btn" type="submit">Search</button>
        </form>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Copies</th>
                    <th>Active Loans</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            <a class="link" href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                            @if ($book->isbn)
                                <div class="meta">ISBN {{ $book->isbn }}</div>
                            @endif
                        </td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category ?: 'Uncategorized' }}</td>
                        <td>{{ $book->available_copies }} / {{ $book->quantity }}</td>
                        <td>{{ $book->active_loans_count }}</td>
                        <td>
                            <div class="table-actions">
                                <a class="link" href="{{ route('books.edit', $book) }}">Edit</a>
                                <form method="post" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
                                    @csrf
                                    @method('delete')
                                    <button class="link" type="submit" style="border:0;background:transparent;padding:0;cursor:pointer;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No books found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $books->links() }}</div>
    </div>
@endsection
