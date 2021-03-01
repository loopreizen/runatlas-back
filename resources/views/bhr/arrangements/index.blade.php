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
			<th>Name</th>
			<th>Event</th>
			<th>Departure Date</th>
			<th>Bookable Dates</th>
			<th>Images</th>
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
			<tr {{ is_null($a->library_uuid) ? 'style="border: 1px solid red;"' : '' }}>
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					<h6 class="dashboard-table-text">{{ $a->name }}</h6>
					@if ($a->spotlight)
						<span class="label cta">Spotlight</span>
					@endif
					<span class="dashboard-table-timestamp">{{ __('added on') }}: {{ $a->created_at->format('d-m-Y') }}</span>
				</td>
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					@if (!is_null($a->distance))
						<h6 class="dashboard-table-text">{{ $a->distance->name }} {{ $a->destination->name ?? "[DELETED]" }}</h6>
					@else
						<h6 class="dashboard-table-text">NO DISTANCE</h6>
					@endif
					
					@isset($a->event_date)
					<span class="dashboard-table-timestamp">{{ __('on') }} {{ Carbon\Carbon::parse($a->event_date)->formatLocalized('%a, %d %B %Y') }}</span>
					@endisset
				</td>
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					<h6 class="dashboard-table-next">{{ \Carbon\Carbon::parse($a->departure_date)->formatLocalized('%A, %d %B %Y') }}</h6>
					<span class="dashboard-table-timestamp">{{ ucfirst(__('homecoming date')) }}: {{ $a->homecoming_date }}, {{ __("$a->duration nights") }}</span>
				</td>
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					<h6 class="dashboard-table-next">{{ ucfirst(__('closes on'))." ".\Carbon\Carbon::parse($a->deadline)->formatLocalized('%A, %d %B %Y') }}</h6>
					<span class="dashboard-table-timestamp">{{ ucfirst(__('opens :from_date', ['from_date' => $a->bookable_from_date])) }}</span>
				</td>
			
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					@if (object_image_exists($a->images, 'spotlight-card'))
					<span class="label">Sp</span>
					@else
					<span class="label secondary">Sp</span>
					@endif
					@if (object_image_exists($a->images, 'square'))
					<span class="label">Sq</span>
					@else
					<span class="label secondary">Sq</span>
					@endif
					@if (object_image_exists($a->images, 'header'))
					<span class="label">H</span>
					@else
					<span class="label secondary">H</span>
					@endif
					@if (object_image_exists($a->images, 'elevationmap'))
					<span class="label">EM</span>
					@else
					<span class="label secondary">EM</span>
					@endif
					@if (object_image_exists($a->images, 'coursemap'))
					<span class="label">CM</span>
					@else
					<span class="label secondary">CM</span>
					@endif
					@if (is_array($a->slides))
					<span class="label">S:{{ count($a->slides) }}</span>
					@else
					<span class="label secondary">S</span>
					@endif
					@if(!is_null($a->warming_up))
					<span class="label cta">@icon('b-video')</span>
					@endif
				</td>
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					{{ $a->hotels->count() }}
				</td>
				<td onclick="window.location.href='{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}'" style="cursor: pointer;">
					@foreach ($a->airports as $airport)
						{{ $airport->name }}<br>
					@endforeach
				</td>
				<td style="width: 200px;">
					<div class="button-group no-gap small">
						@if ($a->creation_method === 'automatic')
							<a class="button clear" href="{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}">{{ __('view') }}</a>
						@else
							<a class="button clear" href="{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}">{{ __('view') }}</a>
						@endif
						
						{{-- <a class="button clear warning" href="{{ route('bhr-arrangements-edit', [$wp->uuid, $a->uuid]) }}">edit</a> --}}
						<a class="button clear alert" onclick="deleteArrangement('{{ $a->uuid }}');">{{ __('delete') }}</a>	
						<form id="delete-arrangement-{{ $a->uuid }}" method="post" action="{{ route('bhr-arrangements-destroy', [$wp->uuid, $a->uuid]) }}">
							@csrf @method('DELETE')
							<input type="hidden" name="arrangement" value="{{ $a->uuid }}">
						</form>
						@if (is_null($d) && !is_null($a->destination))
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

@push('scripts')
<script type="text/javascript">
	function deleteArrangement(uuid) {
		if(confirm('Are you sure you want to delete this arrangement?') == true){
			document.getElementById('delete-arrangement-'+uuid).submit();
		}

		return false;
	}
</script>
@endpush