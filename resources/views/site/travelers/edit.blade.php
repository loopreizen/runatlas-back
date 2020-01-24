@extends('site.layouts.app')

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			@php
				$i = 0;
			@endphp
			@include('site.bookings.partials.progress', ['step' => 4])

			{!! Form::model($traveler, ['route' => ['site-bookings-travelers-update', $booking->uuid, $traveler->uuid], 'method' => 'PUT']) !!}

		    <fieldset class="fieldset">
		    	<legend>{{ $traveler->fullname }}</legend>
		    	<div class="grid-x grid-padding-x">
		    		<div class="large-6 cell">
		    			<div class="grid-x grid-padding-x">
		    				<div class="cell">
			    				{!! Form::hidden('child') !!}
								@if ($traveler->leader)
						    		{!! Form::hidden('leader') !!}
						    		<strong>{{ ucfirst(__('party leader')) }}</strong>
								@endif
		    				</div>
		    			</div>
			    		<div class="grid-x">
			    			<div class="small-2 cell">
			    				{!! Form::label('title', __('title')) !!}
			    				{!! Form::select('title', ['mr' => __('mr'), 'mrs' => __('mrs')]) !!}
			    			</div>
			    			<div class="small-5 cell">
			    				{!! Form::zfInput('text', 'first_name', ucfirst(__('first name')), true) !!}
			    			</div>
			    			<div class="small-5 cell">
			    				{!! Form::zfInput('text', 'last_name', ucfirst(__('last name')), true) !!}
			    			</div>
			    		</div>
			    		
			    		{!! Form::zfInput('email', 'email', ucfirst(__('e-mailadres')), true) !!}
			    		<div class="grid-x grid-padding-x">
			    			<div class="auto cell">
			    				{!! Form::zfInput('date', 'date_of_birth', ucfirst(__('date of birth')), true) !!}
			    			</div>
			    			<div class="auto cell">
			    				{!! Form::zfInput('text', 'phone', 'phone') !!}
			    			</div>
			    		</div>

			    		@if ($traveler->leader)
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

		    		</div>
		    		<div class="large-6 cell" style="border-left: 1px solid lightgray;">
		    			<div>
			    			<label>
								{!! Form::checkbox('runner', 'on', null, ['id' => 'runner', 'onChange' => 'toggleLockRunner('.$i.');']) !!}
								Is this traveler a runner?
			    			</label>
			    			<h6>{{ ucfirst(__('which distances will this runner run')) }}?</h6>
			    			<div class="grid-x small-up-2 large-up-4">    				
			    				@foreach ($bibs as $key => $value)
				    				@if ($key !== 'total' && $value->quantity > 0)
				    				<div class="auto cell">
				    					<label>
					    					{!! Form::radio('distance', $key, null, ['disabled' => true, 'class' => 'locked-for-'.$i, 'checked' => $traveler->$key]) !!} 
					    					{{ $key }}
				    					</label>
									</div>
				    				@endif
			    				@endforeach

			    			</div>

			    			{!! Form::zfInput('text', 'nickname', 'Nickname for on the bib', false, null, ['disabled' => true, 'class' => 'locked-for-'.$i]) !!}

			    			<div class="grid-x grid-padding-x">
			    				<div class="large-6 cell">
			    					{!! Form::zfInput('time', 'finish_time', 'Expected finish time for marathons', false, null, ['disabled' => true, 'class' => 'locked-for-'.$i]) !!}
			    				</div>
			    				<div class="auto cell">
			    					{!! Form::label('shirt_size', ucfirst(__('shirt size'))) !!}
			    					{!! Form::select('shirt_size', ['S' => 'Small', 'M' => 'Medium', 'L' => 'Large', 'XL' => 'XLarge', 'XXL' => 'XXLarge'], null, ['disabled' => true, 'class' => 'locked-for-'.$i]) !!}
			    				</div>
			    			</div>
			    			<div class="grid-x grid-padding-x">
			    				<div class="shrink cell">
			    					{!! Form::checkbox('travel', 'on', is_null($traveler->insurance) ? false : null, ['id' => 'travel']) !!}
			    					Travel insurance (+ &euro; {{ number_format(get_insurance_price('travel', $booking->arrangement->duration+1), 2, ',', '') }}) <a class="" data-open="travel_insurance_modal">@icon('b-circle-empty-info')</a>
			    				</div>
			    				<div class="shrink cell">
			    					{!! Form::checkbox('cancellation', 'on', is_null($traveler->insurance) ? false : null, ['id' => 'cancellation']) !!}
			    					Cancellation insurance (+ &euro; {{ number_format(get_insurance_price('cancellation', [$traveler->subtotal]), 2, ',', '') }}) <a class="" data-open="cancellation_insurance_modal">@icon('b-circle-empty-info')</a>
			    				</div>
			    			</div>
			    		</div>
		    		</div>
		    	</div>
		    </fieldset>

			<button type="submit" class="button">Save the travelers</button>

			{!! Form::close() !!}
		</div>
	</div>
</div>
@endsection

@push('script')
	<script type="text/javascript">
		@if ($traveler->runner)
			toggleLockRunner(0);
		@endif
		function toggleLockRunner($i){
			$('.locked-for-'+$i).prop('disabled', function(i, v) { return !v; });
			$('.open-for-'+$i).prop('disabled', function(i, v) { return !v; });

			if(document.getElementById('cancellation_insurance_runner').disabled === true){
				toggleInjury(document.getElementById('cancellation_insurance_runner'), $i);
			}
		}

		function toggleInjury($obj,$i){
			if($obj.checked){
				document.getElementById("injury_insurance").disabled = false;
			}else{
				document.getElementById("injury_insurance").disabled = true;
			}
			if($obj.disabled === true){
				document.getElementById("injury_insurance").disabled = true;
			}
		}
	</script>
@endpush