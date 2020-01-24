@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('view :name', ['name' => $hotel->name])) }} @include('components.stars', ["stars" => $hotel->stars])
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-hotels-show', $hotel) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-hotels-home', $d->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-files-home', [$hotel->library_uuid]) }}" class="button">@icon('b-folder') {{ __('files') }}</a>
	<a href="{{ route('bhr-hotels-edit', [$d->uuid, $hotel->uuid]) }}" class="button">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-9 cell">
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<h4 class="type-sidelines soft"><span>{{ ucfirst(__('basic')) }}</span></h4>
				<div class="grid-x">
					<div class="large-6 cell">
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
					<div class="large-6 cell">
						<dl class="dl">
							<dt>{{ ucfirst(__('stars')) }}</dt>
							<dd>
								<div class="stat">
									{{ $hotel->stars }}
								</div>
							</dd>
							<dt>statuses</dt>
							<dd>
								<span class="label {{ $hotel->concept ? "" : "secondary" }}">conecpt</span><br>
								<span class="label {{ $hotel->offline ? "alert" : "secondary" }}">offline</span><br>
								<span class="label {{ $hotel->allotment ? "tertiary" : "secondary" }}">allotment</span>
							</dd>
						</dl>
					</div>
				</div>
			</div>
			<div class="auto cell">
				<h4 class="type-sidelines soft"><span>{{ ucfirst(__('incl')) }} / {{ ucfirst(__('excl')) }}</span></h4>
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
	</div>
</div>
<div class="grid-x grid-padding-x">
	<div class="large-9 cell">
		<h4 class="type-sidelines soft"><span>{{ ucfirst(__('text contents')) }}</span></h4>
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<h5>{{ ucfirst(__('hotel description')) }}</h5>
				{!! $hotel->description !!}
			</div>
		</div>
	</div>
</div>
@endsection
