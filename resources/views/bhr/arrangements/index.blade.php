@extends('bhr.layouts.tableview')

@section('title')
	@if (!is_null($d))
	{{ ucfirst(__('Arrangements of :profile > :name', ['profile' => $wp->name, 'name' => $d->name])) }}
	@else
	{{ ucfirst(__('Arrangements')) }}
	@endif
@endsection

@section('breadcrumbs')
	@if (!is_null($d))
		{{ Breadcrumbs::render('bhr-arrangements-destination-home', $wp, $d) }}
	@else
		{{ Breadcrumbs::render('bhr-arrangements-home', $wp) }}
	@endif
@endsection

@section('table')
	@bhrtable
		@slot('thead')
			<th>Destination</th>
			<th>Distance</th>
			<th>Departure Date</th>
			<th>Bookable Dates</th>
			<th>Distances</th>
			<th>Hotels</th>
			<th>Airports</th>
			@if (!is_null($d))
			<th><a href="{{ route('bhr-arrangements-create', [$wp->uuid, 'd' => $d->uuid ]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
			@else
			<th><a href="{{ route('bhr-arrangements-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
			@endif
		@endslot

		@if ($arrangements->count() > 0)
			@foreach ($arrangements as $a)
			<tr {{ is_null($a->library_uuid) ? 'style="border: 1px solid red;"' : '' }}  onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
				<td>
					<h6 class="dashboard-table-text">{{ $a->destination->name }}</h6>
					<span class="dashboard-table-timestamp">{{ __('added on') }}: {{ $a->created_at->format('d-m-Y') }}</span>
				</td>
				<td>
					@if(!empty($a->distance))
					{{ $a->distance->name }}
					@endif
				</td>
				<td>
					<h6 class="dashboard-table-next">{{ \Carbon\Carbon::parse($a->departure_date)->formatLocalized('%A, %d %B %Y') }}</h6>
					<span class="dashboard-table-timestamp">{{ ucfirst(__('homecoming date')) }}: {{ $a->homecoming_date }}, {{ __("$a->duration nights") }}</span>
				</td>
				<td>
					<h6 class="dashboard-table-next">{{ ucfirst(__('closes on'))." ".\Carbon\Carbon::parse($a->bookable_till_date)->formatLocalized('%A, %d %B %Y') }}</h6>
					<span class="dashboard-table-timestamp">{{ ucfirst(__('opens :from_date', ['from_date' => $a->bookable_from_date])) }}</span>
				</td>
				<td>
					@foreach ($a->distances as $distance)
						<span class="label">{{ $distance->length }}</span>
					@endforeach
				</td>
				<td>
					{{ $a->hotels->count() }}
				</td>
				<td>
					@foreach ($a->airports as $airport)
						{{ $airport->name }}<br>
					@endforeach
				</td>
				<td style="width: 200px;">
					<div class="button-group no-gap small">
						<a class="button clear" href="{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}">{{ __('view') }}</a>
						{{-- <a class="button clear warning" href="{{ route('bhr-arrangements-edit', [$wp->uuid, $a->uuid]) }}">edit</a> --}}
						<a class="button clear alert" onclick="getElementById('delete-arrangement-{{ $a->uuid }}').submit();">{{ __('delete') }}</a>	
						<form id="delete-arrangement-{{ $a->uuid }}" method="post" action="{{ route('bhr-arrangements-destroy', [$wp->uuid, $a->uuid]) }}">
							@csrf @method('DELETE')
							<input type="hidden" name="arrangement" value="{{ $a->uuid }}">
						</form>
						@if (is_null($d))
						<a class="button clear" href="{{ route('bhr-arrangements-home', [$wp->uuid, $a->destination->uuid]) }}">{{ __('isolate') }}</a>
						@endif
					</div>
				</td>
			</tr>
			@endforeach
		@else
			<tr>
				<td colspan="8" class="text-center">NO ARRANGEMENTS FOUND.. </td>
			</tr>
		@endif

	@endbhrtable
@endsection
