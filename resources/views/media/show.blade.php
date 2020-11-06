@extends('bhr.layouts.showview')

@push('style')
    {{--content--}}
@endpush

@push('script')
    {{--content--}}
@endpush

@section('main')
    <h3>{{ $media->name }}</h3><br>

    <img src="{{ asset("/media".$media->path) }}" alt="{{ $media->alt_text }}">
@endsection