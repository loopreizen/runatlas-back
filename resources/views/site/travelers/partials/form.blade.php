<section id="traveler-{{ $i }}">

@switch($type)
    @case('child')
        <div class="stat">
        	Child
        </div>
        @break

    @default
    <fieldset class="fieldset">
    	<legend>Traveler #{{ $i+1 }}</legend>
    	<div class="grid-x grid-padding-x">
    		<div class="large-6 cell">
    			<div class="grid-x grid-padding-x">
    				<div class="cell">
	    				{!! Form::hidden('traveler['.$i.'][child]', false) !!}
						@if ($i === 0)
				    		{!! Form::hidden('leader', 0) !!}
				    		<strong>{{ ucfirst(__('party leader')) }}</strong>
						@endif
    				</div>
    			</div>
	    		<div class="grid-x">
	    			<div class="small-2 cell">
	    				{!! Form::label('title', __('title')) !!}
	    				{!! Form::select('traveler['.$i.'][title]', ['mr' => __('mr'), 'mrs' => __('mrs')]) !!}
	    			</div>
	    			<div class="small-5 cell">
	    				{!! Form::zfInput('text', 'traveler['.$i.'][first_name]', ucfirst(__('first name')), true) !!}
	    			</div>
	    			<div class="small-5 cell">
	    				{!! Form::zfInput('text', 'traveler['.$i.'][last_name]', ucfirst(__('last name')), true) !!}
	    			</div>
	    		</div>
	    		
	    		{!! Form::zfInput('email', 'traveler['.$i.'][email]', ucfirst(__('e-mailadres')), true) !!}
	    		<div class="grid-x grid-padding-x">
	    			<div class="auto cell">
	    				{!! Form::zfInput('date', 'traveler['.$i.'][date_of_birth]', ucfirst(__('date of birth')), true) !!}
	    			</div>
	    			<div class="auto cell">
	    				{!! Form::zfInput('text', 'traveler['.$i.'][phone]', 'phone') !!}
	    			</div>
	    		</div>

	    		@if ($i === 0)
	    		<div class="grid-x">
	    			<div class="small-8 cell">
	    				{!! Form::zfInput('text', 'address', ucfirst(__('street and homenumber')), true) !!}
	    			</div>
	    			<div class="small-4 cell">
	    				{!! Form::zfInput('text', 'zipcode', ucfirst(__('zipcode')), true) !!}
	    			</div>
	    		</div>
	    		<div class="grid-x">
	    			<div class="auto cell">
    					{!! Form::zfInput('text', 'city', ucfirst(__('city')), true) !!}
	    			</div>
	    		</div>
				@endif

	    		{{-- <h6>{{ ucfirst(__('does this traveler need one of the following insurances')) }}?</h6> --}}
    			<div class="grid-x grid-padding-x">
    				<div class="auto cell">
{{--     					<ul class="no-bullet">
    						<li>
		    					{!! Form::checkbox('traveler['.$i.'][travel_insurance]', 'on', false, ['id' => 'traveler['.$i.'][travel_insurance]']) !!}
		    					Travel insurance (+ &euro; {{ number_format(get_insurance_price('travel', $booking->arrangement->duration+1), 2, ',', '') }}) <a class="" data-open="travel_insurance_modal">@icon('b-circle-empty-info')</a>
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
    						</li>
    						<li>
		    					{!! Form::checkbox('traveler['.$i.'][cancellation_insurance_supporter]', 'on', false, ['id' => 'traveler['.$i.'][cancellation_insurance_supporter]', 'disabled' => false, 'class' => 'open-for-'.$i]) !!}
		    					Supporter cancellation insurance (+ &euro; {{ number_format(get_insurance_price('cancellation', [$booking->hotel_package->price]), 2, ',', '') }}) <a class="" data-open="cancellation_insurance_modal">@icon('b-circle-empty-info')</a>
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
    						</li>
    					</ul> --}}

    				</div>
    			</div>
    			@mobile
				<hr>
    			@endmobile
    		</div>
    		<div class="large-6 cell" style="border-left: 1px solid lightgray;">
    			<div>
	    			<label>
						{!! Form::checkbox('traveler['.$i.'][runner]', 'on', false, ['id' => 'traveler['.$i.'][runner]', 'onChange' => 'toggleLockRunner('.$i.');']) !!}
						Is this traveler a runner?
	    			</label>
	    			<h6>{{ ucfirst(__('which distances will this runner run')) }}?</h6>
	    			<div class="grid-x small-up-2 large-up-4">    				
	    				@foreach ($bibs as $key => $value)
		    				@if ($key !== 'total' && $value->quantity > 0)
		    				<div class="auto cell">
		    					<label>
			    					{!! Form::radio('traveler['.$i.'][distance]', $key, false, ['disabled' => true, 'class' => 'locked-for-'.$i]) !!} 
			    					{{ $key }}
		    					</label>
							</div>
		    				@endif
	    				@endforeach

	    			</div>

	    			{!! Form::zfInput('text', 'traveler['.$i.'][nickname]', 'Nickname for on the bib', false, null, ['disabled' => true, 'class' => 'locked-for-'.$i]) !!}

	    			<div class="grid-x grid-padding-x">
	    				<div class="large-6 cell">
	    					{!! Form::zfInput('time', 'traveler['.$i.'][finish_time]', 'Expected finish time for marathons', false, '00:00', ['disabled' => true, 'class' => 'locked-for-'.$i]) !!}
	    				</div>
	    				<div class="auto cell">
	    					{!! Form::label('traveler['.$i.'][shirt_size]', ucfirst(__('shirt size'))) !!}
	    					{!! Form::select('traveler['.$i.'][shirt_size]', ['S' => 'Small', 'M' => 'Medium', 'L' => 'Large', 'XL' => 'XLarge', 'XXL' => 'XXLarge'], null, ['disabled' => true, 'class' => 'locked-for-'.$i]) !!}
	    				</div>
	    			</div>
	    			<div class="grid-x grid-padding-x">
	    				<div class="auto cell">
{{-- 	    					<h6>Do you want a injury insurance?</h6>
	    					<ul class="no-bullet">
	    						<li>
			    					{!! Form::checkbox('traveler['.$i.'][cancellation_insurance_runner]', 'on', false, ['id' => 'traveler['.$i.'][cancellation_insurance_runner]', 'disabled' => true, 'class' => 'locked-for-'.$i, 'onChange' => 'toggleInjury(this,'.$i.')']) !!}
			    					Runner cancellation insurance (+ &euro; {{ number_format(get_insurance_price('cancellation', [$booking->hotel_package->price, $bibs->total->price]), 2, ',', '') }}) <a class="" data-open="cancellation_insurance_modal">@icon('b-circle-empty-info')</a>
									<div class="reveal" id="runner_cancellation_insurance_modal" data-reveal>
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
	    						</li>
	    						<li>
			    					{!! Form::checkbox('traveler['.$i.'][injury_insurance]', 'on', false, ['id' => 'traveler['.$i.'][injury_insurance]', 'disabled' => true, 'class' => 'double-locked-for-'.$i]) !!}
			    					Injury insurance (+ &euro; {{ number_format(get_insurance_price('injury', [$booking->hotel_package->price, $bibs->total->price]), 2, ',', '') }}) <a class="" data-open="injury_insurance_modal">@icon('b-circle-empty-info')</a>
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
	    						</li>
	    					</ul> --}}
	    				</div>
	    			</div>
	    		</div>
    		</div>
    	</div>
    </fieldset>

@endswitch	
</section>

@push('script')
	<script type="text/javascript">
		function toggleLockRunner($i){
			$('.locked-for-'+$i).prop('disabled', function(i, v) { return !v; });
			$('.open-for-'+$i).prop('disabled', function(i, v) { return !v; });

			if(document.getElementById('traveler['+$i+'][cancellation_insurance_runner]').disabled === true){
				toggleInjury(document.getElementById('traveler['+$i+'][cancellation_insurance_runner]'), $i);
			}
		}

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