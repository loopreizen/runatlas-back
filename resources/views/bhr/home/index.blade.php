@extends('bhr.layouts.master')

@push('style')
<style type="text/css"></style>
@endpush

@push('scripts')
	{{-- expr --}}
@endpush

@section('main')
	<div class="grid-x">
		<div class="large-9 xlarge-6 cell">
			<h3>Welkom bij RunAtlas</h3>
			<h4 class="subheader">De nieuwe backoffice van Loopreizen</h4>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y large-up-4">
	@foreach ($webprofiles as $wp)
		<div class="cell">
			<fieldset class="fieldset">
				<legend class="subheader"><strong>{{ strtoupper(substr($wp->locale, -2)) }}</strong> <span>{{ $wp->name }}</span></legend>
				<ul class="menu">
					<li>
						<ul class="menu vertical nested">
							<li><a href="{{ route('bhr-destinations-home', $wp->uuid) }}">@icon('b-picture') <span class="app-dashboard-sidebar-text">Destinations</span></a></li>
							<li><a href="{{ route('bhr-airports-home', $wp->uuid) }}">@icon('b-map-aerial') <span class="app-dashboard-sidebar-text">Airports</span></a></li>
							<li><a href="{{ route('bhr-distances-home', $wp->uuid) }}">@icon('b-ruler') <span class="app-dashboard-sidebar-text">Distances</span></a></li>
							<li><a href="{{ route('bhr-arrangements-home', $wp->uuid) }}">@icon('b-passport') <span class="app-dashboard-sidebar-text">Arrangements</span></a></li>
						</ul>
					</li>
				</ul>
			</fieldset>
		</div>
	@endforeach
	</div>
	
@endsection