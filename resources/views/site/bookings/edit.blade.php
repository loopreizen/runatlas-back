@extends('site.layouts.app')

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x">
		<div class="auto cell">

			@include('site.bookings.partials.progress', ['step' => 4])

			<div class="grid-x grid-padding-x">
				<div class="large-8 cell" id="booking-container">
					<section id="booking">
						<h3>{{ ucfirst(__('is this information correct?')) }}</h3>
						<div class="grid-x grid-padding-x">
							<div class="large-6 cell">
								You are about to book <div class="stat">{{ $booking->arrangement->destination->name }}</div>
							</div>
							<div class="auto cell">
								<dl>
									<dt>{{ ucfirst(__('departure')) }}</dt>
									<dd>{{ $booking->arrangement->departure_date }}</dd>
								</dl>
							</div>
							<div class="auto cell">
								<dl>
									<dt>{{ ucfirst(__('homecoming')) }}</dt>
									<dd>{{ $booking->arrangement->homecoming_date }}</dd>
								</dl>
							</div>
							<div class="auto cell">
								<dl>
									<dt>{{ ucfirst(__('duration')) }}</dt>
									<dd>{{ $booking->arrangement->duration+1 }} days</dd>
								</dl>
							</div>
						</div>
						<div class="grid-x grid-padding-x grid-padding-y grid-margin-y">
							<div class="auto cell">
								<h4 class="type-sidelines soft"><span>@icon('b-bed') {{ ucfirst(__('hotel')) }}</span></h4>
								<div class="media-object">
									<div class="media-object-section">
										<img src="http://placehold.it/150?text=Hotelslider">
									</div>
									<div class="media-object-section main-section">
										<h4>{{ $booking->hotel->name }} @include('components.stars', ['stars' => $booking->hotel->stars])</h4>
										Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
										Wat u hier leest is een voorbeeldtekst.
										Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
										De faketekst is dus een tekst die eigenlijk nergens over gaat.
										Het grappige is, dat mensen deze toch vaak lezen.
										Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
									</div>
									<div class="media-object-section">
										this hotel includes:
										<ul class="no-bullet">
											<li>@icon('b-check') Fitness</li> {{-- @icon('b-dumbbell')  --}}
											<li>@icon('b-check') Swimming pool</li> {{-- @icon('b-swimming-pool') --}}
											<li>@icon('b-check') Bed</li> {{-- @icon('b-bed')  --}}
											<li>@icon('b-check') Free Wifi</li> {{-- @icon('b-wifi')  --}}
										</ul>
									</div>
								</div>
							</div>

						</div>
						<div class="grid-x grid-padding-x grid-margin-y">
							<div class="auto cell">
								<h4 class="type-sidelines soft"><span>@icon('b-user-family') {{ ucfirst(__('travelers')) }}</span></h4>
								<table>
									<thead>
										<tr>
											<th>Personal info</th>
											<th colspan="2">Booking info</th>
											<th></th>
										</tr>
									</thead>
									<tbody>
									@foreach ($booking->travelers as $traveler)
										<tr>
											<td>
												@if ($traveler->leader)
												<div class="label hollow charcoal"><span class="text warning">{!! icon('b-crown') !!}</span> {{ ucfirst(__('party leader')) }}</div><br>
												@endif
												{{ $traveler->fullname }} <br>
												<small style="color: gray;">@icon('b-cake') {{ $traveler->date_of_birth }} ({{ trans_choice('messages.years', (int)$traveler->age, ['age' => $traveler->age]) }})</small><br>
												<small style="color: gray;">@icon('b-envelope') {{ $traveler->email }}</small><br>
												<small style="color: gray;">@icon('b-call') {{ $traveler->phone }}</small>
											</td>
											<td>
												@switch($traveler->runner)
												    @case(true)
														<div class="label hollow charcoal">@icon('b-start') {{ ucfirst(__('runner')) }} @icon('b-finish-line') {{ ucfirst(__($traveler->bibs->distance)) }}</div><br>
														<address>
															<small style="color:grey;">{{ ucfirst(__('expected finish time')) }}</small><br>
															{{ $traveler->finish_time }}<br>
															<small style="color:grey;">{{ ucfirst(__('shirt size')) }}</small><br>
															{{ $traveler->shirt_size }}<br>
														</address>
												        @break
												
												    @default
														<div class="label hollow charcoal">
															@icon('b-announcement') {{ ucfirst(__('supporter')) }}
														</div>
												@endswitch
												
											</td>
											<td>
												@if ($traveler->leader)
													@if (insurance_property($booking->insurance, 'injury'))
														@if ($booking->insurance->injury->quantity <= 0)
															<div class="label charcoal hollow"><i class="text alert">@icon('b-times')</i> Injury Insurance</div><br>
														@else
															<div class="label charcoal hollow"><i class="text success">@icon('b-check')</i> Injury Insurance</div><br>
														@endif
													@endif
												@endif
												<small>Insurances</small><br>
												@if (!is_null($traveler->insurance))
												<div class="label hollow charcoal">
													{!! insurance_property($traveler->insurance, 'travel') ? "<i class=\"text success\">".icon('b-check')."</i>" : "<i class=\"text alert\">".icon('b-times')."</i>" !!} {{ ucfirst(__('travel insurance')) }} <br>
													{!! insurance_property($traveler->insurance, 'cancellation') ? "<i class=\"text success\">".icon('b-check')."</i>" : "<i class=\"text alert\">".icon('b-times')."</i>" !!} {{ ucfirst(__('cancellation insurance')) }} <br>
												</div>
												@else
												<div class="label charcoal hollow"><span class="text-alert">@icon('b-times')</span> {{ ucfirst(__('no insurances')) }}.</div>
												@endif
											</td>
											<td>
												<ul class="vertical menu">
													<li><a href="{{ route('site-bookings-travelers-edit', [$booking->uuid, $traveler->uuid]) }}" class="button small clear warning">{{ ucfirst(__('edit')) }}</a></li>
												</ul>
											</td>
										</tr>
									@endforeach
									</tbody>
								</table>
							</div>
						</div>

						<div class="callout">
							<h5 class="type-sidelines soft"><span>{{ ucfirst(__('correspondation')) }}</span></h5>
							<address>
								<strong>{{ $booking->fullname }}</strong><br>
								{{ $booking->address_line }}<br>
								{{ $booking->city }}<br><br>
								@icon('b-envelope') {{ $booking->email }}<br>
								@icon('b-call') {{ $booking->phone }}
							</address>
							{!! Form::open(['route' => ['site-bookings-update', $booking->uuid], 'method' => 'POST']) !!}
							<h5 class="type-sidelines soft"><span>@icon('b-home-flag') {{ ucfirst(__('ICE information')) }}</span></h5>
							<div class="grid-x">
								<div class="shrink cell">
									{!! Form::label('title', __('title')) !!}
									{!! Form::select('ice_title', ['mr' => __('mr'), 'mrs' => __('mrs')]) !!}
								</div>
								<div class="auto cell">
									{!! Form::zfInput('text', 'ice_first_name', 'first name', true) !!}
								</div>
								<div class="auto cell">
									{!! Form::zfInput('text', 'ice_last_name', 'last name', true) !!}
								</div>
							</div>
							
							<div class="grid-x grid-padding-x">
								<div class="auto cell">
									{!! Form::zfInput('text', 'ice_phone', 'phone', true) !!}
								</div>
								<div class="auto cell">
									{!! Form::zfInput('text', 'ice_email', 'email', true) !!}
								</div>
							</div>
							
							

							<h5 class="type-sidelines soft"><span>{{ ucfirst(__('comments')) }}</span></h5>
							<i>please use this field for any specialties we need to know about.</i>

							{!! Form::textarea('comments', null, ['style' => 'min-width: 100%; resize: none;']) !!}
							<label>
								{!! Form::checkbox('accept') !!} I have read the terms and conditions and accept.
							</label>
							<br>

							<button type="submit" class="button">{{ ucfirst(__('Yes, book it now!')) }}</button>
							{!! Form::close() !!}
						</div>
					</section>
				</div>
				<div class="large-4 cell" data-sticky-container>
					<div class="callout" data-sticky data-sticky-on="large" data-top-anchor="booking-container:top" data-btm-anchor="booking-container:bottom" data-margin-top="1">
						<h5 class="type-sidelines soft"><span>{{ ucfirst(__('prices')) }}</span></h5>
						<table>
							<thead>
								<tr>
									<th>Segments</th>
									<th class="text-right">@icon('b-euro')</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><h5>@icon('b-ticket') Bibs</h5></td>
									<td class="text-right"><strong>&euro; {{ number_format($booking->bibs->total->price, 2, ',', '') }}</strong></td>
								</tr>
								<tr>
									<td><h5>@icon('b-bed') Hotel</h5></td>
									<td class="text-right"><strong>&euro; {{ hotel_price($booking->hotel_package->price, $booking->traveler_count, $booking->hotel_package->price, $booking->children) }}</strong></td>
								</tr>
								@isset ($booking->airport)
								<tr>
									<td><h5>@icon('b-airplane') Transport</h5></td>
									<td class="text-right"><strong>&euro; {{ number_format($booking->airport_package->price*$booking->traveler_count, 2, ',', '') }}</strong></td>
								</tr>
								<tr>
									<td><h5>@icon('b-shield-check') Insurance</h5></td>
									<td class="text-right"><strong>&euro; {{ number_format($booking->insurance->total->amount, 2, ',', '') }}</strong></td>
								</tr>
								@if ($booking->insurance->total->quantity > 0)
								<tr>
									<td>+ insurance policy costs</td>
									<td class="text-right"><strong>&euro; {{ number_format($booking->insurance->total->policy_costs, 2, ',', '') }}</strong></td>
								</tr>
								@endif
								<tr style="border-top: 1px solid black;">
									<td><h4 class="no-margin-bottom">Total</h4></td>
									<td class="text-right"><strong>&euro; {{ price($booking->total, true) }}</strong></td>
								</tr>
								@else
								<tr>
									<td><h5>@icon('b-shield-check') Insurance</h5></td>
									<td class="text-right"><strong>&euro; {{ number_format($booking->insurance->total->amount, 2, ',', '') }}</strong></td>
								</tr>
								@if ($booking->insurance->total->quantity > 0)
								<tr>
									<td><h5>@icon('b-shield-check') Insurance Policy Costs</h5></td>
									<td class="text-right"><strong>&euro; {{ number_format($booking->insurance->total->policy_costs, 2, ',', '') }}</strong></td>
								</tr>
								@endif
								<tr style="border-top: 1px solid black;">
									<td><h4 class="no-margin-bottom">Total</h4></td>
									<td class="text-right"><strong>&euro; {{ price([
																				$booking->bibs->total->price,
																				hotel_price_raw($booking->hotel_package->price, $booking->adults, $booking->hotel_package->price, $booking->children),
																				$booking->insurance->total->amount
																			], true) }}</strong></td>
								</tr>
								@endif
							</tbody>
						</table>

					</div>
				</div>
			</div>

		</div>
	</div>
</div>
@endsection
