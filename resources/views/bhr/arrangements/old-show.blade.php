@extends('bhr.layouts.showview')

@section('title')
	{{ ucfirst(__('view')) }} {{$wp->name}} > {{ "{$arrangement->destination->name} {$arrangement->type} arrangement" }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-arrangements-home', $wp->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-arrangements-home', [$wp->uuid, $arrangement->destination->uuid]) }}" class="button clear">@icon('b-arrow-left') {{ __('isolated home') }}</a>
	<a href="{{ route('bhr-destinations-show', [$wp->uuid, $arrangement->destination->uuid]) }}" class="button">@icon('b-map') {{ __('view destination') }}</a>
	<a href="{{ route('bhr-arrangements-daybyday', [$wp->uuid, $arrangement->uuid]) }}" class="button">@icon('b-calendar') {{ __('day by day') }}</a>
	<a href="{{ route('bhr-media-home', $arrangement->library_uuid) }}" class="button">@icon('b-folder') {{ __('files') }}</a>
	<a href="{{ route('bhr-arrangements-edit', [$wp->uuid, $arrangement->uuid]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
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
<div class="grid-x grid-padding-x">
	<div class="large-9 xlarge-6 cell">
		<h4 class="type-sidelines soft"><span>{{ ucfirst(__('basic')) }}</span></h4>
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<dl class="dl">
					<dt>{{ ucfirst(__('destination')) }}</dt>
					<dd>{{ $arrangement->destination->name }}</dd>
					<dt>{{ ucfirst(__('type arrangement')) }}</dt>
					<dd>{{ $arrangement->type }}</dd>
				</dl>
			</div>
		</div>
	</div>
	<div class="auto cell">
		<h4 class="type-sidelines soft"><span>{{ ucfirst('dates') }}</span></h4>
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<dl class="dl">
					<dt>{{ ucfirst(__('departure')) }}</dt>
					<dd>{{ $arrangement->departure_date }}</dd>
					<dt>{{ ucfirst(__('homecoming')) }}</dt>
					<dd>{{ $arrangement->homecoming_date }}</dd>
					<dt>{{ ucfirst(__('duration')) }}</dt>
					<dd>{{ $arrangement->duration }} nights</dd>
				</dl>
			</div>
			<div class="auto cell">
				<dl class="dl">
					<dt>{{ ucfirst(__('Bookable from date')) }}</dt>
					<dd>{{ $arrangement->bookable_from_date }}</dd>
					<dt>{{ ucfirst(__('Bookable till date')) }}</dt>
					<dd>{{ $arrangement->bookable_till_date }}</dd>
				</dl>
			</div>
		</div>
	</div>
</div>

<div class="grid-x grid-padding-x">
	<div class="auto cell">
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
	<div class="auto cell">
		<h4 class="type-sidelines soft"><span>{{ ucfirst(__('distances')) }}</span></h4>
		@bhrtable
			@slot('thead')
			<th>{{ ucfirst(__('name')) }}</th>
			<th>{{ ucfirst(__('distance')) }}</th>
			<th>{{ ucfirst(__('price')) }}</th>
			<th><a href="{{ route('bhr-arrangements-distances-add', [$wp->uuid, $arrangement->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('add')) }}</a></th>
			@endslot

			@if ($arrangement->distances->count() > 0)
				@foreach ($arrangement->distances as $distance)
					<tr>
						<td>{{ $distance->package->name }}</td>
						<td>{{ $distance->name }}</td>
						<td>{{ $distance->package->pretty_price }}</td>
						<td>
							<div class="button-group">
								<a href="{{ route('bhr-arrangements-distances-edit', [$wp->uuid, $arrangement->uuid, $distance->uuid]) }}" class="button clear warning">@icon('b-pencil')</a>
								<a href="{{ route('bhr-arrangements-distances-remove', [$wp->uuid, $arrangement->uuid, $distance->uuid]) }}" class="button clear alert">@icon('b-bin')</a>
								@if (!is_null($distance->package->library_uuid))
								{{-- @dd($distance->package->library_uuid) --}}
								<a href="{{ route('bhr-media-home', [$distance->package->library_uuid]) }}" class="button clear">@icon('b-picture')</a>
								@endif
							</div>
						</td>
					</tr>
				@endforeach
			@else
				<tr>
					<td colspan="4" class="text-center">
						{{ ucfirst(__('no distances found. add a distance to this arrangement')) }}!
					</td>
				</tr>
			@endif
		@endbhrtable
	</div>
	<div class="auto cell">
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
@endsection
