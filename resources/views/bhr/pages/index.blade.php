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
	@endbhrtable
@endsection
