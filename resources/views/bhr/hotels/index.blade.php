@extends('bhr.layouts.tableview')

@section('title')
	{{ $d->name ?? '' }} Hotels
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-hotels-home', $d) }}
@endsection

@section('table')
	
	@bhrtable
		@slot('thead')
		<th>Name</th>
		<th>Statuses</th>
		<th><a href="{{ route('bhr-hotels-create', [$d->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('add')) }}</a></th>
		@endslot

		@if (isset($hotels) && $hotels->count() >= 0)
			@foreach ($hotels as $h)
				<tr onclick="window.location.href='{{ route('bhr-hotels-show', [$d->uuid, $h->uuid]) }}'" style="cursor: pointer;">
					<td>
						<h6 class="dashboard-table-text">{{ $h->name }}</h6>
						<span class="dashboard-table-timestamp">{{ __('active since') }}: {{ $h->created_at->formatLocalized('%d-%m-%Y') }}</span>
					</td>
					<td>
						<span class="label {{ $h->concept ? "" : "secondary" }}">conecpt</span>
						<span class="label {{ $h->offline ? "alert" : "secondary" }}">offline</span>
						<span class="label {{ $h->allotment ? "tertiary" : "secondary" }}">allotment</span>
					</td>
					<td style="width: 250px;">
						<div class="tiny button-group no-gaps">
							<a href="{{ route('bhr-hotels-show', [$d->uuid, $h->uuid]) }}" class="button clear">@icon('b-eye') {{ __('view') }}</a>
							@if ($h->library()->exists())
							<a href="{{ route('bhr-files-home', $h->library_uuid) }}" class="button clear">@icon('b-folder') {{ __('files') }}</a>
							@endif
							<a href="{{ route('bhr-hotels-edit', [$d->uuid, $h->uuid]) }}" class="button clear warning">@icon('b-pencil') {{ __('edit') }}</a>
							<a class="button clear alert">@icon('b-bin') {{ __('delete') }}</a>
							<form method="POST" action="{{ route('bhr-hotels-destroy', [$d->uuid, $h->uuid]) }}">
								<input type="hidden" name="hoteldestroy_id" value="soft-deleted">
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
					<a href="{{ route('bhr-hotels-create', [$d->uuid]) }}" class="text success">@icon('b-plus') {{ __('create') }}</a>
					</center>
				</td>
			</tr>
		@endif

	@endbhrtable

@endsection
