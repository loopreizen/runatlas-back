@extends('bhr.layouts.master')

@section('main')

	@hasSection('breadcrumbs')
	  	@yield('breadcrumbs')
	@endif

	@hasSection('title')
		<h3>@yield('title')</h3>
	@endif

	@yield('table')

@endsection