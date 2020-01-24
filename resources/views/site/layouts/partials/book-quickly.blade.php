<section id="right-menu">
{!! Form::open(['route' => ['site-bookings-create'], 'method' => 'GET']) !!}
	
	{!! Form::hidden('aid', $arrangement_uuid) !!}
	{!! Form::hidden('ref', urlencode(request()->url())) !!}

	<div class="grid-x grid-margin-x">
		<div class="small-7 cell">
			<div class="clearfix">
				<div class="float-left">
					<h6 class="no-margin-bottom">{{ __('from') }}</h6>
					<strong style="font-size: 20pt;">&euro; {{ $cheapest_price }}</strong>
					<div class="float-right text-left" style="margin-top: 5px; margin-left: 5px;">
						<p style="font-size: 10pt; line-height: 10px; font-weight: 700;">{{ __('per') }} <br>{{ __('person') }}</p>
					</div>
				</div>
			</div>
		</div>
		<div class="small-4 cell">
			{{-- <div class="label hollow heart" style="font-size: 14pt; font-weight: bold;">{{ ucfirst(__('few left')) }}</div> --}}
		</div>
	</div>
	<hr>

{{-- 	<section class="text-left" id="right-menu-including">
		<h5>{{ __('including') }}</h5>
		<ul class="no-bullet">
			<li><span class="text success">@icon('b-check')</span> Startbewijs</li>
			<li><span class="text success">@icon('b-check')</span> Overnachtingen hotel</li>
			<li><span class="text success">@icon('b-check')</span> Ontbijt bij hotel</li>
			<li><span class="text success">@icon('b-check')</span> Routekaart</li>
		</ul>
		<hr>
	</section>
 --}}
	<section id="right-menu-travelers">
		<h5>{{ ucfirst(__('travelers')) }}</h5>
		<h6 class="text-center">{{ ucfirst(__('adults')) }}</h6>
		<div class="input-group input-number-group">
		  <div class="input-group-button">
		    <span class="input-number-decrement">-</span>
		  </div>
		  {{ Form::text('adults', request('adults') ?? 2, array_merge(['class' => 'input-number', 'max' => '10', 'min' => '1', 'readonly' => 'true'])) }}
		  <div class="input-group-button">
		    <span class="input-number-increment">+</span>
		  </div>
		</div>

		<h6 class="text-center">{{ ucfirst(__('children')) }}</h6>
		<div class="input-group input-number-group">
		  <div class="input-group-button">
		    <span class="input-number-decrement">-</span>
		  </div>
		  {{ Form::text('children', request('children') ?? 0, array_merge(['class' => 'input-number', 'max' => '10', 'min' => '0', 'readonly' => 'true'])) }}
		  <div class="input-group-button">
		    <span class="input-number-increment">+</span>
		  </div>
		</div>
		<hr>
	</section>
	
	<section id="right-menu-distances">
		<h5>{{ ucfirst(__('racing bibs')) }}</h5>
		@if ($distances->count() > 0)
		@foreach ($distances as $distance)
		<h6 class="text-center">{{ $distance->name }}</h6>
		<div class="input-group input-number-group">
		  <div class="input-group-button">
		    <span class="input-number-decrement">-</span>
		  </div>
		  {{ Form::text($distance->cleanname, request($distance->cleanname) ?? 0, array_merge(['class' => 'input-number', 'max' => '10', 'min' => '0', 'readonly' => 'true'])) }}
		  <div class="input-group-button">
		    <span class="input-number-increment">+</span>
		  </div>
		</div>
		@endforeach
		@endif
		<hr>
	</section>

	<section id="right-menu-accomodation">
		<h5>{{ ucfirst(__('accomodation')) }}</h5>
		@foreach ($hotels as $hotel)
			<label>
				{!! Form::radio('hotel_uuid', $hotel->uuid, request('hotel_uuid') === $hotel->uuid ? true : false, ['required' => true]) !!}
				{{ $hotel->name }} @include('components.stars', ['stars' => $hotel->stars]) <br>
			</label>
		@endforeach
		<hr>
	</section>

{{-- 	<section id="right-menu-arrangements">
		<h5>{{ ucfirst(__('arrangements')) }}</h5>
		<p>Want to go on an other date?</p>
		@foreach ($siblings as $sibling => $collection)
			<a href="{{ route('site-arrangements-show', [$collection[0]->destination->cleanname, $sibling, $collection[0]->type]) }}">{{ $sibling }}</a> <br>
		@endforeach
		<hr>
	</section> --}}

	<section id="right-menu-transport">
		<h5>{{ ucfirst(__('transport')) }}</h5>
			<label>
			{!! Form::radio('transport', 'no', (request('transport') !== 'no' ? false : true), ['onChange' => 'toggle_transfer(0)', 'required' => true] ) !!}
			{{ ucfirst(__('no transport')) }}
			</label>

			@if ($airports->count() > 0)

				@foreach ($airports as $airport)
					<label>
					{!! Form::radio('transport', $airport->uuid, (request('transport') == $airport->uuid ? true : false) ?? false, ['onChange' => 'toggle_transfer('.$airport->package->transfer_optional.')', 'data-transfer' => "{$airport->package->transfer_optional}"]) !!}
					{{ $airport->package->organizer }} - {{ $airport->name }}
					</label>
				@endforeach
				<div id="want_transfer" style="display: none;">
					<hr>
					<h5>{{ ucfirst(__('Transfer')) }}</h5>
					{!! Form::zfCheckbox('transfer', 'would you like a transfer?', false, 'on', ['id' => 'transfer', 'disabled' => 'true', (request('transfer') === 'on' ? 'checked' : '')]) !!}
				</div>
			@endif
		<hr>
	</section>

	<button type="submit" class="button expanded">
		{{ ucfirst(__('book this trip')) }} @icon('b-arrow-right')
	</button>
	<div class="float-right">
		<a href="#proposal" class="text-charcoal" style="text-decoration: underline;">
			{{ ucfirst(__('of toch liever maat werk?')) }}
		</a>
	</div>
	<img src="http://placehold.it/400x300?text=map">
{{ Form::close() }}
</section>

@push('script')
	<script type="text/javascript">
		$(document).ready( function(){
			// alert($('[name="transport"]:checked').data('transfer'));
			toggle_transfer($('[name="transport"]:checked').data('transfer'));
		});

		$('.input-number-increment').click(function() {
		  var $input = $(this).parents('.input-number-group').find('.input-number');
		  var val = parseInt($input.val(), 10);
		  $input.val(val + 1);
		});

		$('.input-number-decrement').click(function() {
		  var $input = $(this).parents('.input-number-group').find('.input-number');
		  var val = parseInt($input.val(), 10);
		  $input.val(val - 1);
		})

		function toggle_transfer($value){
			if($value === 1){
				$('#want_transfer').show(200);
				document.getElementById('transfer').disabled = false;
			}else{
				document.getElementById('transfer').disabled = true;
				$('#want_transfer').hide(200);
			}
		}
	</script>
@endpush