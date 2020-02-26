@extends('bhr.layouts.tableview')

@section('title')
	{{ $wp->name ?? '' }} Ambassadors
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-ambassadors-home', $wp) }}
@endsection

@section('table')
	@bhrtable
		@slot('thead')
			<th>Name</th>
			<th>Short Bio</th>
			<th>Statuses</th>
			<th width="300"><a href="{{ route('bhr-ambassadors-create', [$wp->uuid]) }}" class="button success clear" style="margin-bottom: 0px;">@icon('b-plus') {{ __('new') }}</a></th>
		@endslot

		@if ($ambassadors->isNotEmpty())
		@foreach ($ambassadors as $a)
			<tr>
				<td>{{ $a->fullname }}</td>
				<td>{!! \Str::limit($a->bio, 150) !!}</td>
				<td>
					<span class="label {{ $a->concept ? "" : "secondary" }}">conecpt</span>
					<span class="label {{ $a->offline ? "alert" : "secondary" }}">offline</span>
				</td>
				<td>
					<div class="button-group small clear" style="margin-bottom: 0px;">
						<a href="{{ route('bhr-ambassadors-show', [$wp->uuid, $a->uuid]) }}" class="button clear">@icon('b-eye') view</a>
						@if (!is_null($a->library_uuid))
						<a href="{{ route('bhr-files-home', [$a->library_uuid]) }}" class="button clear">@icon('b-folder') files</a>
						@endif
						<a href="{{ route('bhr-ambassadors-edit', [$wp->uuid, $a->uuid]) }}" class="button clear warning">@icon('b-pencil') edit</a>
						<a href="#view" class="button clear alert">@icon('b-bin') delete</a>
					</div>
				</td>
			</tr>
		@endforeach
		@else
			<tr>
				<td colspan="3" class="text-center subheader">
					{{ ucfirst(__('no ambassadors found for :name', ['name' => $wp->name])) }}
				</td>
			</tr>
		@endif
	@endbhrtable
@endsection
