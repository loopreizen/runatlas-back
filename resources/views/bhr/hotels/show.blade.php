@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('view :name', ['name' => $hotel->name])) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-hotels-show', $hotel) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-hotels-home', $d->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-media-home') }}" class="button">@icon('b-folder') {{ __('media') }}</a>
	<a href="{{ route('bhr-hotels-edit', [$d->uuid, $hotel->uuid]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-8 cell">
		<fieldset class="fieldset">
			<h4>Hotel Information</h4>
			<div class="grid-x grid-padding-x grid-margin-x grid-padding-y grid-margin-y">
				<div class="large-5 cell">
					<dl class="dl">
						<dt>{{ ucfirst(__('belongs to')) }}</dt>
						<dd>{{ $hotel->destination->webprofile->name }} > {{ $hotel->destination->name }}</dd>
						<dt>{{ __('name') }}</dt>
						<dd>
							{{ $hotel->name }}<br>
							<small class="subheader">{{ $hotel->cleanname }}</small>
						</dd>
					</dl>
				</div>
				<div class="large-5 cell">
					<dl class="dl">
						<dt>{{ ucfirst(__('stars')) }}</dt>
						<dd>
							<div class="stat">
								{{ $hotel->stars }}
							</div>
						</dd>
					</dl>
				</div>
				<div class="cell large-2">
					<dl class="dl">
						<dt>statuses</dt>
						<dd>
							<span class="label {{ $hotel->concept ? "" : "secondary" }}">conecpt</span><br>
							<span class="label {{ $hotel->offline ? "alert" : "secondary" }}">offline</span><br>
							<span class="label {{ $hotel->allotment ? "tertiary" : "secondary" }}">allotment</span>
						</dd>
					</dl>
				</div>
			</div>
		</fieldset>

		<fieldset class="fieldset">
			<h4>Allotments</h4>
		@bhrtable
			@slot('thead')
				<th>Range</th>
				<th>Total rooms</th>
				<th></th>
				<th></th>
				<th><a href="{{ route('bhr-hotels-hotel_room_allotments-add', [$d->uuid, $hotel->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
			@endslot

			@if($hotel->allotments->count() <= 0)
				<tr>
					<td colspan="5" class="text-center"><a href="{{ route('bhr-hotels-hotel_room_allotments-add',[$d->uuid, $hotel->uuid]) }}" class="text primary">NO ALLOTMENT FOR HOTEL FOUND</a></td>
				</tr>
			@else

				@foreach ($hotel->allotments as $hra_allotment)
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td>
							<a class="button clear warning" href="{{ route('bhr-hotels-hotel_room_allotments-edit', [$d->uuid, $hotel->uuid, $hra_allotment->id]) }}">@icon('b-pencil')</a>
							<a class="button clear alert" href="{{ route('bhr-hotels-hotel_room_allotments-remove', [$d->uuid, $hotel->uuid, $hra_allotment->id]) }}">@icon('b-bin')</a>
						</td>
					</tr>
				@endforeach

			@endif
		@endbhrtable

		</fieldset>
	</div>
	<div class="cell large-4">
        <h4 class="type-sidelines soft"><span>{{ ucfirst(__('hotel information')) }}</span></h4>
		<fieldset class="fieldset">
			<div class="grid-x grid-padding-x">
				<div class="auto cell">
					<h5>{{ ucfirst(__('hotel description')) }}</h5>
					{!! $hotel->description !!}
				</div>
				<div class="auto cell">
					<div class="grid-x grid-padding-x">
						<div class="auto cell">
							<h6>{{ ucfirst(__('including')) }}</h6>
							<blockquote>
								{!! $hotel->including !!}
							</blockquote>
						</div>
						<div class="auto cell">
							<h6>{{ ucfirst(__('excluding')) }}</h6>
							<blockquote>
								{!! $hotel->excluding !!}
							</blockquote>
						</div>
					</div>
				</div>
			</div>
		</fieldset>
	</div>
</div>
@endsection
