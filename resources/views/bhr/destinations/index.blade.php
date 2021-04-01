@extends('bhr.layouts.tableview')

@section('title')
	{{ $wp->name ?? '' }} Destinations
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-destinations-home', $wp) }}
@endsection

@section('table')
	
	@bhrtable
		@slot('thead')
		<th>Name</th>
		<th>Statuses</th>
		<th>Hotels</th>
		<th>Arrangements</th>
		<th><a href="{{ route('bhr-destinations-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('create')) }}</a></th>
		@endslot

		@if (isset($destinations) && $destinations->count() >= 0)
			@foreach ($destinations as $d)
			<tr style="cursor: pointer;">
				<td onclick="window.location.href='{{ route('bhr-destinations-show', [$wp->uuid, $d->uuid]) }}'">
					<h6 class="dashboard-table-text">{{ $d->name }}</h6>
					<span class="dashboard-table-timestamp">
						<span class="flag-css fc-alpha3-{{ strtolower($d->country_isocode) }}"></span> {{ $d->country_isocode }} - {{ $d->country }}
						{{-- {{ __('active since') }}: {{ $d->created_at->formatLocalized('%d-%m-%Y') }} --}}</span>
				</td>
				<td onclick="window.location.href='{{ route('bhr-destinations-show', [$wp->uuid, $d->uuid]) }}'">
					@if ($d->concept)
						<div class="label">concept</div>
					@endif
					@if ($d->offline)
						<div class="label alert">offline</div>
					@endif
					@if ($d->spotlight)
						<div class="label warning">
							spotlight:
							@switch($d->spotlight)
								@case(1) top-left @break
								@case(2) top-center @break
								@case(3) top-right @break
								@case(4) mid-left @break
								@case(5) mid-center @break
								@case(6) mid-right @break
								@case(7) bottom-left @break
								@case(8) bottom-center @break
								@case(9) bottom-right @break
							@endswitch
						</div>
					@endif
				</td>
				<td>{{ $d->hotels()->count() }}</td>
				<td>{{ $d->arrangements()->count() }}</td>
				<td style="width: 500px;">
					<div class="small button-group no-gaps">
						<a href="{{ route('bhr-destinations-show', [$wp->uuid, $d->uuid]) }}" class="button clear">@icon('b-eye') {{ __('view') }}</a>
						@if (!is_null($d->library_uuid))
						<a href="{{ route('bhr-media-home', [$d->library_uuid]) }}" class="button clear">@icon('b-folder') {{ ucfirst(__('files')) }}</a>
						@endif
						<a href="{{ route('bhr-hotels-home', [$d->uuid]) }}" class="button clear">@icon('b-building') {{ ucfirst(__('hotels')) }}</a>
						<a href="{{ route('bhr-arrangements-home', [$wp->uuid, 'd' => $d->uuid]) }}" class="button clear">@icon('b-file') {{ ucfirst(__('arrangements')) }}</a>
						<a href="{{ route('bhr-destinations-edit', [$wp->uuid, $d->uuid]) }}" class="button clear warning">@icon('b-pencil') {{ __('edit') }}</a>
						<a class="button clear alert" onclick="deleteDestination('{{ $d->uuid }}');">@icon('b-bin') {{ __('delete') }}</a>
						<form method="POST" action="{{ route('bhr-destinations-destroy', [$wp->uuid, $d->uuid]) }}" id="delete-destination-{{ $d->uuid }}">
							@csrf
							@method("DELETE")
						</form>
					</div>
				</td>
			</tr>
			@endforeach
		@else
			<tr>
				<td colspan="6">
					<center style="color: lightgray;">
					{{ ucfirst(__('it seems like there are no records yet')) }}. {{ ucfirst(__('be te first one to create one')) }}!<br>
					<a href="{{ route('bhr-destinations-create', [$wp->uuid]) }}" class="text success">@icon(b-add) {{ __('create') }}</a>
					</center>
				</td>
			</tr>
		@endif
	@endbhrtable

@endsection

@push('scripts')
<script type="text/javascript">
	function deleteDestination(uuid) {
		if(confirm('Are you sure you want to delete this destination?') == true){
			document.getElementById('delete-destination-'+uuid).submit();
		}

		return false;
	}
</script>
@endpush