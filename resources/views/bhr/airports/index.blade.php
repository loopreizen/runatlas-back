@extends('bhr.layouts.tableview')

@section('title')
	{{ $wp->name ?? '' }} {{ ucfirst(__('airports')) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-airports-home', $wp) }}
@endsection

@section('table')
	@bhrtable
		@slot('thead')
		<th>{{ ucfirst(__('name')) }}</th>
		<th>{{ ucfirst(__('...')) }}</th>
		<th><a href="{{ route('bhr-airports-create', $wp->uuid) }}" class="text success" style="margin-bottom: 0px;">@icon('b-plus') {{ strtoupper(__('create')) }}</a></th>
		@endslot

		@if ($airports->count() > 0)
			@foreach ($airports as $a)
			<tr>
				<td>{{ $a->name }}</td>
				<td>{{ "..." }}</td>
				<td width="300px">
					<div class="button-group small no-gap">
						<a href="{{ route('bhr-airports-show', [$wp->uuid, $a->uuid]) }}" class="button clear">@icon('b-eye') view</a>
						<a href="{{ route('bhr-airports-edit', [$wp->uuid, $a->uuid]) }}" class="button clear warning">@icon('b-pencil') edit</a>
						<a href="#" class="button clear alert">@icon('b-bin') delete</a>
					</div>
				</td>
			</tr>
			@endforeach
		@else
			<td colspan="3" class="text-center">
				NO AIRPORTS FOUND.. 
				<a href="{{ route('bhr-airports-create', $wp->uuid) }}" class="text success" style="margin-bottom: 0px;">@icon('b-plus') {{ strtoupper(__('create one')) }}</a>
			</td>
		@endif

	@endbhrtable
@endsection
