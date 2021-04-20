@extends('layouts.app')

@section('title', 'Add Book - Library Management')
@section('heading', 'Add Book')
@section('subheading', 'Create a catalogue record with stock counts.')

@section('actions')
    <a class="btn" href="{{ route('books.index') }}">Back to Books</a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form method="post" action="{{ route('books.store') }}">
                @include('books.partials.form', ['button' => 'Save Book'])
            </form>
        </div>
    </div>
@endsection
