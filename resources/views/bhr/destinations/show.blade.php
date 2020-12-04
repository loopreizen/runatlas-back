@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('view :name', ['name' => $destination->name])) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-destinations-show', $destination) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-destinations-home', $wp->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-arrangements-home', [$wp->uuid, $destination->uuid]) }}" class="button">@icon('b-file') {{ __('arrangements') }}</a>
	<a href="{{ route('bhr-media-home', $destination->library_uuid) }}" class="button">@icon('b-folder') {{ __('files') }}</a>
	<a href="{{ route('bhr-destinations-edit', [$wp->uuid, $destination->uuid]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-6 cell">
		<h4 class="type-sidelines soft"><span>{{ ucfirst(__('basic')) }}</span></h4>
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

		<h4 class="type-sidelines soft"><span>{{ ucfirst(__('arrangements')) }}</span></h4>
		{{-- <div class="float-right">
			<a href="{{ route('bhr-arrangements-home', [$wp->uuid, $destination->uuid]) }}" class="button round">@icon('b-list')</a>
			<a href="{{ route('bhr-arrangements-create', [$wp->uuid]) }}" class="button success round"><i class="text white">@icon('b-plus')</i></a>
		</div> --}}
		<div class="grid-x">
			<div class="auto cell">
				@foreach ($destination->arrangements as $arrangement)
				<a href="{{ route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid]) }}">
					<h5>
						@icon('b-airplane'){{ \Carbon\Carbon::parse($arrangement->departure_date)->formatLocalized('%A, %d %B %Y') }} 
						<span class="subheader">
							- {{ \Carbon\Carbon::parse($arrangement->homecoming_date)->formatLocalized('%A, %d %B %Y') }} @icon('b-home')
							({{ $arrangement->duration }} nights, {{ $arrangement->duration+1 }} days)
						</span>
					</h5>
				</a>

				<dl class="dl">
					<dd>
						<div class="label {{ $arrangement->offline ? 'alert' : 'secondary' }}">{!! $arrangement->offline ? icon('b-check') : icon('b-times') !!} Offline</div>
						<div class="label {{ $arrangement->concept ? '' : 'secondary' }}">{!! $arrangement->concept ? icon('b-check') : icon('b-times') !!} Concept</div>
						<div class="label {{ $arrangement->sold_out ? 'success' : 'secondary' }}">{!! $arrangement->sold_out ? icon('b-check') : icon('b-times') !!} Sold out</div>
					</dd>
				</dl>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<ul class="menu vertical text-left">
							<li class="menu-text">Distances</li>
						@foreach ($arrangement->distances as $ar_distance)
							<li><a href="{{ route('bhr-arrangements-distances-edit', [$wp->uuid, $arrangement->uuid, $ar_distance->uuid]) }}">@icon('b-pencil') {{ $ar_distance->name }}</a></li>
						@endforeach
						</ul>
					</div>
					<div class="auto cell">
						<ul class="menu vertical">
							<li class="menu-text">Hotels</li>
						@foreach ($arrangement->hotels as $ar_hotel)
							<li><a href="{{ route('bhr-arrangements-hotels-edit', [$wp->uuid, $arrangement->uuid, $ar_hotel->uuid]) }}">@icon('b-pencil') {{ $ar_hotel->name }}</a></li>
						@endforeach
						</ul>
					</div>
					<div class="auto cell">
						<ul class="menu vertical">
							<li class="menu-text">Airports</li>
						@foreach ($arrangement->airports as $ar_airport)
							<li><a href="{{ route('bhr-arrangements-airports-edit', [$wp->uuid, $arrangement->uuid, $ar_airport->uuid]) }}">@icon('b-pencil') {{ $ar_airport->name }}</a></li>
						@endforeach
						</ul>
					</div>
				</div>				
				@endforeach
			</div>
		</div>
	</div>
	<div class="large-6 cell">
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<h4 class="type-sidelines soft"><span><i class="fa fa-h-square"></i> {{ ucfirst(__('hotels')) }}</span></h4>
				<div class="float-right">
					<a href="{{ route('bhr-hotels-home', $destination->uuid) }}" class="button round">@icon('b-list')</a>
					<a href="{{ route('bhr-hotels-create', $destination->uuid) }}" class="button success round"><i class="text white">@icon('b-plus')</i></a>
				</div>
				<div class="grid-x">
					<div class="large-6 cell">
						<dl class="dl">
							@foreach ($destination->hotels as $hotel)
							<dd>
								<h5><a href="{{ route('bhr-hotels-show', [$destination->uuid, $hotel->uuid]) }}">{{ $hotel->name }} @include('components.stars', ["stars" => $hotel->stars])</a></h5>
								<label class="label {{ $hotel->concept ? '' : 'secondary' }}">{!! $hotel->concept ? icon('b-check') : icon('b-times') !!} {{ __('concept') }}</label> 
								<label class="label {{ $hotel->offline ? 'alert' : 'secondary' }}">{!! $hotel->offline ? icon('b-check') : icon('b-times') !!} {{ __('offline') }}</label>
								<label class="label {{ $hotel->allotment ? 'tertiary' : 'secondary' }}">{!! $hotel->allotment ? icon('b-check') : icon('b-times') !!} {{ __('allotment') }}</label>
							</dd>
							@endforeach
						</dl>
					</div>
				</div>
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
