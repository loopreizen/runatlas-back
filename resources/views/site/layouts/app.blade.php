@extends('site.layouts.master')

@prepend('style')
	<style type="text/css">
		.hero-wrapper{
			background-image: url({{ asset('/storage/images/layouts/app-hero-testimg-edit.jpg') }});
			height: 500px;
		}
		main{ padding-top: 50px; }
	</style>
@endprepend

@section('header')
	<header class="hero-wrapper">
		
		@include('site.layouts.partials.head-nav')

		<div class="hero-section">
			<div class="grid-container">
				<div class="grid-y grid-padding-x">

					{{-- HERO CONTENT? --}}

				</div>
			</div>
		</div>
	</header>
@endsection

@section('main')
	@yield('body')
@endsection

@section('footer')
	{{-- Footer --}}
@endsection