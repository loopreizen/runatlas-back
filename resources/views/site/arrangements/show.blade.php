@extends('site.layouts.app')

@push('style')
	<style type="text/css">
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
							<h5 class="no-margin-bottom">
								<a href="{{ route('site-destinations-show', $arrangement->destination->cleanname) }}">
									@icon('b-direction') {{ $arrangement->destination->name }}
								</a> -- {{ $arrangement->departure_date }} {{ $arrangement->type }}
							</h5>
						</div>
						<div class="auto cell">
							<dl class="no-margin-bottom">
								<dt>{{ ucfirst(__('departure date')) }}</dt>
								<dd>{{ $arrangement->departure_date }}</dd>
							</dl>
						</div>
						<div class="auto cell">
							<dl class="no-margin-bottom">
								<dt>{{ ucfirst(__('homecoming date')) }}</dt>
								<dd>{{ $arrangement->homecoming_date }}</dd>
							</dl>
						</div>
					</div>
					<hr>
				</section>

				<section id="event-header">
					<div class="event-header">
						<h2>{{ $arrangement->type }}</h2>
						<h1>{{ $arrangement->destination->name }}</h1>
					</div>
				</section>

				<section>
					<div class="grid-x grid-padding-x grid-padding-y">
						<div class="auto cell">
							<h5>{{ ucfirst(__('highlights')) }}: </h5>
							<div class="grid-x grid-padding-x">
								<div class="auto cell">
									<ol>
										<li>Intro tekst over de bestemming.</li>
										<li>Slider toevoegen met afbeeldingen</li>
										<li>Lijstje met afstanden die wij aanbieden, allemaal boven de fold.</li>
									</ol>
								</div>
							</div>
						</div>
					</div>
				</section>

				<div class="grid-x">
					<div class="auto cell">
						<ul class="accordion" data-accordion data-allow-all-closed="true">
							<li class="accordion-item is-active" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-start') {{ ucfirst(__('races')) }}</a>
								<div class="accordion-content" data-tab-content>
									@foreach ($arrangement->distances as $distance)
										<a href="{{ route('site-distances-show', $distance->package->url_slug) }}">{{ $distance->package->name }}</a> <br>
									@endforeach
								</div>
							</li>
							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-calendar') {{ ucfirst(__('trip schedule')) }}</a>
								<div class="accordion-content" data-tab-content>
									<p>Hier komt nog de van dag tot dag</p>
									@foreach ($arrangement->airports as $airport)
										<address>
											name: {{ $airport->name }} <br>
											organizer: {{ $airport->package->organizer }} <br>
											departure_from_date ({{ $airport->package->base_haven }}): {{ $airport->package->departure_from_date }} <br>
											departure_till_date ({{ $airport->package->foreign_haven }}): {{ $airport->package->departure_till_date }} <br>
											homecoming_from_date ({{ $airport->package->foreign_haven }}): {{ $airport->package->homecoming_from_date }} <br>
											homecoming_till_date ({{ $airport->package->base_haven }}): {{ $airport->package->homecoming_till_date }} <br>
											price: {{ $airport->package->pretty_price }}
										</address>
										
									@endforeach
								</div>
							</li>
							<li class="accordion-item" data-accordion-item>
								<a href="#" class="accordion-title">@icon('b-bed-sleeping') {{ ucfirst(__('accomodation')) }}</a>
								<div class="accordion-content" data-tab-content>	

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
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="auto cell" style="border-left: 1px solid lightgray;">
						@include('site.layouts.partials.book-quickly', [
							'arrangement_uuid' => $arrangement->uuid,
							'hotels' => $arrangement->hotels,
							'airports' => $arrangement->airports,
							'distances' => $arrangement->distances,
							'siblings' => $arrangement->siblings->groupBy('departure_date'),
							'cheapest_price' => $cheapest_price
						])
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
