@extends('bhr.layouts.tableview')

@section('title')
	{{ $wp->name ?? '' }} {{ ucfirst(__('distances')) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-distances-home', $wp) }}
@endsection

@section('table')
	@bhrtable
		@slot('thead')
		<th>{{ ucfirst(__('name')) }}</th>
		<th>{{ ucfirst(__('length')) }}</th>
		<th>{{ __('short code') }}</th>
		<th><a href="{{ route('bhr-distances-create', $wp->uuid) }}" class="text success" style="margin-bottom: 0px;">@icon('b-plus') {{ strtoupper(__('create')) }}</a></th>
		@endslot

		@if ($distances->count() > 0)
			@foreach ($distances as $dis)
			<tr>
				<td>{{ $dis->name }}</td>
				<td>{{ $dis->length }}</td>
				<td>{{ $dis->short_code }}</td>
				<td width="300px">
					<div class="button-group small no-gap">
						<a href="{{ route('bhr-distances-show', [$wp->uuid, $dis->uuid]) }}" class="button clear">@icon('b-eye') view</a>
						<a href="{{ route('bhr-distances-edit', [$wp->uuid, $dis->uuid]) }}" class="button clear warning">@icon('b-pencil') edit</a>
						<a href="#" class="button clear alert">@icon('b-bin') delete</a>
					</div>
				</td>
			</tr>
			@endforeach
		@else
			<td colspan="3" class="text-center">
				NO DISTANCES FOUND.. 
				<a href="{{ route('bhr-distances-create', $wp->uuid) }}" class="text success" style="margin-bottom: 0px;">@icon('b-plus') {{ strtoupper(__('create one')) }}</a>
			</td>
		@endif

	@endbhrtable
@endsection
