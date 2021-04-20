@extends('layouts.app')

@section('title', 'Edit Book - Library Management')
@section('heading', 'Edit Book')
@section('subheading', $book->title)

@section('actions')
    <a class="btn" href="{{ route('books.show', $book) }}">Back to Book</a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form method="post" action="{{ route('books.update', $book) }}">
                @method('put')
                @include('books.partials.form', ['button' => 'Update Book'])
            </form>
        </div>
    </div>
@endsection
