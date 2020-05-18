@extends('bhr.layouts.master')

@section('main')
    <h1>Welcome to the copy center for {{ $wp->name }}</h1>
    <p class="lead">what would you like to do?</p>

    <ul class="menu vertical">
        <li><a href="{{ route('bhr-copy-arrangements', [$wp]) }}">@icon('b-copy') Migrate the arrangements with libraries</a></li>
        <li><a href="{{ route('bhr-copy-files', [$wp]) }}">@icon('b-picture') Move files from the automatic created arrangements</a></li>
    </ul>
@endsection