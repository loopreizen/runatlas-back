@extends('site.layouts.app')

@push('style')
	<style type="text/css">
		@if (!is_null($package->arrangement->destination->images) && !is_null($package->arrangement->destination->images->header))
		.hero-wrapper{
			background-image: url('{{ asset('storage'.$package->arrangement->destination->images->header) }}');
		}
		@endif
		.no-margin-bottom{
			margin-bottom: 0px;
		}
		.no-margin-top{
			margin-top: 0px;
		}
	</style>
@endpush

@section('body')
	<div class="grid-container">
		<div class="grid-x grid-padding-x">
			<div class="large-8 cell">
				<section id="fast-info">
					<div class="grid-x grid-padding-x">
						<div class="large-6 cell">
							<h5 class="no-margin-bottom"><a class="text charcoal" href="{{ route('site-destinations-show', $package->arrangement->destination->cleanname) }}">@icon('b-direction') {{ $package->arrangement->destination->name }}</a> -- {{ $package->name }}</h5>
							@foreach ($package->siblings as $sibling)
								<a href="{{ route('site-distances-show', $sibling->url_slug) }}" class="label charcoal {{ $package->id === $sibling->id ? '' : 'hollow' }}" style="cursor: pointer;">{{ $sibling->distance->length }}</a>
							@endforeach
						</div>
						<div class="auto cell">
							<dl class="no-margin-bottom">
								<dt>{{ ucfirst(__('event date')) }}</dt>
								<dd>{{ $package->event_date_dmy }}</dd>
							</dl>
						</div>
						<div class="auto cell">
							<dl class="no-margin-bottom">
								<dt>{{ ucfirst(__('signup closes')) }}</dt>
								<dd>{{ $package->deadline }}</dd>
							</dl>
						</div>
					</div>
					<hr>
				</section>

				<section id="event-header">
					<div class="event-header">
						<h2>{{ $package->distance->name }}</h2>
						<h1>{{ $package->arrangement->destination->name }}</h1>
					</div>
				</section>

				<section>
					<div class="grid-x grid-padding-x grid-padding-y">
						<div class="auto cell">
							<h5>{{ ucfirst(__('including')) }}: </h5>
							<div class="grid-x grid-padding-x" id="info">
								<div class="auto cell">	
									{!! $package->including !!}
								</div>
{{-- 								<div class="auto cell">
									<ul class="no-bullet">
										<li>@icon('b-check') Een lijstje van 4 items</li>
										<li>@icon('b-check') Waar de eventuele hoogte punten</li>
										<li>@icon('b-check') Beschreven kunnen worden</li>
										<li>@icon('b-check') Van de reis</li>
									</ul>
								</div>
								<div class="auto cell">
									<ul class="no-bullet">
										<li>@icon('b-check') Een lijstje van 4 items</li>
										<li>@icon('b-check') Waar de eventuele hoogte punten</li>
										<li>@icon('b-check') Beschreven kunnen worden</li>
										<li>@icon('b-check') Van de reis</li>
									</ul>
								</div> --}}
							</div>
						</div>
					</div>
				</section>

				<div class="grid-x">
					<div class="auto cell">
						<ul class="accordion" id="content-accordion" data-accordion data-allow-all-closed="true" data-multi-expand="true">
							<li class="accordion-item is-active" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-start') {{ ucfirst(__('the race')) }}</a>
								<div class="accordion-content" data-tab-content>
{{-- 
									@if ($package->arrangement->destination->files->isNotEmpty())
									<div class="glide">
									  <div class="glide__track" data-glide-el="track">
									    <div class="glide__slides">
									    	<div class="glide__slide"><img src="http://placehold.it/770x385"></div>
									    	@foreach ($package->arrangement->destination->files as $file)
									    		@if ($file->optimized_for === 'slider')
									    			<div class="glide__slide"><img src="{{ asset('storage'.$file->path) }}"></div>
									    		@endif
									    	@endforeach
									    </div>
									  </div>
									  <div class="glide__arrows" data-glide-el="controls">
									    <button class="glide__arrow glide__arrow--left" data-glide-dir="<">&#9664;&#xFE0E;</button>
									    <button class="glide__arrow glide__arrow--right" data-glide-dir=">">&#9654;&#xFE0E;</button>
									  </div>
									  <div class="glide__bullets" data-glide-el="controls[nav]">
									  	<button class="glide__bullet" data-glide-dir="=0"></button>
									    	@foreach ($package->arrangement->destination->files as $file)
									    		@if ($file->optimized_for === 'slider')
									    			<button class="glide__bullet" data-glide-dir="={{ $loop->iteration }}"></button>
									    		@endif
									    	@endforeach
									  </div>
									</div>
									@endif --}}

									<p>{!! $package->description !!}</p>

									<div class="grid-x large-up-1">
										<div class="cell">
											<div class="grid-x grid-padding-x grid-padding-y" style="border-bottom: 1px solid lightgray;">
												<div class="shrink cell">
													<strong>Starttijd</strong>
												</div>
												<div class="auto cell">
													{{ \Carbon\Carbon::parse($package->event_date)->format('h:m') }}
												</div>
											</div>
											<div class="grid-x grid-padding-x grid-padding-y" style="border-bottom: 1px solid lightgray;">
												<div class="shrink cell">
													<strong>Start locatie</strong>
												</div>
												<div class="auto cell">
													{{ $package->geo_start->address }}
												</div>
											</div>
											<div class="grid-x grid-padding-x grid-padding-y" style="border-bottom: 1px solid lightgray;">
												<div class="shrink cell">
													<strong>Finish locatie</strong>
												</div>
												<div class="auto cell">
													{{ $package->geo_finish->address }}
												</div>
											</div>
											<div class="grid-x grid-padding-x grid-padding-y" style="border-bottom: 1px solid lightgray;">
												<div class="shrink cell">
													<strong>Expo locatie</strong>
												</div>
												<div class="auto cell">
													{{ $package->geo_expo->address }}
												</div>
											</div>
											<div class="grid-x grid-padding-x grid-padding-y" style="border-bottom: 1px solid lightgray;">
												<div class="shrink cell">
													<strong>Tijd limiet</strong>
												</div>
												<div class="auto cell">
													{{ $package->time_limit }}
												</div>
											</div>
											<div class="grid-x grid-padding-x grid-padding-y" style="border-bottom: 1px solid lightgray;">
												<div class="shrink cell">
													<strong>Weer</strong>
												</div>
												<div class="auto cell">
													{{ $package->weather }}
												</div>
											</div>
											<div class="grid-x grid-padding-x grid-padding-y">
												<div class="shrink cell">
													<strong>Reminder</strong>
												</div>
												<div class="auto cell">
													{{ $package->event_memory }}
												</div>
											</div>
										</div>
									</div>

								</div>
							</li>
							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-square-info') {{ ucfirst(__('about')) }} {{ $package->arrangement->destination->name }}</a>
								<div class="accordion-content" data-tab-content>
	{{-- 								@if ($package->arrangement->destination->files->isNotEmpty())
									<div class="glide" id="destination-slider">
									  <div class="glide__track" data-glide-el="track">
									    <div class="glide__slides">
									    	@foreach ($package->arrangement->destination->files as $file)
									    		@if ($file->optimized_for === 'slider')
									    			<div class="glide__slide"><img src="{{ asset('storage'.$file->path) }}"></div>
									    		@endif
									    	@endforeach
									    </div>
									  </div>
									  <div class="glide__arrows" data-glide-el="controls">
									    <button class="glide__arrow glide__arrow--left" data-glide-dir="<">&#9664;&#xFE0E;</button>
									    <button class="glide__arrow glide__arrow--right" data-glide-dir=">">&#9654;&#xFE0E;</button>
									  </div>
									  <div class="glide__bullets" data-glide-el="controls[nav]">
								    	@foreach ($package->arrangement->destination->files as $file)
								    		@if ($file->optimized_for === 'slider')
							    			<button class="glide__bullet" data-glide-dir="={{ $loop->iteration }}"></button>
								    		@endif
								    	@endforeach
									  </div>
									</div>
									@endif --}}
									{!! $package->arrangement->destination->description !!}
								</div>
							</li>
							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-calendar') {{ ucfirst(__('trip schedule')) }}</a>
								<div class="accordion-content" data-tab-content>
									<section class="timeline">
										@if ($package->arrangement->day_by_day !== null)
										@foreach ($package->arrangement->day_by_day as $day)
										  <div class="timeline-item">
										    <div class="timeline-icon text-primary">
										      @icon('b-circle-selected')
										    </div>
										    <div class="timeline-content">
										      <p class="timeline-content-date">{{ \Carbon\Carbon::parse($day->date)->formatLocalized('%A, %d %B %Y') }}</p>
										      <p>{!! $day->description !!}</p>
										    </div>
										  </div>
										@endforeach
										@endif

										  <div class="timeline-item">
										    <div class="timeline-icon text-cta">
										      @icon('b-circle-selected')
										    </div>
										    <div class="timeline-content">
										      <p class="timeline-content-date">Flight options</p>
										      <p>
												@foreach ($package->arrangement->airports as $airport)
													<div class="card">
														<div class="card-divider">
															{{ $airport->package->organizer }} - {{ $airport->name }} - {{ $airport->package->pretty_price }}
														</div>
														<div class="card-section">
															<div class="grid-x grid-padding-x">
																<div class="small-6 medium-shrink cell" style="border-right: 1px solid lightgrey">
																	<dl>
																		<dt>{{ $airport->package->base_haven }} @icon('b-arrow-right') {{ $airport->package->foreign_haven }}</dt>
																		<dd><small>{{ \Carbon\Carbon::parse($airport->package->departure_from_date)->format('D, d M Y') }}</small></dd>
																		<dd>{{ \Carbon\Carbon::parse($airport->package->departure_from_date)->format('H:i') }} - {{ \Carbon\Carbon::parse($airport->package->departure_till_date)->format('H:i') }}</dd>
																	</dl>
																</div>
																<div class="small-6 medium-shrink cell" style="border-right: 1px solid lightgrey">
																	<dl>
																		<dt>{{ $airport->package->foreign_haven }} @icon('b-arrow-right') {{ $airport->package->base_haven }}</dt>
																		<dd><small>{{ \Carbon\Carbon::parse($airport->package->homecoming_from_date)->format('D, d M Y') }}</small></dd>
																		<dd>{{ \Carbon\Carbon::parse($airport->package->homecoming_from_date)->format('H:i') }} - {{ \Carbon\Carbon::parse($airport->package->homecoming_till_date)->format('H:i') }}</dd>
																	</dl>
																</div>
																<div class="small-12 medium-auto cell">
																	<dl>
																		<dt>Extra info</dt>
																		<dd>{!! $airport->package->description ?? "" !!}</dd>
																		@if ($airport->package->transfer_included)
																			<dd><span class="text success">@icon('b-check')</span> Transfers is included</dd>
																		@elseif(!$airport->package->transfer_included && $airport->package->transfer_optional)
																			<dd><span class="text primary top" data-tooltip title="The costs for the transfer will be &euro; {{ price($airport->package->transfer_price) }} for 4 pax">@icon('b-square-info')</span> Transfers is transfer_optional</dd>
																		@else
																			<dd><span class="text alert">@icon('b-times')</span> No transfer available</dd>
																		@endif
																		
																	</dl>
																	
																</div>
															</div>
														</div>
													</div>
{{-- 													<address>
														name: {{ $airport->name }} <br>
														organizer: {{ $airport->package->organizer }} <br>
														departure_from_date ({{ $airport->package->base_haven }}): {{ $airport->package->departure_from_date }} <br>
														departure_till_date ({{ $airport->package->foreign_haven }}): {{ $airport->package->departure_till_date }} <br>
														homecoming_from_date ({{ $airport->package->foreign_haven }}): {{ $airport->package->homecoming_from_date }} <br>
														homecoming_till_date ({{ $airport->package->base_haven }}): {{ $airport->package->homecoming_till_date }} <br>
														price: {{ $airport->package->pretty_price }}
													</address> --}}
													
												@endforeach
										      </p>
										    </div>
										  </div>

									</section>
								</div>
							</li>
							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-bed-sleeping') {{ ucfirst(__('accomodation')) }}</a>
								<div class="accordion-content" data-tab-content>
									<ul class="tabs" data-tabs id="accomodation-tabs">
									@foreach ($package->arrangement->hotels as $hotel)
										<li class="tabs-title {{ $loop->first ? 'is-active' : '' }}">
											<a href="#{{ $hotel->cleanname }}" aria-selected="true">@include('components.stars', ['stars' => $hotel->stars])<br>{{ $hotel->name }}</a>
										</li>
									@endforeach										
									</ul>

									<div class="tabs-content" data-tabs-content="accomodation-tabs">
									@foreach ($package->arrangement->hotels as $hotel)
									  <div class="tabs-panel {{ $loop->first ? 'is-active' : '' }}" id="{{ $hotel->cleanname }}">
									  	<h4>{{ $hotel->name }}</h4>
									  	<div class="grid-x grid-padding-x">
									  		<div class="auto cell">
									  			<img src="http://placehold.it/200">
									  		</div>
									  		<div class="auto cell">
									  			<img src="http://placehold.it/200">
									  		</div>
									  		<div class="auto cell">
									  			<img src="http://placehold.it/200">
									  		</div>
									  	</div>
									  	<div class="grid-x grid-padding-x">
									  		<div class="auto cell">
									  			{!! $hotel->description !!}
									  		</div>
									  	</div>
									    <p>
									    	
									    </p>
									  </div>
									@endforeach
									</div>
								</div>
							</li>
							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-car') {{ ucfirst(__('transfers')) }}</a>
								<div class="accordion-content" data-tab-content>	
									@foreach ($package->arrangement->hotels as $hotel)
										{{ $hotel->name }} <br>
									@endforeach
								</div>
							</li>
{{-- 							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-plus') {{ ucfirst(__('extras')) }}</a>
								<div class="accordion-content" data-tab-content>
									<p>Panel 1. Lorem ipsum dolor</p>
									<a href="#">Nowhere to Go</a>
								</div>
							</li> --}}
{{-- 							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-comments') {{ ucfirst(__('reviews')) }}</a>
								<div class="accordion-content" data-tab-content>
									<p>Panel 1. Lorem ipsum dolor</p>
									<a href="#">Nowhere to Go</a>
								</div>
							</li> --}}
						</ul>
					</div>
				</div>
			</div>

			{{-- Right menu --}}
			<div class="auto cell">
				<div class="grid-x grid-padding-x">
					<div class="auto cell" style="border-left: 1px solid lightgray;">
						@include('site.layouts.partials.book-quickly', [
							'arrangement_uuid' => $package->arrangement->uuid,
							'hotels' => $package->arrangement->hotels, 
							'distances' => $package->arrangement->distances,
							'siblings' => $package->arrangement->siblings->groupBy('departure_date'),
							'airports' => $package->arrangement->airports,
							'cheapest_price' => $cheapest_price ?? '???'
						])
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('script')
	<script type="text/javascript">
		new Readmore.default('#info', {
			speed: 200,
			embedCSS: false,
			moreLink: '<a href="#" class="readmore ghost button expanded">Lees meer</a>',
			lessLink: '<a href="#" class="readmore ghost button expanded">Lees minder</a>',
			collapsedHeight: 150,
		});
	</script>
{{-- 
	<script>
		@if ($package->arrangement->destination->files->isNotEmpty())
		new Glide('.glide', {
			type: 'carousel',
			startAt: 0,
			perView: 1,
			gap: 0,
		}).mount();

		
		$('#content-accordion').on('down.zf.accordion', function(){
			new Glide('#destination-slider', {
				type: 'carousel',
				startAt: 0,
				perView: 1,
				gap: 0,
			}).mount();
		});
		@endif
		
	</script> --}}
@endpush