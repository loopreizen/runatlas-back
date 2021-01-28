@extends('bhr.layouts.master')

@section('main')
	@hasSection('breadcrumbs')
	  	@yield('breadcrumbs')
	@endif

	@hasSection('title')
		<div class="clearfix">
			<div class="float-left"><a href="{{ url()->previous() }}"><h3>@icon('b-chevron-left') @yield('title')</h3></a></div>
			@hasSection('title-navigation')
			<div class="float-right">
				@yield('title-navigation')
			</div>
			@endif
		</div>
	@endif

	@yield('form')
@endsection
