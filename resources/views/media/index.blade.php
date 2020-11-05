@extends('bhr.layouts.master')

@push('style')
    {{--content--}}
@endpush

@push('script')
    {{--content--}}
@endpush

@section('main')
    <h1>Media</h1>
    <div class="grid-x grid-padding-x grid-margin-x medium-up-3">
    @foreach ($models as $model)
        <div class="cell">
            <div class="callout">
                <h5>{{ ucfirst($model) }}</h5>                
                <ul class="menu vertical">
                    <li><a href="#" class="">@icon('b-picture') Headers</a></li>
                    <li><a href="#" class="">@icon('b-id-badge') Cards</a></li>
                    <li><a href="#" class="">@icon('b-square-empty') Fronts</a></li>
                    <li><a href="#" class="">@icon('b-map') Course/Elevation Maps</a></li>
                    <li><a href="#" class="">@icon('b-projector') Slides</a></li>
                </ul>
                <hr>
                <ul class="menu vertical">
                    <a href="{{ route('bhr-media-create', ['model' => $model]) }}" class="text success">@icon('b-plus') Upload file</a>
                </ul>
            </div>
        </div>
    @endforeach
    </div>
@endsection