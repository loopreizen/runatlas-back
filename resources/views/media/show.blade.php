@extends('bhr.layouts.showview')

@push('style')
    {{--content--}}
@endpush

@section('content')
    <a class="button" href="{{ route('bhr-media-list', [$media->model, $media->preset]) }}">&lt; Terug</a>
    <h3>{{ $media->name }}</h3><br>
    <img src="{{ asset("/media".$media->path) }}" alt="{{ $media->alt_text }}">
@endsection

@push('script')
    {{--content--}}
@endpush