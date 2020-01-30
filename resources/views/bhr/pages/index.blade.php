@extends('bhr.layouts.tableview')

@section('title')
	{{ ucfirst(__('Pages of :name', ['name' => $wp->name])) }}
@endsection

@section('breadcrumbs')
	{{ Breadcrumbs::render('bhr-pages-home', $wp) }}
@endsection

@section('table')
	@bhrtable
		@slot('thead')
		    <th>{{ ucfirst(__('name')) }}</th>
		    <th>{{ ucfirst(__('URI')) }}</th>
		    <th>{{ ucfirst(__('type')) }}</th>
		    <th><a href="{{ route('bhr-pages-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
		@endslot

		@if ($pages->isNotEmpty())
		@foreach ($pages as $page)
		<tr>
			<td>{{ $page->name }}</td>
			<td>{{ $page->url_slug }}</td>
			<td>{{ $page->type }}</td>
			<td width="300px">
				<div class="button-group small no-gap">
					<a href="{{ route('bhr-pages-show', [$wp->uuid, $page->id]) }}" class="button clear">@icon('b-eye') view</a>
					<a href="{{ route('bhr-pages-edit', [$wp->uuid, $page->id]) }}" class="button clear warning">@icon('b-pencil') edit</a>
					<a href="#" class="button clear alert">@icon('b-bin') delete</a>
				</div>
			</td>
		</tr>
		@endforeach
		@else
		<tr>
			<td colspan="4" class="text-center">
				{{ \Str::title(__('no pages found for :name', ['name' => $wp->name])) }}
			</td>
		</tr>
		@endif

	@endbhrtable
@endsection
