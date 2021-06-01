@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('view')) }} {{$wp->name}} > <a href="{{ $wp->url }}/{{ $event->url_slug }}" target="_blank">{{ "{$event->name}" }}</a>
@endsection

@section('title-navigation')
<div class="button-group small">
    <button class="dropdown button clear" data-toggle="go-back-option-dropdown">
        @icon('b-arrow-left') {{ __('back') }}
    </button>

</div>

<div class="dropdown-pane" id="go-back-option-dropdown" data-dropdown data-position="bottom" data-alignment="right" data-close-on-click="true">
    <ul class="vertical menu">
        <li><a href="{{ route('bhr-events-home', $wp->uuid) }}">@icon('b-arrow-left') {{ __('home') }}</a></li>
        <li><a href="{{ route('bhr-events-home', [$wp->uuid, $event->destination->uuid]) }}">@icon('b-arrow-left') {{ __('isolated home') }}</a></li>
    </ul>
</div>
@endsection

@push('style')
	<style type="text/css">
		.sold-out{
			text-decoration: line-through;
			background-color: #FFDEDE;
		}
	</style>
@endpush

@section('content')
<div class="grid-x grid-padding-x">
    <div class="cell auto">
        <div class="text-right">
            <p class="lead">Quick menu</p>
        </div>
        <ul class="menu align-right">
            <li><a href="{{ route('bhr-destinations-show', [$wp->uuid, $event->destination->uuid]) }}">@icon('b-map') {{ __('view destination') }}</a></li>
            <li><a href="{{ route('bhr-media-home') }}">@icon('b-folder') {{ __('media') }}</a></li>

            <li><a class="button warning" href="{{ route('bhr-events-edit', [$wp->uuid, $event->id]) }}">@icon('b-pencil') {{ __('edit') }}</a></li>
        </ul>
    </div>
</div>
@endsection