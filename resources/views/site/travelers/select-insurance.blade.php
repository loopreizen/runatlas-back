@extends('site.layouts.app')

@section('body')
<div class="grid-container">
	@include('site.bookings.partials.progress', ['step' => 3])
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			<h2>Do you want any insurance?</h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door. <br><br>
			Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
			tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
			quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
			consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
			cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
			proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
			</p>
		</div>
	</div>
	<div class="grid-x grid-padding-x">
		<div class="small-auto large-8 cell">

			{!! Form::open(['route' => ['site-bookings-travelers-update-insurance', $booking->uuid], 'method' => 'PUT']) !!}

			<table>
				<thead>
					<tr>
						<th>Name</th>
						<th>Subtotal</th>
						<th>Insurances</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($booking->travelers as $traveler)
					<tr>
						<td>{{ $traveler->fullname }}</td>
						<td>&euro; {{ price($traveler->subtotal, true) }}</td>
						<td>
	    					<h6>Do you want any insurance?</h6>
	    					<ul class="no-bullet">
	    						<li>
			    					{!! Form::checkbox('traveler['.$traveler->uuid.'][travel]', 'on', false, ['id' => 'traveler['.$traveler->uuid.'][travel]']) !!}
			    					Travel insurance (+ &euro; {{ number_format(get_insurance_price('travel', $booking->arrangement->duration+1), 2, ',', '') }}) <a class="" data-open="travel_insurance_modal">@icon('b-circle-empty-info')</a>
	    						</li>
	    						<li>
			    					{!! Form::checkbox('traveler['.$traveler->uuid.'][cancellation]', 'on', false, ['id' => 'traveler['.$traveler->uuid.'][cancellation]']) !!}
			    					Cancellation insurance (+ &euro; {{ number_format(get_insurance_price('cancellation', [$traveler->subtotal]), 2, ',', '') }}) <a class="" data-open="cancellation_insurance_modal">@icon('b-circle-empty-info')</a>
	    						</li>
	    					</ul>
						</td>
					</tr>
					@endforeach
					<tr>
						<td colspan="3">
							{!! Form::checkbox('injury', 'on', false, ['id' => 'injury']) !!}
	    					Injury insurance? (1% addtional fee for each cancellation insurance) <a class="" data-open="injury_insurance_modal">@icon('b-circle-empty-info')</a>
	    				</td>
					</tr>
				</tbody>
			</table>
			<div class="button-group">
				<button type="submit" class="button">Save the insurances</button>
				<button type="submit" class="button clear">No thank you @icon('b-arrow-right')</button>
			</div>
		</div>
		<div class="small-auto large-4 cell">
			
		</div>
			{{-- REVEALS --}}
			<div class="reveal" id="cancellation_insurance_modal" data-reveal>
				<h1>{{ ucfirst(__('cancellation insurance')) }}</h1>
				<p class="lead">What is it used for?</p>
				<p>
					Dit is een faketekst.
					Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
					Wat u hier leest is een voorbeeldtekst.
					Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
					De faketekst is dus een tekst die eigenlijk nergens over gaat.
					Het grappige is, dat mensen deze toch vaak lezen.
					Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
				</p>
				<button class="close-button" data-close aria-label="Close modal" type="button">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="reveal" id="travel_insurance_modal" data-reveal>
				<h1>{{ ucfirst(__('travel insurance')) }}</h1>
				<p class="lead">What is it used for?</p>
				<p>
					Dit is een faketekst.
					Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
					Wat u hier leest is een voorbeeldtekst.
					Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
					De faketekst is dus een tekst die eigenlijk nergens over gaat.
					Het grappige is, dat mensen deze toch vaak lezen.
					Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
				</p>
				<button class="close-button" data-close aria-label="Close modal" type="button">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="reveal" id="injury_insurance_modal" data-reveal>
				<h1>{{ ucfirst(__('injury insurance')) }}</h1>
				<p class="lead">What is it used for?</p>
				<p>
					Dit is een faketekst.
					Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
					Wat u hier leest is een voorbeeldtekst.
					Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
					De faketekst is dus een tekst die eigenlijk nergens over gaat.
					Het grappige is, dat mensen deze toch vaak lezen.
					Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
				</p>
				<button class="close-button" data-close aria-label="Close modal" type="button">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			{!! Form::close() !!}
		</div>
	</div>
</div>
@endsection

@push('script')
	<script type="text/javascript">
		function toggleInjury($obj,$i){
			if($obj.checked){
				document.getElementById("traveler["+$i+"][injury_insurance]").disabled = false;
			}else{
				document.getElementById("traveler["+$i+"][injury_insurance]").disabled = true;
			}
			if($obj.disabled === true){
				document.getElementById("traveler["+$i+"][injury_insurance]").disabled = true;
			}
		}
	</script>
@endpush