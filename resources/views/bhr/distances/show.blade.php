@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('view :name', ['name' => $distance->name])) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-distances-show', $distance) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-distances-home', $wp->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-distances-edit', [$wp->uuid, $distance->uuid]) }}" class="button">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-9 xlarge-6 cell">
		<h4 class="type-sidelines soft"><span>{{ ucfirst(__('basic')) }}</span></h4>
		<div class="grid-x">
			<div class="large-6 cell">
				<dl class="dl">
					<dt>{{ ucfirst(__('belongs to')) }}</dt>
					<dd>{{ $distance->webprofile->name }}</dd>
				</dl>
			</div>
			<div class="large-6 cell">
				<dl class="dl">
					<dt>{{ __('settings') }}</dt>
					<dd>
						<ul class="no-bullet">
							<li>{{ __('sold out') }}: {{ __('no') }}</li>
							<li>{{ __('concept') }}: {{ __('no') }}</li>
						</ul>
					</dd>
				</dl>
			</div>
		</div>
	</div>
</div>
<div class="grid-x grid-padding-x">
{{-- 	<div class="large-9 xlarge-6 cell">
		<h4 class="type-sidelines soft"><span><i class="fa fa-h-square"></i> {{ ucfirst(__('hotels')) }}</span></h4>
		<div class="float-right">
			<a href="{{ route('bhr-hotels-home', $distance->uuid) }}" class="button round">@icon('b-list')</a>
			<a href="{{ route('bhr-hotels-create', $distance->uuid) }}" class="button success round"><i class="text white">@icon('b-plus')</i></a>
		</div>
		<div class="grid-x">
			<div class="large-6 cell">
				<dl class="dl">
					@foreach ($distance->hotels as $hotel)
					<dt>{{ ucfirst(__('hotel')) }}</dt>
					<dd>
						<h5><a href="{{ route('bhr-hotels-show', [$distance->uuid, $hotel->uuid]) }}">{{ $hotel->name }} @include('components.stars', ["stars" => $hotel->stars])</a></h5>
						<label class="label {{ $hotel->concept ? '' : 'secondary' }}">{!! $hotel->concept ? icon('b-check') : icon('b-times') !!} {{ __('concept') }}</label> 
						<label class="label {{ $hotel->offline ? 'alert' : 'secondary' }}">{!! $hotel->offline ? icon('b-check') : icon('b-times') !!} {{ __('offline') }}</label>
						<label class="label {{ $hotel->allotment ? 'tertiary' : 'secondary' }}">{!! $hotel->allotment ? icon('b-check') : icon('b-times') !!} {{ __('allotment') }}</label>
					</dd>
					@endforeach
				</dl>
			</div>
			<div class="large-6 cell">
			</div>
		</div>
	</div> --}}
</div>
<div class="grid-x grid-padding-x">
{{-- 	<div class="large-9 xlarge-6 cell">
		<h4 class="type-sidelines soft"><span><i class="fa fa-binoculars"></i> {{ ucfirst(__('excursions')) }}</span></h4>
		<div class="float-right">
			<a href="#" class="button primary round"><i class="text white">@icon('b-list')</i></a>
			<a href="#" class="button success round"><i class="text white">@icon('b-plus')</i></a>
		</div>
		<div class="grid-x">
			<div class="large-6 cell">
				<dl class="dl">
					Not filled in yet
					<dt>{{ __('name') }}</dt>
					<dd>
						{{ $distance->name }}<br>
						<span class="subheader">{{ $distance->cleanname }}</span>
					</dd>
				</dl>
			</div>
			<div class="large-6 cell">
			</div>
		</div>
	</div> --}}
</div>
@endsection
