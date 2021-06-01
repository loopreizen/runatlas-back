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

<div class="grid-x grid-padding-x grid-padding-y">
	<div class="large-8 cell">
        <fieldset class="fieldset">
            <div class="grid-x grid-padding-x">
                <div class="cell large-8">
                    {{-- <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <strong>Checks</strong><br>
                            <span class="label {{ $arrangement->isInConcept() ?: "secondary" }}">In Concept</span>
                            <span class="label {{ $arrangement->isOnline() ?: "secondary" }}">Online</span> <br />
                            <span class="label {{ $arrangement->isSoldOut() ?: "secondary" }}">Sold Out</span>
                            <span class="label {{ $arrangement->isCancelled() ?: "secondary" }}">Cancelled</span>
                            <span class="label {{ $arrangement->isExpired() ? "warning" : "secondary" }}">Expired</span>
                            <span class="label {{ $arrangement->isPreSignUp() ?: "secondary" }}">Pre Sign Up</span> <br />
                            <span class="label {{ $arrangement->isBookable() ? "cta" : "secondary" }}">Bookable</span>
                            <span class="label {{ $arrangement->inSpotlight() ?: "secondary" }}">In Spotlight</span>
                            <span class="label {{ $arrangement->isLimited() ?: "secondary" }}">Limited</span>
                        </div>
                    </div> --}}

                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <strong>Link to event</strong>
                            <p>
                                @icon('b-link') <a href="{{ $wp->url }}/{{ $event->url_slug }}" target="_blank">{{ $wp->url }}/{{ $event->url_slug }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="grid-x grid-padding-x">
            <div class="cell auto">
                <fieldset class="fieldset">
                <div class="grid-x grid-padding-x">
                    <div class="cell large-4">
                        <strong>@icon('b-cloud') Weather</strong>
                        <p>{{ $event->weather ?? "NO WEATHER INFORMATION FOUND" }}</p>
                        <strong>@icon('b-medal') Reminder</strong>
                        <p>{{ $event->event_memory ?? "NO REMINDER FOUND" }}</p>
                        <strong>@icon('b-t-shirt') T-Shirt</strong>
                        @if (!$event->shirt_excluded)
                            <p>T-Shirt is<span class="text success" style="font-weight: bold"> INCLUDED</span></p>
                        @else
                            <p>T-Shirt is<span class="text alert" style="font-weight: bold"> NOT INCLUDED</span></p>
                        @endif
                    </div>
                </div>
                </fieldset>
                <fieldset class="fieldset">
                    <div class="grid-x grid-padding-x large-up-3">
                        <div class="cell">
                            <strong>Description</strong>
                            <p>{!! words($event->description, 40) ?? "NO DESCRIPTION FOUND" !!}</p>
                        </div>
                        <div class="cell">
                            <strong>Pasta party</strong>
                            <p>{!! words($event->pasta, 40) ?? "NO PASTA PARTY TEXT FOUND" !!}</p>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="fieldset">
                    <div class="grid-x grid-padding-x large-up-2">
                        <div class="cell">
                            <strong>Expo</strong>
                            {!! words($event->expo, 40) ?? "NO EXPO TEXT FOUND" !!}
                        </div>
                        <div class="cell">
                            <strong>Course</strong>
                            {!! words($event->course, 40) ?? "NO COURSE TEXT FOUND" !!}
                        </div>
                        <div class="cell">
                            <strong>Warming Up video</strong>
                            {!! $event->warming_up !!}
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
	</div>

</div>
@endsection