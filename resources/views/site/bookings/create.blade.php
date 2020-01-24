@extends('site.layouts.app')

@push('style')
	<style type="text/css">
		.no-margin-bottom{
			margin-bottom: 0px;
		}
	</style>
@endpush

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="auto cell">
			@include('site.bookings.partials.progress', ['step' => 1])
		</div>
	</div>

	<div class="grid-x grid-padding-x">
		<div class="large-8 cell" id="booking-container">

			<section id="booking-arrangment-info">
				<h3>{{ ucfirst(__('is this information correct')) }}?</h3>
				<div class="grid-x grid-padding-x">
					<div class="large-6 cell">
						{{ ucfirst(__('you are about to book')) }} <div class="stat">{{ $arrangement->destination->name }}</div>
					</div>
					<div class="auto cell">
						<dl>
							<dt>Departure</dt>
							<dd>{{ $arrangement->departure_date }}</dd>
						</dl>
					</div>
					<div class="auto cell">
						<dl>
							<dt>Homecoming</dt>
							<dd>{{ $arrangement->homecoming_date }}</dd>
						</dl>
					</div>
					<div class="auto cell">
						<dl>
							<dt>Duration</dt>
							<dd>{{ $arrangement->duration+1 }} days</dd>
						</dl>
					</div>
				</div>
				<hr>
			</section>

			<section id="booking-travelers">
				<h5>@icon('b-user-group') Travelers</h5>
				<table>
					<thead>
						<tr>
							<th>Adults</th>
							<th>Children</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>{{ $travelers['adults'] }}</td>
							<td>{{ $travelers['children'] }}</td>
							<td>{{ $travelers['total'] }}</td>
						</tr>
					</tbody>
				</table>
				<hr>
			</section>

			<section id="booking-bibs">
				<h5>@icon('b-ticket') Bibs</h5>
				<p>An overview of the selected bibnumbers</p>
				<table>
					<thead>
						<tr>
							<th>Distance</th>
							<th class="text-right">Price each</th>
							<th class="text-right">Quantity</th>
							<th class="text-right">Total</th>
						</tr>
						<tbody>
							@foreach ($bibs as $distance => $bib)
							@if ($distance !== 'total')
							<tr>
								<td><strong>{{ $distance }}</strong></td>
								<td class="text-right">&euro; {{ number_format($bib['price'], 2, ',', '') }}</td>
								<td class="text-right">&times; {{ $bib['quantity'] }}</td>
								<td class="text-right">= &euro; {{ number_format($bib['total'], 2, ',', '') }}</td>
							</tr>
							@endif
							@endforeach
							<tr>
								<td><strong>Sub total</strong></td>
								<td colspan="2"></td>
								<td class="text-right"><strong>&euro; {{ number_format($bibs['total']['price'], 2, ',', '') }}</strong></td>
							</tr>
						</tbody>
					</thead>
				</table>
				<hr>
			</section>

			<section id="booking-hotel">
				<h5>@icon('b-bed') Hotel</h5>
				<table>
					<thead>
						<tr>
							<th>Hotel</th>
							<th class="text-right">Price per adult</th>
							<th class="text-right">Price per child</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>{{ $hotel->hotel->name }} @include('components.stars', ['stars' => $hotel->hotel->stars])</td>
							<td class="text-right">&euro; {{ number_format($hotel->price, 2, ',', '') }}</td>
							<td class="text-right">&euro; {{ number_format($hotel->price, 2, ',', '') }}</td>
						</tr>
						<tr>
							<td></td>
							<td class="text-right">&times; {{ $travelers['adults'] }}</td>
							<td class="text-right">&times; {{ $travelers['children'] }}</td>
						</tr>
						<tr>
							<td></td>
							<td class="text-right">&euro; {{ number_format($hotel->price*$travelers['adults'], 2, ',', '') }}</td>
							<td class="text-right">+ &euro; {{ number_format($hotel->price*$travelers['children'], 2, ',', '') }}</td>
						</tr>
						<tr>
							<td colspan="2"><strong>Sub Total</strong></td>
							<td class="text-right"><strong>&euro; {{ hotel_price($hotel->price, $travelers['adults'], $hotel->price, $travelers['children']) }}</strong></td>
						</tr>
					</tbody>
				</table>
				<hr>
			</section>

			<section id="booking-transport">
				
				@isset ($airport)
				<h5>@icon('b-airplane') Transport</h5>
				<table>
					<thead>
						<tr>
							<th>{{ $airport->airport->name }}</th>
							<th>{{ $airport->organizer }}</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>
								{{ $airport->base_haven }} @icon('b-arrow-right') {{ $airport->foreign_haven }}
								<br>
								{{ \Carbon\Carbon::parse($airport->departure_from_date)->format('d-m-Y') }}
								<br>
								{{ \Carbon\Carbon::parse($airport->departure_from_date)->format('h:i') }} @icon('b-arrow-right') {{ \Carbon\Carbon::parse($airport->departure_till_date)->format('h:i') }}
							</td>
							<td>
								{{ $airport->foreign_haven }} @icon('b-arrow-right') {{ $airport->base_haven }}
								<br>
								{{ \Carbon\Carbon::parse($airport->homecoming_from_date)->format('d-m-Y') }}
								<br>
								{{ \Carbon\Carbon::parse($airport->homecoming_from_date)->format('h:i') }} @icon('b-arrow-right') {{ \Carbon\Carbon::parse($airport->homecoming_till_date)->format('h:i') }}
							</td>
						</tr>
						<tr>
							<td>price per person</td>
							<td class="text-right">{{ $airport->pretty_price }}</td>
						</tr>
						<tr>
							<td>Total travelers</td>
							<td class="text-right">&times; {{ $travelers['total'] }}</td>
						</tr>
						@if ($airport->transfer_included)
						<tr>
							<td>transfer</td>
							<td class="text-right"><span class="text-success">@icon('b-check')</span> included with the flight</td>
						</tr>													
						@endif
						@if (!$airport->transfer_included && $airport->transfer_optional && request('transfer') === 'on')
						<tr>
							<td>transfer</td>
							<td class="text-right">+ &euro; {{ number_format($airport->transfer_price, 2, ',', '') }}</td>
						</tr>						
						<tr>
							<td><strong>Sub total transport</strong></td>
							<td class="text-right"><strong>&euro; {{ number_format(($airport->price*$travelers['total'])+$airport->transfer_price, 2, ',', '') }}</strong></td>
						</tr>
						@else
						<tr>
							<td><strong>Sub total transport</strong></td>
							<td class="text-right"><strong>&euro; {{ number_format($airport->price*$travelers['total'], 2, ',', '') }}</strong></td>
						</tr>
						@endif
					</tbody>
				</table>
				@else
				<h5>@icon('b-car') Transport</h5>
					You chose to get your own transport.
				@endisset
					
				<hr>
			</section>
		</div>
		<div class="large-4 cell" data-sticky-container>
			<div class="callout" data-sticky data-sticky-on="large" data-top-anchor="booking-container:top" data-btm-anchor="booking-container:bottom" data-margin-top="1">
				<h4>summary</h4>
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
							<td class="text-right"><strong>&euro; {{ number_format($bibs['total']['price'], 2, ',', '') }}</strong></td>
						</tr>
						<tr>
							<td><h5>@icon('b-bed') Hotel</h5></td>
							<td class="text-right"><strong>&euro; {{ hotel_price($hotel->price, $travelers['adults'], $hotel->price, $travelers['children']) }}</strong></td>
						</tr>
						@isset ($airport)
							@if (!$airport->transfer_included && $airport->transfer_optional && request('transfer') === 'on')
						<tr>
							<td><h5>@icon('b-airplane') Transport</h5></td>
							<td class="text-right"><strong>&euro; {{ number_format(($airport->price*$travelers['total'])+$airport->transfer_price, 2, ',', '') }}</strong></td>
						</tr>
						<tr style="border-top: 1px solid black;">
							<td><h4 class="no-margin-bottom">Total*</h4></td>
							<td class="text-right"><strong>&euro; {{ price([$bibs['total']['price']+hotel_price_raw($hotel->price, $travelers['adults'], $hotel->price, $travelers['children'])+($airport->price*$travelers['total'])+$airport->transfer_price]) }}</strong></td>
						</tr>
							@else
						<tr>
							<td><h5>@icon('b-airplane') Transport</h5></td>
							<td class="text-right"><strong>&euro; {{ number_format($airport->price*$travelers['total'], 2, ',', '') }}</strong></td>
						</tr>							
						<tr style="border-top: 1px solid black;">
							<td><h4 class="no-margin-bottom">Total*</h4></td>
							<td class="text-right"><strong>&euro; {{ price([$bibs['total']['price']+hotel_price_raw($hotel->price, $travelers['adults'], $hotel->price, $travelers['children'])+($airport->price*$travelers['total'])], true) }}</strong></td>
						</tr>
							@endif
						@else
						<tr style="border-top: 1px solid black;">
							<td><h4 class="no-margin-bottom">Total*</h4></td>
							<td class="text-right"><strong>&euro; {{ price([$bibs['total']['price']+hotel_price_raw($hotel->price, $travelers['adults'], $hotel->price, $travelers['children'])], true) }}</strong></td>
						</tr>
						@endif
					</tbody>
				</table>

				<div class="button-group expanded">
				<a href="{{ urldecode(request('ref')) }}?{{ request()->getQueryString() }}" class="button secondary">No, go back</a>
				{!! Form::open(['route' => 'site-bookings-store', 'method' => 'post' ]) !!}

					{!! Form::hidden('arrangement_uuid', $arrangement->uuid) !!}
					{!! Form::hidden('arrangement_hotel_uuid', $hotel->hotel->uuid) !!}
					{!! Form::hidden('hotel_pivot_id', $hotel->id) !!}

					@isset ($airport)
						@if (!$airport->transfer_included && $airport->transfer_optional && request('transfer') === 'on')
						{!! Form::hidden('transfer', $transfer) !!}
						@endif
						
					    {!! Form::hidden('arrangement_airport_uuid', $airport->airport_uuid) !!}
					    {!! Form::hidden('airport_pivot_id', $airport->id) !!}
						@else
					    {!! Form::hidden('arrangement_airport_uuid', false) !!}
					@endisset
					{!! Form::hidden('traveler_count', $travelers['total']) !!}
					{!! Form::hidden('adults', $travelers['adults']) !!}
					{!! Form::hidden('children', $travelers['children']) !!}
					{!! Form::hidden('bibs', json_encode($bibs)) !!}

					<button type="submit" class="button">{{ ucfirst(__('yes, I want to book')) }}</button>
				{!! Form::close() !!}
				</div>
				<p><i>*Prices do not include insurances.</i></p>
			</div>
		</div>
	</div>
</div>
@endsection
