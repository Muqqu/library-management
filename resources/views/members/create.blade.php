@extends('layouts.app')

@section('title', 'Add Member - Library Management')
@section('heading', 'Add Member')
@section('subheading', 'Register a borrower for book loans.')

@section('actions')
    <a class="btn" href="{{ route('members.index') }}">Back to Members</a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form method="post" action="{{ route('members.store') }}">
                @include('members.partials.form', ['button' => 'Save Member'])
            </form>
        </div>
    </div>
@endsection
