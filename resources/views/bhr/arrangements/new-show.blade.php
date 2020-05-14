@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('view')) }} {{$wp->name}} > {{ "{$arrangement->destination->name}" }} {{ $arrangement->distance->name ?? "not set yet"}} (new view)
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-arrangements-home', $wp->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-arrangements-home', [$wp->uuid, $arrangement->destination->uuid]) }}" class="button clear">@icon('b-arrow-left') {{ __('isolated home') }}</a>
	<a href="{{ route('bhr-destinations-show', [$wp->uuid, $arrangement->destination->uuid]) }}" class="button">@icon('b-map') {{ __('view destination') }}</a>
	<a href="{{ route('bhr-arrangements-daybyday', [$wp->uuid, $arrangement->uuid]) }}" class="button">@icon('b-calendar') {{ __('day by day') }}</a>
	<a href="{{ route('bhr-files-home', $arrangement->library_uuid) }}" class="button">@icon('b-folder') {{ __('files') }}</a>
	<a href="{{ route('bhr-arrangements-edit', [$wp->uuid, $arrangement->uuid, 'new=1']) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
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
            <div class="cell auto">
                <a href="{{ $wp->url }}/{{ $arrangement->url_slug }}" target="_blank">{{ $wp->url }}/{{ $arrangement->url_slug }}</a>
            </div>
        </div>

		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<dl class="dl">
					<dt>{{ ucfirst(__('destination')) }}</dt>
                    <dd>{{ $arrangement->destination->name }}</dd>
					<dt>{{ ucfirst(__('distance')) }}</dt>
					<dd>{{ $arrangement->distance->name ?? "not set yet" }}</dd>
				</dl>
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
                {!! $arrangement->intro !!}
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
