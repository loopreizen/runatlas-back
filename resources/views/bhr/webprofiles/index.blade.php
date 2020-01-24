@extends('bhr.layouts.tableview')

@section('title')
Website Profiles
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-webprofiles-home') }}
@endsection

@section('table')

	@bhrtable
		@slot('thead')
	      <th><a href="#">Name </a></th>
	      <th><a href="#">Locale </a></th>
	      <th>Type profile</th>
	      <th>Profile code</th>
	      <th><a href="{{ route('bhr-webprofiles-create') }}" class="text success">@icon('b-plus') {{ __('create') }}</a></th>
		@endslot

		@foreach ($webprofiles as $wp)
		    <tr onclick="window.location.href='{{ route('bhr-webprofiles-show', $wp->uuid) }}'" style="cursor: pointer;">
		      <td>
			      <h6 class="dashboard-table-text">{{ $wp->name }}</h6>
			      <span class="dashboard-table-timestamp">{{ __('active since') }}: {{ $wp->created_at->formatLocalized('%d-%m-%Y') }}</span>
		      </td>
		      <td>
			      <h6 class="dashboard-table-text">{{ $wp->locale }}</h6>
			      <span class="dashboard-table-timestamp"><i>{{ __('language') }}: {{ $wp->language }}</i></span>
			  </td>
		      <td>{{ Str::title(str_replace('_', ' ', $wp->type)) }}</td>
		      <td>{{ strtoupper($wp->code) }}</td>
		      <td>
		      	<div class="small button-group no-gaps">
		      		<a href="{{ route('bhr-webprofiles-show', $wp->uuid) }}" class="button clear">@icon('h-eye') {{ __('view') }}</a>
			      	<a href="{{ route('bhr-webprofiles-edit', $wp->uuid) }}" class="button clear warning">@icon('h-pencil') {{ __('edit') }}</a>
{{-- 
			      	<a class="button clear alert"><i class="fa fa-trash"></i> {{ __('delete') }}</a>
			      	<form method="POST" action="{{ route('bhr-webprofiles-destroy', $wp->uuid) }}">
			      		<input type="hidden" name="wpdestroy_id" value="soft-deleted">
			      	</form>
			      	 --}}
		      	</div>
		      </td>
		    </tr>
		@endforeach
	@endbhrtable

@endsection
