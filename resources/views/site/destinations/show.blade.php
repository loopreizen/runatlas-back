@extends('site.layouts.app')

@push('style')
	<style type="text/css">
		@if (!is_null($destination->images) && !is_null($destination->images->header))
		.hero-wrapper{
			background-image: url('{{ asset('storage'.$destination->images->header) }}');
		}
		@endif
		.borderless-input{
			border: none;
		}
		.borderless-input:active{
			border: none;
			outline:none;
			box-shadow: none;
		}
		.borderless-input:focus{
			border: none;
			outline:none;
			box-shadow: none;
		}
	</style>
@endpush

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			<div class="grid-x grid-padding-x">
				<div class="large-9 large-offset-3 cell">
					<h1>{{ $destination->name }}</h1>
				</div>
			</div>
			<div class="grid-x grid-padding-x grid-padding-y">
				<div class="large-3 cell">
					@include('site.layouts.partials.left-filter')
				</div>
				<div class="auto cell">
					@if (!is_null($destination->images) && !is_null($destination->images->teaser) )
					<img src="{{ asset('storage'.$destination->images->teaser) }}">
					@endif
					<p>
						{!! $destination->description !!}
					</p>
					<hr>

					@foreach ($departure_dates as $date => $arrangements)
						@foreach ($arrangements as $arrangement)
							<h4>{{ ucfirst(__('departure')) }}: {{ $date }}</h4>
							<h5 class="subheader">{{ ucfirst(__('homecoming')) }}: {{ $arrangement->homecoming_date }} <small>{{ trans_choice('messages.days', (int)$arrangement->duration+1, ['days' => (int)$arrangement->duration+1]) }}</small></h5>
							<div class="grid-x grid-padding-x small-up-1">
							@foreach ($arrangement->distances as $distance)
								<div class="cell">
									<div class="media-object">
										<div class="media-object-section"><img src="http://placehold.it/150X150?text=Hotelslider"></div>
										<div class="media-object-section main-section">
											<h5>{{ $distance->package->name }} <small class="subheader">{{ $distance->length }}</small></h5>
											<p>
												{!! \Str::limit($distance->package->intro, 155) !!}
												<br> @foreach ($arrangement->hotels as $hotel)
													{{ $hotel->name }}@if (!$loop->last), @endif
												@endforeach
											</p>
										</div>
										<div class="media-object-section text-right">
											p.p. Vanaf
											<div class="stat">
												€ 240,-
											</div>
											<br>
											<a href="{{ route('site-distances-show', [$distance->package->url_slug]) }}" class="button">Go for {{ $distance->name }}</a>
										</div>
									</div>
								</div>							
							@endforeach

						@endforeach

{{-- 						@foreach ($arrangements as $arrangement)
						<div class="cell">
							<div class="media-object">
								<div class="media-object-section"><img src="http://placehold.it/150X150?text=Hotelslider"></div>
								<div class="media-object-section main-section">
									
									@foreach ($arrangement->distances as $distance)
										<a href="{{ route('site-distances-show', [$distance->package->url_slug]) }}"><span class="badge">{{ $distance->short_code }}</span></a>
									@endforeach
									<p>
										No Idea what kind of text I should place here. but for now, this placeholder text will do!<br>
										I suppose.. That should be enough.
										<br> hotel name one, two and three
									</p>
								</div>
								<div class="media-object-section text-right">
									p.p. Vanaf
									<div class="stat">
										€ 240,-
									</div>
									<br>
									<a href="{{ route('site-arrangements-show', [$destination->cleanname, $arrangement->departure_date, $arrangement->type]) }}" class="button">Go for {{ $arrangement->type }}</a>
								</div>
							</div>
						</div>
						@endforeach --}}
					</div>
					@endforeach
					@if ($departure_dates->isEmpty())
					<div class="text-center">
						<p class="lead text secondary">
							{{ ucfirst(__('no departure dates found')) }}
						</p>
					</div>
					@endempty
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
