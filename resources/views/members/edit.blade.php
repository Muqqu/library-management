@extends('layouts.app')

@section('title', 'Edit Member - Library Management')
@section('heading', 'Edit Member')
@section('subheading', $member->name)

@section('actions')
    <a class="btn" href="{{ route('members.show', $member) }}">Back to Member</a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form method="post" action="{{ route('members.update', $member) }}">
                @method('put')
                @include('members.partials.form', ['button' => 'Update Member'])
            </form>
        </div>
    </div>
@endsection
