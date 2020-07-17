@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('view')) }} {{$wp->name}} > <a href="{{ $wp->url }}/{{ $arrangement->url_slug }}/{{ \Carbon\Carbon::parse($arrangement->event_date)->format('j-M-Y') }}/{{ $arrangement->duration }}-nights" target="_blank">{{ "{$arrangement->destination->name}" }} {{ $arrangement->distance->name ?? "not set yet"}}</a>
@endsection

@section('title-navigation')
<div class="button-group small">
    <button class="dropdown button clear" data-toggle="go-back-option-dropdown">
        @icon('b-arrow-left') {{ __('back') }}
    </button>
    <button class="dropdown button" data-toggle="go-to-action-dropdown">{{ __('actions') }}</button>
	<a href="{{ route('bhr-arrangements-edit', [$wp->uuid, $arrangement->uuid]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
</div>

<div class="dropdown-pane" id="go-back-option-dropdown" data-dropdown data-position="bottom" data-alignment="right" data-close-on-click="true">
    <ul class="vertical menu">
        <li><a href="{{ route('bhr-arrangements-home', $wp->uuid) }}">@icon('b-arrow-left') {{ __('home') }}</a></li>
        <li><a href="{{ route('bhr-arrangements-home', [$wp->uuid, $arrangement->destination->uuid]) }}">@icon('b-arrow-left') {{ __('isolated home') }}</a></li>
    </ul>
</div>

<div class="dropdown-pane" id="go-to-action-dropdown" data-dropdown data-position="bottom" data-alignment="right" data-close-on-click="true">
    <ul class="vertical menu">
        <li><a href="{{ route('bhr-destinations-show', [$wp->uuid, $arrangement->destination->uuid]) }}">@icon('b-map') {{ __('view destination') }}</a></li>
        <li><a href="{{ route('bhr-arrangements-daybyday', [$wp->uuid, $arrangement->uuid]) }}">@icon('b-calendar') {{ __('edit day by day') }}</a></li>
        <li><a href="{{ route('bhr-files-home', $arrangement->library_uuid) }}">@icon('b-folder') {{ __('go to files') }}</a></li>
        <li><a href="{{ route('bhr-arrangements-copy', [$wp->uuid, $arrangement->uuid]) }}">@icon('b-copy') {{ __('copy arrangement') }}</a></li>
    </ul>
</div>
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-arrangements-show', $arrangement) }}	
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
<div class="grid-x grid-padding-x grid-padding-y">
	<div class="large-6 xlarge-8 cell">
        <h4 class="type-sidelines soft"><span>{{ ucfirst(__('arrangement')) }}</span></h4>

		<div class="grid-x grid-padding-x">
			<div class="auto cell">
                <h5>statuses</h5>
                <span class="label {!! $arrangement->concept ? "" : "secondary" !!}"> concept</span>
                <span class="label {!! $arrangement->offline ? "" : "secondary" !!}"> offline</span>
                <span class="label {!! $arrangement->sold_out ? "" : "secondary" !!}"> sold out</span>
                <span class="label {!! $arrangement->cancelled ? "" : "secondary" !!}"> cancelled</span>
                <span class="label {!! $arrangement->limited ? "" : "secondary" !!}"> limited</span>
                <span class="label {!! $arrangement->sporlight ? "" : "secondary" !!}"> sporlight</span>
                <span class="label {!! $arrangement->allotment ? "" : "secondary" !!}"> allotment</span>
            </div>
			<div class="auto cell">
				<dl class="dl">
					<dt>{{ ucfirst(__('duration')) }}: {{ $arrangement->duration }} nights</dt>
					<dd>
                        {{ Carbon\Carbon::parse($arrangement->departure_date)->formatLocalized('%a, %d %B %Y') }} 
                        - {{ Carbon\Carbon::parse($arrangement->homecoming_date)->formatLocalized('%a, %d %B %Y') }}
                    </dd>
                    <dt>{{ ucfirst(__('Bookable range')) }}</dt>
					<dd>
                        {{ Carbon\Carbon::parse($arrangement->bookable_from_date)->formatLocalized('%a, %d %B %Y') }} 
                        - {{ Carbon\Carbon::parse($arrangement->bookable_till_date)->formatLocalized('%a, %d %B %Y') }}
                    </dd>
				</dl>
            </div>
        </div>
        
        <div class="grid-x grid-padding-x">
            <div class="cell auto">
                <div class="float-right text-right">
                    Price bib
                    <div class="stat">
                        € {{ price($arrangement->price, true) }}
                    </div>
                </div>
                <strong>Link to arrangement</strong>
                <p>
                @icon('b-link') <a href="{{ $wp->url }}/{{ $arrangement->url_slug }}/{{ \Carbon\Carbon::parse($arrangement->event_date)->format('j-M-Y') }}/{{ $arrangement->duration }}-nights" target="_blank">{{ $wp->url }}/{{ $arrangement->url_slug }}/{{ \Carbon\Carbon::parse($arrangement->event_date)->format('j-M-Y') }}/{{ $arrangement->duration }}-nights</a>
                </p>
            </div>
        </div>

        <div class="grid-x grid-padding-x">
            <div class="cell auto">
                <hr>
                <div class="grid-x grid-padding-x">
                    <div class="cell large-4">
                        <strong>Including</strong>
                        <p>{!! $arrangement->including !!}</p>
                    </div>
                    <div class="cell large-4">
                        <strong>Excluding</strong>
                        <p>{!! $arrangement->excluding !!}</p>
                    </div>
                    <div class="cell large-4">
                        <strong>@icon('b-cloud') weather</strong>
                        <p>{{ $arrangement->weather ?? "NO WEATHER INFORMATION FOUND" }}</p>
                        <strong>@icon('b-medal') reminder</strong>
                        <p>{{ $arrangement->reminder ?? "NO REMINDER FOUND" }}</p>
                    </div>
                </div>
                <hr>
                <div class="media-object">
                    <div class="media-object-section">
                        <strong>Intro text</strong>
                        <p>{!! \Str::limit($arrangement->intro, 170) ?? "NO INTRO TEXT FOUND" !!}</p>
                    </div>
                    <div class="media-object-section">
                        <strong>Description</strong>
                        <p>{!! \Str::limit($arrangement->description, 170) ?? "NO DESCRIPTION FOUND" !!}</p>
                    </div>
                    <div class="media-object-section">
                        <strong>Pasta party</strong>
                        <p>{!! \Str::limit($arrangement->pasta, 170) ?? "NO PASTA PARTY TEXT FOUND" !!}</p>
                    </div>
                </div>

                <hr>
                <div class="media-object">
                    <div class="media-object-section">
                        <strong>Expo</strong>
                        {!! \Str::limit($arrangement->expo, 170) ?? "NO EXPO TEXT FOUND" !!}
                    </div>
                    <div class="media-object-section">
                        <strong>Course</strong>
                        {!! \Str::limit($arrangement->course, 170) ?? "NO COURSE TEXT FOUND" !!}
                    </div>
                </div>
            </div>
        </div>
	</div>
	<div class="auto cell">
        <div class="grid-x grid-padding-x grid-padding-y">
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('hotels')) }}</span></h4>
                    @if ($arrangement->destination->hotels->count() === 0)
                        {{ ucfirst(__('this destination has no hotels')) }}
                        <a href="{{ route('bhr-hotels-create', $arrangement->destination->uuid) }}" class="button success">@icon('b-plus') {{ __('create one first') }}!</a>
                    @else
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('name')) }}</th>
                    <th>{{ ucfirst(__('price package')) }}</th>
                    {{-- <th>{{ ucfirst(__('single room fee')) }}</th> --}}
                    <th>{{ ucfirst(__('profit')) }}</th>
                    <th><a href="{{ route('bhr-arrangements-hotels-add', [$wp->uuid, $arrangement->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('add')) }}</a></th>
                    @endslot
                    
                    @if ($arrangement->hotels->count() > 0)
                        @foreach ($arrangement->hotels as $hotel)
                        <tr class="{{ $hotel->package->sold_out ? "sold-out" : "" }}">
                            <td>{{ $hotel->name }}</td>
                            <td>{{ $hotel->package->pretty_price }}</td>
                            {{-- <td>{{ $hotel->package->pretty_single_room_fee }}</td> --}}
                            <td>{{ $hotel->package->pretty_profit }}</td>
                            <td>
                                <div class="button-group">
                                    <a href="{{ route('bhr-arrangements-hotels-edit', [$wp->uuid, $arrangement->uuid, $hotel->uuid]) }}" class="button clear warning">@icon('b-pencil')</a>
                                    <a href="{{ route('bhr-arrangements-hotels-remove', [$wp->uuid, $arrangement->uuid, $hotel->uuid]) }}" class="button clear alert">@icon('b-bin')</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">
                                {{ ucfirst(__('no hotels found. add an hotel to this arrangement')) }}!
                            </td>
                        </tr>
                    @endif
                @endbhrtable
                @endif
            </div>
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('airports')) }}</span></h4>
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('name')) }}</th>
                    <th>{{ ucfirst(__('price')) }}</th>
                    <th><a href="{{ route('bhr-arrangements-airports-add', [$wp->uuid, $arrangement->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('add')) }}</a></th>
                    @endslot

                    @if ($arrangement->airports->count() > 0)
                        @foreach ($arrangement->airports as $airport)
                            <tr>
                                <td>
                                    <h6 class="dashboard-table-text">{{ $airport->package->organizer }}</h6>
                                    <span class="dashboard-table-timestamp">{{ $airport->name }}</span>
                                </td>
                                <td>&euro; {{ $airport->package->price }}</td>
                                <td>
                                    <div class="button-group">
                                        <a href="{{ route('bhr-arrangements-airports-edit', [$wp->uuid, $arrangement->uuid, $airport->uuid]) }}" class="button clear warning">@icon('b-pencil')</a>
                                        <a href="{{ route('bhr-arrangements-airports-remove', [$wp->uuid, $arrangement->uuid, $airport->uuid, $airport->package->organizer]) }}" class="button clear alert">@icon('b-bin')</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">
                                {{ ucfirst(__('no airports found. add an airport to this arrangement')) }}!
                            </td>
                        </tr>
                    @endif
                @endbhrtable
            </div>
        </div>
	</div>
</div>

@endsection
