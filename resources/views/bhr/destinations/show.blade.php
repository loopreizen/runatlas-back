@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('view :name', ['name' => $destination->name])) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-destinations-show', $destination) }}
@endsection

@section('title-navigation')
<ul class="menu align-right">
	<li><a href="{{ route('bhr-destinations-home', $wp->uuid) }}">@icon('b-arrow-left') {{ __('home') }}</a></li>
	<li><a href="{{ route('bhr-arrangements-home', [$wp->uuid, $destination->uuid]) }}">@icon('b-file') {{ __('arrangements') }}</a></li>
	<li><a href="{{ route('bhr-media-home') }}">@icon('b-folder') {{ __('media') }}</a></li>
	<li><a href="{{ route('bhr-destinations-edit', [$wp->uuid, $destination->uuid]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a></li>
</ul>
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-6 cell">
		<fieldset class="fieldset">
			<p class="lead subheader">{{ ucfirst(__('basic')) }}</p>
			<div class="grid-x">
				<div class="large-6 cell">
					<dl class="dl">
						<dt>{{ ucfirst(__('belongs to')) }}</dt>
						<dd>{{ $destination->webprofile->name }}</dd>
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
		</fieldset>

		<fieldset class="fieldset">
			<p class="lead subheader">{{ ucfirst(__('arrangements')) }}</p>
			@bhrtable
			@slot('thead')
				<th>Name</th>
				<th>Hotels</th>
				<th>Duration</th>
			@endslot

			@foreach ($destination->arrangements as $arrangement)
				<tr>
					<td><a href="{{ route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid]) }}" class="text primary">{{ $arrangement->name ?? "[NO NAME FOUND]" }}</a></td>
					<td>
						<ul class="menu vertical">
							@foreach ($arrangement->hotels as $ar_hotel)
							<li>{{ $ar_hotel->name }}</li>
							@endforeach
						</ul>
					</td>
					<td>{{ $arrangement->duration }} nights, {{ $arrangement->duration+1 }} days</td>
				</tr>
			@endforeach

			@endbhrtable
		</fieldset>
	</div>
	<div class="large-6 cell">
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<fieldset class="fieldset">
					<div class="clearfix">
						<div class="float-left">
							<p class="lead subheader">{{ ucfirst(__('hotels')) }}</p>
						</div>
						<div class="float-right">
							<ul class="menu align-right">
								<li><a href="{{ route('bhr-hotels-create', $destination->uuid) }}" class="text success">+ {{ __('create hotel') }}</a></li>
							</ul>
						</div>
					</div>
					@bhrtable
					@slot('thead')
						<th>Name</th>
						<th>Concept</th>
						<th>Offline</th>
						<th>Allotment</th>
					@endslot
					@foreach ($destination->hotels as $hotel)
					<tr>
						<td><a href="{{ route('bhr-hotels-show', [$destination->uuid, $hotel->uuid]) }}">{{ $hotel->name }} @include('components.stars', ["stars" => $hotel->stars])</a></td>
						<td><label class="label {{ $hotel->concept ? '' : 'secondary' }}">{!! $hotel->concept ? icon('b-check') : icon('b-times') !!}</label></td>
						<td><label class="label {{ $hotel->offline ? 'alert' : 'secondary' }}">{!! $hotel->offline ? icon('b-check') : icon('b-times') !!}</label></td>
						<td><label class="label {{ $hotel->allotment ? 'tertiary' : 'secondary' }}">{!! $hotel->allotment ? icon('b-check') : icon('b-times') !!}</label></td>
						<td><a href="{{ route('bhr-hotels-edit', [$destination->uuid, $hotel->uuid]) }}" class="text warning">@icon('b-pencil') EDIT</a></td>
					</tr>
					@endforeach
					@endbhrtable
				</fieldset>
			</div>
		</div>
{{-- 		
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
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
								{{ $destination->name }}<br>
								<span class="subheader">{{ $destination->cleanname }}</span>
							</dd>
						</dl>
					</div>
					<div class="large-6 cell">
					</div>
				</div>
			</div>
		</div>
--}}
	</div>
</div>
@endsection
