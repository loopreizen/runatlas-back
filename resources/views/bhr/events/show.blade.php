@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('view')) }} {{$wp->name}} > <a href="{{ $wp->url }}/{{ $event->url_slug }}" target="_blank">{{ "{$event->name}" }}</a><br>
    <h6 class="subheader">{{ ucfirst(__('destination')) }} > <a href="{{ route('bhr-destinations-show', [$wp->uuid, $event->destination->uuid]) }}">{{ $event->destination->name }}</a></h6>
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
                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">

                        </div>
                    </div>

                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <strong>Link to event</strong>
                            <p>
                                @icon('b-link') <a href="{{ $wp->url }}/{{ $event->url_slug }}" target="_blank">{{ $wp->url }}/{{ $event->url_slug }}</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="cell large-4">
                    <strong>Checks</strong><br>
                    <span class="label {{ $event->isInConcept() ?: "secondary" }}">In Concept</span>
                    <span class="label {{ $event->isOnline() ?: "secondary" }}">Online</span> <br />
                    <span class="label {{ $event->isSoldOut() ?: "secondary" }}">Sold Out</span>
                    <span class="label {{ $event->isCancelled() ?: "secondary" }}">Cancelled</span>
                    <span class="label {{ $event->isPreSignUp() ?: "secondary" }}">Pre Sign Up</span> <br />
                    <span class="label {{ $event->isBookable() ? "cta" : "secondary" }}">Bookable</span>
                    <span class="label {{ $event->inSpotlight() ?: "secondary" }}">In Spotlight</span>
                </div>
            </div>
        </fieldset>

        <div class="grid-x grid-padding-x">
            <div class="cell auto">
                <fieldset class="fieldset">
                    <h4>Trips</h4>
                    @bhrtable
                        @slot('thead')
                            <th>Range</th>
                            <th>Hotels</th>
                            <th>Flight Plans</th>
                            <th>Events</th>
                            <th><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
                        @endslot

                        @if($event->trips->count() <= 0)
                            <tr>
                                <td colspan="5" class="text-center"><a href="{{ route('bhr-events-event_allotments-add',[$wp->uuid, $event->id]) }}" class="text primary">NO TRIP FOR EVENT FOUND</a></td>
                            </tr>
                        @else

                            @foreach ($event->trips as $trip)
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <a class="button clear warning" href="{{ route('bhr-events-trips-edit', [$wp->uuid, $event->id, $e_allotment->id]) }}">@icon('b-pencil')</a>
                                        <a class="button clear alert" href="{{ route('bhr-events-trips-remove', [$wp->uuid, $event->id, $e_allotment->id]) }}">@icon('b-bin')</a>
                                    </td>
                                </tr>
                            @endforeach

                        @endif
                    @endbhrtable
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
                        <div class="cell">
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
    <div class="cell large-4">
        <h4 class="type-sidelines soft"><span>{{ ucfirst(__('allotments')) }}</span></h4>

        <div class="grid-x grid-padding-x" style="margin-bottom: 35px;">
            <div class="cell auto">
                @bhrtable
                    @slot('thead')
                        <th>Distance</th>
                        <th>Total</th>
                        <th>Booked</th>
                        <th>Event date</th>
                        <th><a href="{{ route('bhr-events-event_allotments-add', [$wp->uuid, $event->id]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
                    @endslot

                    @if($event->allotment_events->count() <= 0)
                        <tr>
                            <td colspan="5" class="text-center"><a href="{{ route('bhr-events-event_allotments-add',[$wp->uuid, $event->id]) }}" class="text primary">NO ALLOTMENT FOR EVENT FOUND</a></td>
                        </tr>
                    @else
                        @foreach ($event->allotment_events as $e_allotment)
                            <tr>
                                <td>{{ $e_allotment->distance->name }}</td>
                                <td>{{ $e_allotment->total }}</td>
                                <td>{{ $e_allotment->booked }}</td>
                                <td>{{ cpdate($e_allotment->event_date)->format('d-m-Y') }}</td>
                                <td>
                                    <form action="{{ route('bhr-events-event_allotments-remove', [$wp->uuid, $event->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <a class="button clear warning" href="{{ route('bhr-events-event_allotments-edit', [$wp->uuid, $event->id, $e_allotment->id]) }}">@icon('b-pencil')</a>
                                        <input type="hidden" value="{{ $e_allotment->id }}" name="event_allotment_id" />
                                        <button class="button clear alert" type="submit">@icon('b-bin')</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @endbhrtable
            </div>
        </div>
    </div>
</div>
@endsection