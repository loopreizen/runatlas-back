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
				<h6><a href="{{ route('bhr-hotels-home', [$destination->uuid]) }}">{{ ucfirst(__('hotels')) }}</a></h6>
					@bhrtable
						@slot('thead')
							<th>Name</th>
							<th>Stars</th>
							<th></th>
							<th>Allotments</th>
							<th><a href="{{ route('bhr-hotels-create', [$wp->uuid, $destination->uuid]) }}" class="text success">@icon('b-plus') NEW</a></th>
						@endslot
						@if(count($destination->hotels) <= 0)
							<tr>
								<td colspan="5">
									<a href="{{ route('bhr-hotels-create', [$wp->uuid, $destination->uuid]) }}">NO HOTELS FOUND.. CLICK HERE TO CREATE</a>
								</td>
							</tr>
						@else
							@foreach ($destination->hotels as $hotel)
							<tr>
								<td><a href="{{ route('bhr-hotels-show', [$destination->uuid, $hotel->uuid]) }}">{{ $hotel->name }}</a></td>
								<td>@include('components.stars', ['stars' => $hotel->stars])</td>
								<td></td>
								<td>{{ count($hotel->allotments) }}</td>
								<td><a href="{{ route('bhr-hotels-edit', [$destination->uuid, $hotel->uuid]) }}" class="button clear small warning">edit</a></td>
							</tr>
							@endforeach
						@endif
					@endbhrtable
				</fieldset>

				<fieldset class="fieldset">
					<h6><a href="{{ route('bhr-events-home', [$wp->uuid]) }}">{{ ucfirst(__('events')) }}</a></h6>
					@bhrtable
						@slot('thead')
							<th>Name</th>
							<th>Event date</th>
							<th>Trips</th>
							<th></th>
							<th><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
						@endslot

						@if($destination->events->count() <= 0)
							<tr>
								<td colspan="5" class="text-center"><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text primary">NO EVENTS FOUND.. CLICK TO CREATE THE FIRST EVENT</a></td>
							</tr>
						@else
							@foreach ($destination->events as $event)
								<tr>
									<td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">{{ $event->name }}</td>
									<td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">@icon('b-calendar') {{ $event->due_date->format('d-m-Y') }} <br> <small>@icon('b-clock') {{ $event->start_time }}</small></td>
									<td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">{{ count($event->trips) }}</td>
									<td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'"></td>
									<td style="width: 250px;">
										<form action="{{ route('bhr-events-remove', [$wp->uuid]) }}" method="POST">
											@csrf
											@method('DELETE')

											<a class="small button clear" href="{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}">view</a>
											<a class="small button clear warning" href="{{ route('bhr-events-edit', [$wp->uuid, $event->id]) }}">edit</a>

											<input type="hidden" value="{{ $event->id }}" name="event_id">
											<button type="submit" class="small button clear alert">destroy</button>
										</form>
									</td>
								</tr>
							@endforeach
						@endif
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
