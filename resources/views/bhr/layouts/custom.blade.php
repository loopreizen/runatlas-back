@extends('bhr.layouts.master')

@section('main')

	@hasSection('breadcrumbs')
	  	@yield('breadcrumbs')
	@endif

	@hasSection('title')
		<div class="clearfix">
			<div class="float-left">
				<h3>@yield('title')</h3>
			</div>
			@hasSection('title-navigation')
			<div class="float-right">
				@yield('title-navigation')
			</div>
			@endif
		</div>
	@endif

	@yield('content')
	
@endsection
